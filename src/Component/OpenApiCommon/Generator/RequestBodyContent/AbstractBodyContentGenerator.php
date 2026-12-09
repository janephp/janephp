<?php

namespace Jane\Component\OpenApiCommon\Generator\RequestBodyContent;

use Jane\Component\JsonSchema\Generator\Context\Context;
use Jane\Component\JsonSchema\Guesser\Guess\ClassGuess;
use Jane\Component\JsonSchemaRuntime\Reference;
use Jane\Component\OpenApiCommon\Guesser\GuessClass;
use Jane\Component\OpenApiCommon\Naming\XNamespaceResolver;
use PhpParser\Node;
use PhpParser\Node\Arg;
use PhpParser\Node\Expr;
use PhpParser\Node\Name;
use PhpParser\Node\Scalar;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;

abstract class AbstractBodyContentGenerator implements RequestBodyContentGeneratorInterface
{
    protected GuessClass $guessClass;

    private readonly string $schemaClass;

    public const PHP_TYPE_MIXED = 'mixed';

    public function __construct(
        DenormalizerInterface $denormalizer,
        string $schemaClass,
        protected readonly string $dateFormat = \DateTimeInterface::RFC3339,
        protected readonly string $fullDateFormat = 'Y-m-d',
    ) {
        $this->schemaClass = $schemaClass;
        $this->guessClass = new GuessClass($schemaClass, $denormalizer);
    }

    public function getTypes($content, string $reference, Context $context): array
    {
        $schema = ($content->schema ?? null);
        $classGuess = $this->guessClass->guessClass($schema, $reference . '/schema', $context->getRegistry(), $array);

        if ($classGuess === null) {
            $compositeClasses = $this->compositeClasses($content, $reference, $context);
            if ([] !== $compositeClasses) {
                return [[...$compositeClasses, 'array'], false];
            }

            [$schemaTypes, $format] = $this->schemaTypesAndFormat($schema);
            $types = [];
            foreach ($schemaTypes ?: [null] as $type) {
                $types = array_merge($types, $this->schemaTypeToPHP($type, $format));
            }

            if (\in_array(self::PHP_TYPE_MIXED, $types, true)) {
                $types = [self::PHP_TYPE_MIXED];
            }

            if ($array) {
                $types = array_map(function ($type) {
                    return $type . '[]';
                }, $types);
            }

            return [array_values(array_unique($types)), $array];
        }

        $class = $this->classGuessToClass($classGuess, $context);

        if ($array) {
            $class .= '[]';
        }

        return [['\\' . $class], $array];
    }

    public function getTypeCondition($content, string $reference, Context $context): Node
    {
        $schema = ($content->schema ?? null);
        $classGuess = $this->guessClass->guessClass($schema, $reference . '/schema', $context->getRegistry(), $array);
        $bodyFetch = new Expr\PropertyFetch(new Expr\Variable('this'), 'body');

        if (null === $classGuess) {
            $compositeClasses = $this->compositeClasses($content, $reference, $context);
            if ([] !== $compositeClasses) {
                $conditions = array_map(static fn (string $class): Expr => new Expr\Instanceof_($bodyFetch, new Name($class)), $compositeClasses);
                // an array is still accepted, as before the branches were typed: it is sent as its JSON
                $conditions[] = new Expr\FuncCall(new Name('is_array'), [new Arg($bodyFetch)]);

                return $this->anyOf($conditions);
            }

            [$schemaTypes, $format] = $this->schemaTypesAndFormat($schema);
            $conditions = [];
            foreach ($schemaTypes ?: [null] as $type) {
                $condition = $this->typeToCondition($type, $format, $bodyFetch);
                if ($condition instanceof Expr\FuncCall && $condition->name instanceof Name && 'isset' === $condition->name->toString()) {
                    return $condition;
                }

                $conditions[] = $condition;
            }

            return $this->anyOf($conditions);
        }

        $class = $this->classGuessToClass($classGuess, $context);

        if ($array) {
            // The first item decides, whatever its key: an array that array_filter() or unset()
            // left with the keys 1 and 2 is still a list of models (@see JsonBodyContentGenerator).
            // An empty array is an empty list of models.
            return new Expr\BinaryOp\BooleanAnd(
                new Expr\FuncCall(new Name('is_array'), [new Arg($bodyFetch)]),
                new Expr\BinaryOp\BooleanOr(
                    new Expr\BinaryOp\Identical(new Expr\Array_([]), $bodyFetch),
                    new Expr\Instanceof_(
                        new Expr\BinaryOp\Coalesce(
                            new Expr\ArrayDimFetch(
                                new Expr\FuncCall(new Name('array_values'), [new Arg($bodyFetch)]),
                                new Scalar\Int_(0)
                            ),
                            new Expr\ConstFetch(new Name('null'))
                        ),
                        new Name('\\' . $class)
                    )
                )
            );
        }

        return new Expr\Instanceof_($bodyFetch, new Name('\\' . $class));
    }

