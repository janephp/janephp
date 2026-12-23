<?php

namespace Jane\Component\JsonSchema\Generator\Normalizer;

use Jane\Component\JsonSchema\Guesser\Guess\ClassGuess;
use Jane\Component\JsonSchema\Guesser\Validator\ReferenceGuess;
use Jane\Component\JsonSchema\Guesser\Validator\RuntimeConstraintGuess;
use Jane\Component\JsonSchema\Guesser\Validator\String_\PatternValidator;
use Jane\Component\JsonSchema\Registry\Registry;
use PhpParser\Node;
use PhpParser\Node\Expr;
use PhpParser\Node\Scalar;
use PhpParser\Node\Stmt;
use PhpParser\NodeFinder;
use PhpParser\NodeTraverser;
use PhpParser\NodeVisitorAbstract;
use Symfony\Component\Validator\Constraints\All;

/**
 * A model validates the models it holds through its own constraint, under its
 * own path. Their (de)normalizers get the "skip_validation" context, or they
 * would validate them a second time under their own root: on normalization,
 * that runs first and reports a violation without the path of the parent.
 *
 * Only values the constraint of the parent fully covers are concerned: a
 * property holding a model, an array of models, the pattern or additional
 * properties holding models. A union keeps the validation of its branches, and
 * a model with a discriminator the validation of the child it denormalizes to.
 *
 * Such a value gets the "own validation" context. A model can itself get
 * "skip_validation" from the model that holds it, so it must not pass its
 * context on as it is: the value would then skip its validation too. The
 * nested context keeps what the caller asked for under
 * "caller_skip_validation", and the "own validation" context restores it, at
 * any depth.
 */
final class NestedValidation
{
    public const CONTEXT_VARIABLE = 'nestedContext';
    public const OWN_VALIDATION_CONTEXT_VARIABLE = 'ownValidationContext';
    public const CALLER_SKIP_KEY = 'caller_skip_validation';

    /**
     * Names of the properties whose value the constraint of the class fully covers.
     *
     * @return array<string, true>
     */
    public static function getCoveredProperties(ClassGuess $classGuess, Registry $registry): array
    {
        $covered = [];

        foreach ($classGuess->getValidatorGuesses() as $guess) {
            if ($guess instanceof ReferenceGuess && null !== $guess->getSubProperty() && self::isReference([$guess], $registry)) {
                $covered[$guess->getSubProperty()] = true;
            }
        }

        foreach ($classGuess->getProperties() as $property) {
            foreach ($property->getValidatorGuesses() as $guess) {
                if (All::class === $guess->getConstraintClass() && self::isReference($guess->getArguments()['constraints'] ?? [], $registry)) {
                    $covered[$property->getName()] = true;
                }
            }
        }

        return $covered;
    }

    /**
     * Whether the constraint of the class fully covers the values of an
     * extension pattern (the additional properties or a pattern property).
     */
    public static function isExtensionCovered(ClassGuess $classGuess, Registry $registry, string $pattern): bool
    {
        $reference = $classGuess->getExtensionsObject()[$pattern]['reference'] ?? '';
        $additional = str_ends_with($reference, '/additionalProperties');

        foreach ($classGuess->getValidatorGuesses() as $guess) {
            if (!$guess instanceof RuntimeConstraintGuess || RuntimeConstraintGuess::PROPERTIES !== $guess->getConstraintClass()) {
                continue;
            }

            $arguments = $guess->getArguments();

            if ($additional) {
                return self::isReference($arguments['additional'] ?? [], $registry);
            }

            return self::isReference($arguments['patterns'][PatternValidator::toRegex($pattern)] ?? [], $registry);
        }

        return false;
    }

    /**
     * Whether the statements use the nested context, or the context given.
     *
     * @param Node[] $statements
     */
    public static function usesContext(array $statements, string $variable = self::CONTEXT_VARIABLE): bool
    {
        $finder = new NodeFinder();

        return null !== $finder->findFirst($statements, static fn (Node $node): bool => $node instanceof Expr\Variable && $variable === $node->name);
    }

