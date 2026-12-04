<?php

namespace Jane\Component\JsonSchema\Generator;

use Jane\Component\JsonSchema\Event\FileGeneratedEvent;
use Jane\Component\JsonSchema\Generator\Context\Context;
use Jane\Component\JsonSchema\Guesser\DefaultAdditionalPropertiesTrait;
use Jane\Component\JsonSchema\Guesser\Guess\NonObjectGuessInterface;
use Jane\Component\JsonSchema\Guesser\Validator\ReferenceGuess;
use Jane\Component\JsonSchema\Guesser\Validator\RuntimeConstraintGuess;
use Jane\Component\JsonSchema\Guesser\Validator\ValidatorGuess;
use Jane\Component\JsonSchema\Registry\Registry;
use Jane\Component\JsonSchema\Registry\Schema;
use PhpParser\Comment;
use PhpParser\Modifiers;
use PhpParser\Node;
use PhpParser\Node\Expr;
use PhpParser\Node\Scalar;
use Symfony\Component\Validator\Constraints\Collection;
use Symfony\Component\Validator\Constraints\NotNull;
use Symfony\Component\Validator\Constraints\Optional;
use Symfony\Component\Validator\Constraints\Required;
use Symfony\Component\Validator\Constraints\Type;

class ValidatorGenerator implements GeneratorInterface
{
    use DefaultAdditionalPropertiesTrait;

    public const FILE_TYPE_VALIDATOR = 'validator';
    public const VALIDATOR_INTERFACE_NAME = 'ValidatorInterface';
    public const VALIDATOR_EXCEPTION_NAME = 'ValidationException';

    /** Schema, registry and validator namespace of the constraint being generated. */
    private Schema $schema;
    private Registry $registry;
    private string $namespace;

    public function __construct(
        private readonly Naming $naming,
        ?bool $defaultAdditionalProperties = null,
    ) {
        $this->defaultAdditionalProperties = $defaultAdditionalProperties;
    }

    public function generate(Schema $schema, string $className, Context $context): void
    {
        $this->schema = $schema;
        $this->registry = $context->getRegistry();

        foreach ($schema->getClasses() as $class) {
            if ($class instanceof NonObjectGuessInterface) {
                continue;
            }

            // The Constraint class is always generated, even without any validator guess: normalizers and
            // parent Compound constraints reference it unconditionally, so skipping it would leave a
            // reference to a class that does not exist, fataling at runtime.
            $subNamespace = $class->getSubNamespace();
            $namespace = $this->naming->getValidatorNamespace($schema->getNamespace(), $subNamespace);
            $this->namespace = $namespace;
            $className = $this->naming->getConstraintName($class->getName());

            $constraint = new Node\Stmt\Class_(
                $className,
                [
                    'stmts' => [
                        new Node\Stmt\ClassMethod(
                            'getConstraints',
                            [
                                'flags' => Modifiers::PROTECTED,
                                'params' => [new Node\Param(new Expr\Variable('options'))],
                                'stmts' => [$this->createConstraintsReturn($class)],
                                'returnType' => new Node\Identifier('array'),
                            ]
                        ),
                    ],
                    'extends' => new Node\Name('\\Symfony\\Component\\Validator\\Constraints\\Compound'),
                ]
            );

            $namespaceStmt = new Node\Stmt\Namespace_(new Node\Name($namespace), [$constraint]);
            $file = new File($this->naming->getArtifactPath($schema->getDirectory(), 'Validator', $subNamespace) . '/' . $className . '.php', $namespaceStmt, self::FILE_TYPE_VALIDATOR);
            $schema->addFile($file);
            $context->dispatch(new FileGeneratedEvent($schema, $file));
        }
    }

    /**
     * PHP casts an integer-like property name (`-1`, `42`) used as an array
     * key to an int, so no array literal can match the `array<string, ...>`
     * fields Symfony's Collection documents; it still validates the decoded
     * data, whose key is cast the same way. The expected finding is declared
     * on the statement rather than left to fail the generated-code analysis.
     */
    private function createConstraintsReturn($class): Node\Stmt\Return_
    {
        $integerFieldNames = false;
        $constraints = $this->createConstraints($class, $integerFieldNames);
        $return = new Node\Stmt\Return_($this->createList($constraints));

        if ($integerFieldNames) {
            $return->setDocComment(new Comment\Doc('/** @mago-expect analysis:possibly-invalid-argument */'));
        }

        return $return;
    }