    /**
     * Whether the schema of the media type allows null: `nullable: true` (OpenAPI 3.0) or a type
     * list holding `null` (OpenAPI 3.1).
     */
    public function isNullable($content): bool
    {
        $schema = ($content->schema ?? null);
        if ($schema instanceof Reference) {
            [, $schema] = $this->guessClass->resolve($schema, $this->schemaClass);
        }

        if (!$schema instanceof $this->schemaClass) {
            return false;
        }

        $type = ($schema->type ?? null);

        return true === (property_exists($schema, 'nullable') ? ($schema->nullable ?? null) : null)
            || (\is_array($type) && \in_array('null', $type, true));
    }

    /**
     * Read the (possibly union / array) type and format from a schema object.
     *
     * Works for the OpenAPI 3.0 Schema model (scalar type property) and the
     * JSON Schema based 3.1 model (type possibly returning an array).
     *
     * @return array{0: ?string, 1: ?string}
     */
    protected function schemaTypeAndFormat($schema): array
    {
        [$types, $format] = $this->schemaTypesAndFormat($schema);

        return [$types[0] ?? null, $format];
    }

    /**
     * The types of a schema, `null` left out (@see isNullable()), and its format. A 3.1 string
     * schema declaring a `contentMediaType` without a `contentEncoding` holds the raw content of
     * that media type: its format is `binary`.
     *
     * @return array{0: list<string>, 1: ?string}
     */
    protected function schemaTypesAndFormat($schema): array
    {
        if ($schema instanceof Reference) {
            [, $schema] = $this->guessClass->resolve($schema, $this->schemaClass);
        }

        if (!$schema instanceof $this->schemaClass) {
            return [[], null];
        }

        $type = ($schema->type ?? null);
        $types = array_values(array_filter(\is_array($type) ? $type : [$type], static fn ($type): bool => \is_string($type) && 'null' !== $type));

        $format = ($schema->format ?? null);
        if (null === $format && property_exists($schema, 'contentMediaType') && null !== ($schema->contentMediaType ?? null) && null === ($schema->contentEncoding ?? null)) {
            $format = 'binary';
        }

        return [$types, $format];
    }

    /**
     * The classes of a `oneOf` / `anyOf` schema whose every branch is a model, as fully qualified names.
     *
     * @return list<string> empty when a branch is not a model
     */
    protected function compositeClasses($content, string $reference, Context $context): array
    {
        $schema = ($content->schema ?? null);
        $resolved = $schema;
        if ($resolved instanceof Reference) {
            [, $resolved] = $this->guessClass->resolve($resolved, $this->schemaClass);
        }

        if (!$resolved instanceof $this->schemaClass) {
            return [];
        }

        $branchCount = 0;
        foreach (['anyOf', 'oneOf'] as $keyword) {
            $branches = property_exists($resolved, $keyword) ? ($resolved->{$keyword} ?? null) : null;
            $branchCount += \is_array($branches) ? \count($branches) : 0;
        }

        if (0 === $branchCount) {
            return [];
        }

        $classGuesses = $this->guessClass->guessCompositeClasses($schema, $reference . '/schema', $context->getRegistry());
        if (\count($classGuesses) !== $branchCount) {
            return [];
        }

        return array_values(array_unique(array_map(fn (ClassGuess $classGuess): string => '\\' . $this->classGuessToClass($classGuess, $context), $classGuesses)));
    }