    /**
     * `$nestedContext = ['skip_validation' => true] + $context + ['caller_skip_validation' => $context['skip_validation'] ?? false];`.
     *
     * The first model of a call records what the caller asked for. The models
     * below it keep that value, as the key is already in their context.
     */
    public static function createContextStatement(): Stmt
    {
        return new Stmt\Expression(new Expr\Assign(
            new Expr\Variable(self::CONTEXT_VARIABLE),
            new Expr\BinaryOp\Plus(
                new Expr\BinaryOp\Plus(
                    new Expr\Array_([new Expr\ArrayItem(new Expr\ConstFetch(new Node\Name('true')), new Scalar\String_('skip_validation'))]),
                    new Expr\Variable('context'),
                ),
                new Expr\Array_([new Expr\ArrayItem(
                    new Expr\BinaryOp\Coalesce(
                        new Expr\ArrayDimFetch(new Expr\Variable('context'), new Scalar\String_('skip_validation')),
                        new Expr\ConstFetch(new Node\Name('false')),
                    ),
                    new Scalar\String_(self::CALLER_SKIP_KEY),
                )]),
            ),
        ));
    }

    /**
     * `$ownValidationContext = ['skip_validation' => $context['caller_skip_validation'] ?? $context['skip_validation'] ?? false] + $context;`.
     */
    public static function createOwnValidationContextStatement(): Stmt
    {
        return new Stmt\Expression(new Expr\Assign(
            new Expr\Variable(self::OWN_VALIDATION_CONTEXT_VARIABLE),
            new Expr\BinaryOp\Plus(
                new Expr\Array_([new Expr\ArrayItem(
                    new Expr\BinaryOp\Coalesce(
                        new Expr\ArrayDimFetch(new Expr\Variable('context'), new Scalar\String_(self::CALLER_SKIP_KEY)),
                        new Expr\BinaryOp\Coalesce(
                            new Expr\ArrayDimFetch(new Expr\Variable('context'), new Scalar\String_('skip_validation')),
                            new Expr\ConstFetch(new Node\Name('false')),
                        ),
                    ),
                    new Scalar\String_('skip_validation'),
                )]),
                new Expr\Variable('context'),
            ),
        ));
    }

    /**
     * Makes the (de)normalizer calls of the statements and of the output
     * expression of a value pass the nested context, or the context given.
     *
     * @param Stmt[] $statements
     *
     * @return array{0: Stmt[], 1: Expr}
     */
    public static function useContext(array $statements, Expr $output, string $variable = self::CONTEXT_VARIABLE): array
    {
        $traverser = new NodeTraverser();
        $traverser->addVisitor(new class($variable) extends NodeVisitorAbstract {
            public function __construct(private readonly string $variable)
            {
            }

            public function leaveNode(Node $node)
            {
                if (!$node instanceof Expr\MethodCall || !$node->name instanceof Node\Identifier || !\in_array($node->name->toString(), ['normalize', 'denormalize'], true)) {
                    return null;
                }

                foreach ($node->args as $arg) {
                    if ($arg instanceof Node\Arg && $arg->value instanceof Expr\Variable && 'context' === $arg->value->name) {
                        $arg->value = new Expr\Variable($this->variable);
                    }
                }

                return null;
            }
        });

        /** @var Stmt[] $statements */
        $statements = $traverser->traverse($statements);
        /** @var Expr $output */
        [$output] = $traverser->traverse([$output]);

        return [$statements, $output];
    }

    /**
     * Whether the guesses are a single reference to a model without children.
     */
    private static function isReference($guesses, Registry $registry): bool
    {
        if (!\is_array($guesses) || 1 !== \count($guesses) || !($guess = reset($guesses)) instanceof ReferenceGuess) {
            return false;
        }

        $class = null !== $guess->getClassReference() ? $registry->getClass($guess->getClassReference()) : null;

        // OpenAPI ParentClass: the payload is denormalized to the child its discriminator names.
        return null === $class || !method_exists($class, 'getChildEntryKeys');
    }
}