    /**
     * Build the constraint array emitted by a validator class: the class level
     * guesses, the type of the value and the property collection, plus the
     * constraint of the pattern and additional properties.
     *
     * The guesses that check a model only apply to arrays and objects: a value
     * of any other type gets the single violation of the type constraint.
     *
     * @return Expr[]
     */
    private function createConstraints($class, bool &$integerFieldNames): array
    {
        $collectionItemsConstraints = [];
        $collectionItems = [];
        $nullConstraints = [];
        $objectConstraints = [];
        $referencedProperties = [];
        $propertiesGuess = null;

        /** @var ValidatorGuess $classGuess */
        foreach ($class->getValidatorGuesses() as $classGuess) {
            if ($classGuess instanceof RuntimeConstraintGuess && RuntimeConstraintGuess::PROPERTIES === $classGuess->getConstraintClass()) {
                $propertiesGuess = $classGuess;
            } elseif (null !== $classGuess->getSubProperty()) {
                $referencedProperties[$classGuess->getSubProperty()][] = $this->generateConstraint($classGuess);
            } elseif (NotNull::class === $classGuess->getConstraintClass()) {
                $nullConstraints[] = $this->generateConstraint($classGuess);
            } else {
                $objectConstraints[] = $this->generateConstraint($classGuess);
            }
        }

        foreach ($class->getPropertyValidatorGuesses() as $name => $propertyGuesses) {
            // The guesses of a property holding a model are those of that model: its constraint already
            // has them, so they are not repeated (each violation would be reported twice).
            $collectionItemsConstraints[$name] = $referencedProperties[$name] ?? array_map($this->generateConstraint(...), $propertyGuesses);
        }
        $collectionItemsConstraints += $referencedProperties;

        foreach ($collectionItemsConstraints as $name => $constraints) {
            $integerFieldNames = $integerFieldNames || \is_int($name);
            $collectionClass = $this->isRequiredInBothDirections($class, (string) $name) ? Required::class : Optional::class;
            $collectionItems[] = new Expr\ArrayItem(new Expr\New_(new Node\Name\FullyQualified($collectionClass), [
                new Node\Arg($this->createList($constraints)),
            ]), new Scalar\String_($name));
        }

        // Same resolution as the model generator: the explicit
        // additionalProperties value from the specification wins, then
        // the `default-additional-properties` option, then the
        // component default. Unspecified keeps the legacy validator
        // default (extra fields allowed).
        $additionalProperties = $this->getEffectiveAdditionalProperties($class->getObject());
        $patterns = $propertiesGuess?->getArguments()['patterns'] ?? [];
        $additional = false === $additionalProperties ? false : ($propertiesGuess?->getArguments()['additional'] ?? null);
        $hasPatternConstraints = [] !== array_filter($patterns);
        $propertiesConstraint = $hasPatternConstraints || \is_array($additional) || (false === $additional && ([] !== $patterns || [] === $collectionItems));

        if (\count($collectionItems) > 0) {
            // The properties constraint reports the extra fields itself.
            $allowExtraFields = ($propertiesConstraint || null === $additionalProperties || $additionalProperties) ? 'true' : 'false';

            $objectConstraints[] = new Expr\New_(new Node\Name\FullyQualified(Collection::class), [
                new Node\Arg(
                    new Expr\Array_($collectionItems),
                    name: new Node\Identifier('fields'),
                ),
                new Node\Arg(
                    new Expr\ConstFetch(new Node\Name($allowExtraFields)),
                    name: new Node\Identifier('allowExtraFields'),
                ),
            ]);
        }

        if ($propertiesConstraint) {
            $declared = array_map(static fn ($property): string => (string) $property->getName(), $class->getProperties());

            $objectConstraints[] = $this->generateConstraint(new RuntimeConstraintGuess(RuntimeConstraintGuess::PROPERTIES, [
                'declared' => array_values($declared),
                'patterns' => $patterns,
                'additional' => $additional,
            ]));
        }

        $objectTypes = ['array', \ArrayAccess::class];
        $typeConstraint = $this->generateConstraint(new ValidatorGuess(Type::class, [
            'type' => $objectTypes,
            'message' => 'This value should be of type object.',
        ]));

        if ([] === $objectConstraints) {
            return [...$nullConstraints, $typeConstraint];
        }

        return [...$nullConstraints, $typeConstraint, $this->generateConstraint(new RuntimeConstraintGuess(RuntimeConstraintGuess::ONLY_FOR_TYPE, [
            'types' => $objectTypes,
            'constraints' => $objectConstraints,
        ]))];
    }

    /**
     * A readOnly property is never sent (the normalizer skips it), a writeOnly
     * one is never received: one constraint validates both directions, so such
     * a property is never required.
     */
    private function isRequiredInBothDirections($class, string $name): bool
    {
        if (!$class->isRequired($name)) {
            return false;
        }

        $property = $class->getProperty($name);

        return null === $property || (!$property->isReadOnly() && !$property->isWriteOnly());
    }