    /**
     * The `format()` pattern of a date body, or null when the media type is not a date.
     */
    protected function dateFormat($content): ?string
    {
        [$types, $format] = $this->schemaTypesAndFormat($content->schema ?? null);

        if (['string'] !== $types) {
            return null;
        }

        return match ($format) {
            'date-time' => $this->dateFormat,
            'date' => $this->fullDateFormat,
            default => null,
        };
    }

    /**
     * @param non-empty-list<Expr> $conditions
     */
    private function anyOf(array $conditions): Expr
    {
        return array_reduce(\array_slice($conditions, 1), static fn (Expr $carry, Expr $condition): Expr => new Expr\BinaryOp\BooleanOr($carry, $condition), $conditions[0]);
    }

    private function classGuessToClass(ClassGuess $classGuess, Context $context): string
    {
        return $context->getRegistry()->getSchema($classGuess->getReference())->getNamespace() . '\\Model' . XNamespaceResolver::subNamespaceSuffix($classGuess) . '\\' . $classGuess->getName();
    }

    private function schemaTypeToPHP(?string $type, ?string $format = null): array
    {
        if (null === $format) {
            $format = 'default';
        }

        $convertArray = [
            'string' => [
                'default' => ['string'],
                'binary' => ['string', 'resource', '\\Psr\\Http\\Message\\StreamInterface'],
                'date-time' => ['\\DateTimeInterface'],
                'date' => ['\\DateTimeInterface'],
            ],
            'number' => [
                'default' => ['float'],
            ],
            'boolean' => [
                'default' => ['bool'],
            ],
            'integer' => [
                'default' => ['int'],
            ],
            'array' => [
                'default' => ['array'],
            ],
            'object' => [
                'default' => ['\\stdClass'],
            ],
            'file' => [
                'default' => ['string', 'resource'],
            ],
        ];

        if ($type === null || !isset($convertArray[$type]) || !isset($convertArray[$type][$format])) {
            return [self::PHP_TYPE_MIXED];
        }

        return $convertArray[$type][$format];
    }

    private function typeToCondition(?string $type, ?string $format, Expr $fetch): Expr
    {
        if (null === $format) {
            $format = 'default';
        }

        $inputArg = new Arg($fetch);

        $convertArray = [
            'string' => [
                'default' => new Expr\FuncCall(new Name('is_string'), [$inputArg]),
                'binary' => new Expr\BinaryOp\LogicalOr(
                    new Expr\BinaryOp\LogicalOr(
                        new Expr\FuncCall(new Name('is_string'), [$inputArg]),
                        new Expr\FuncCall(new Name('is_resource'), [$inputArg])
                    ),
                    new Expr\Instanceof_($fetch, new Name('\\Psr\\Http\\Message\\StreamInterface'))
                ),
                'date-time' => new Expr\Instanceof_($fetch, new Name('\\DateTimeInterface')),
                'date' => new Expr\Instanceof_($fetch, new Name('\\DateTimeInterface')),
            ],
            'number' => [
                'default' => new Expr\FuncCall(new Name('is_float'), [$inputArg]),
            ],
            'boolean' => [
                'default' => new Expr\FuncCall(new Name('is_bool'), [$inputArg]),
            ],
            'integer' => [
                'default' => new Expr\FuncCall(new Name('is_int'), [$inputArg]),
            ],
            'array' => [
                'default' => new Expr\FuncCall(new Name('is_array'), [$inputArg]),
            ],
            'object' => [
                'default' => new Expr\Instanceof_($fetch, new Name('\\stdClass')),
            ],
            'file' => [
                'default' => new Expr\BinaryOp\LogicalOr(
                    new Expr\FuncCall(new Name('is_string'), [$inputArg]),
                    new Expr\FuncCall(new Name('is_resource'), [$inputArg])
                ),
            ],
        ];

        if ($type === null || !isset($convertArray[$type]) || !isset($convertArray[$type][$format])) {
            return new Expr\FuncCall(new Name('isset'), [$inputArg]);
        }

        return $convertArray[$type][$format];
    }
}