    private function generateConstraint(ValidatorGuess $guess): Expr
    {
        if ($guess instanceof ReferenceGuess) {
            return new Expr\New_(new Node\Name\FullyQualified($this->requireRuntimeConstraint('ReferenceConstraint')), [
                new Node\Arg(
                    new Expr\ClassConstFetch(new Node\Name\FullyQualified($this->getReferencedConstraintClass($guess)), 'class'),
                    name: new Node\Identifier('class'),
                ),
            ]);
        }

        $constraintClass = $guess instanceof RuntimeConstraintGuess ? $this->requireRuntimeConstraint($guess->getConstraintClass()) : $guess->getConstraintClass();

        $args = [];
        foreach ($guess->getArguments() as $argName => $argument) {
            // An argument that is itself null means "unset": the option is left
            // out entirely so the constraint keeps its own default.
            if (null === $argument) {
                continue;
            }

            $value = $this->generateConstraintArgument($argument);

            if (null !== $value) {
                $args[] = new Node\Arg($value, name: new Node\Identifier($argName));
            }
        }

        return new Expr\New_(new Node\Name\FullyQualified($constraintClass), $args);
    }

    /**
     * Fully qualified name of a runtime constraint, copied into the generated code.
     */
    private function requireRuntimeConstraint(string $class): string
    {
        $fqcn = $this->naming->getRuntimeClassFQCN($this->schema->getNamespace(), ['Normalizer'], $class);
        $this->schema->addRequiredRuntimeFile($fqcn);

        return $fqcn;
    }

    /**
     * Fully qualified name of the generated constraint of a referenced model,
     * in the namespace of the schema that holds that model.
     */
    private function getReferencedConstraintClass(ReferenceGuess $guess): string
    {
        $localNamespace = $this->namespace;
        if (null !== $guess->getClassReference()) {
            foreach ($this->registry->getSchemas() as $localSchema) {
                if (null !== ($referencedClass = $localSchema->getClass($guess->getClassReference()))) {
                    $localNamespace = $this->naming->getValidatorNamespace($localSchema->getNamespace(), $referencedClass->getSubNamespace());
                }
            }
        }

        return \sprintf('%s\%s', $localNamespace, $guess->getConstraintClass());
    }

    /**
     * Expression to emit for a constraint argument, or null when the value has
     * no representation this generator can build.
     *
     * A null *member* of an array argument is a value of its own: `enum: [a, b,
     * null]` makes null a valid choice, so it is emitted as an explicit `null`
     * instead of being dropped, which would reject a value the specification
     * allows. String keys are kept (the members of an object `const` or `enum`,
     * the regex of a pattern property) and objects are emitted as arrays, the
     * form of a decoded JSON object.
     */
    private function generateConstraintArgument($argument): ?Expr
    {
        if ($argument instanceof ValidatorGuess) {
            return $this->generateConstraint($argument);
        }
        if ($argument instanceof Expr) {
            return $argument;
        }
        if (null === $argument) {
            return new Expr\ConstFetch(new Node\Name('null'));
        }
        if ($argument instanceof \stdClass || $argument instanceof \Traversable) {
            $argument = $this->toArray($argument);
        }
        if (\is_array($argument)) {
            $values = [];
            $isList = array_is_list($argument);
            foreach ($argument as $key => $item) {
                $value = $this->generateConstraintArgument($item);

                // Same fallback as the caller above: a member with no
                // representation is left out instead of aborting the whole
                // generation.
                if (null === $value) {
                    continue;
                }

                $values[] = $isList ? new Expr\ArrayItem($value) : new Expr\ArrayItem($value, \is_int($key) ? new Scalar\LNumber($key) : new Scalar\String_($key));
            }

            return new Expr\Array_($values);
        }
        if (\is_string($argument)) {
            return new Scalar\String_($argument);
        }
        if (\is_bool($argument)) {
            return new Expr\ConstFetch(new Node\Name($argument ? 'true' : 'false'));
        }
        if (\is_int($argument)) {
            return new Scalar\LNumber($argument);
        }
        if (\is_float($argument)) {
            return new Scalar\DNumber($argument);
        }

        return null;
    }

    /**
     * @param Expr[] $items
     */
    private function createList(array $items): Expr\Array_
    {
        return new Expr\Array_(array_map(static fn (Expr $item): Expr\ArrayItem => new Expr\ArrayItem($item), array_values($items)));
    }

    private function toArray(object|array $value): array
    {
        $array = [];
        foreach ($value instanceof \Traversable ? iterator_to_array($value) : (array) $value as $key => $item) {
            $array[$key] = $item instanceof \stdClass || $item instanceof \Traversable ? $this->toArray($item) : $item;
        }

        return $array;
    }
}
