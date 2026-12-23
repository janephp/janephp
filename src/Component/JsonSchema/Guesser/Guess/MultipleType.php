<?php

namespace Jane\Component\JsonSchema\Guesser\Guess;

use Jane\Component\JsonSchema\Generator\Context\Context;
use PhpParser\Node;
use PhpParser\Node\Arg;
use PhpParser\Node\Expr;
use PhpParser\Node\Identifier;
use PhpParser\Node\Name;
use PhpParser\Node\Scalar;
use PhpParser\Node\Stmt;

class MultipleType extends Type
{
    /** @var array<array-key, non-empty-list<string>> The discriminator values of each branch added with some, by branch key */
    private array $discriminants = [];

    /**
     * @param array<Type> $types
     */
    public function __construct(
        object $object,
        protected array $types = [],
        protected ?string $discriminatorProperty = null,
    ) {
        parent::__construct($object, 'mixed');
    }

    /**
     * Sets discriminator property.
     */
    public function setDiscriminatorProperty(string $property): self
    {
        $this->discriminatorProperty = $property;

        return $this;
    }

    /**
     * Add a type.
     *
     * @param list<string> $discriminants The values of the discriminator property that select this type
     */
    public function addType(Type $type, array $discriminants = []): self
    {
        if ($type instanceof self) {
            foreach ($type->getTypes() as $subType) {
                $this->types[] = $subType;
            }

            return $this;
        }

        if ([] !== $discriminants) {
            $this->types[$discriminants[0]] = $type;
            $this->discriminants[$discriminants[0]] = $discriminants;
        } else {
            $this->types[] = $type;
        }

        return $this;
    }

    /**
     * Return a list of types.
     *
     * @return array<Type>
     */
    public function getTypes(): array
    {
        return $this->types;
    }

    /**
     * Emit branches from the most specific condition to the most generic one:
     * an array branch's condition (is_input && numeric keys) is a strict
     * subset of the object branches' condition, so it must come first or it
     * is statically unreachable (Mago paradoxical-condition). We have to
     * place mixed normalization path at the last.
     *
     * @return array<Type>
     */
    protected function getTypesSorted(): array
    {
        $types = $this->getTypes();
        $specificity = static function (Type $type): int {
            /* @var Type $type */
            if ($type instanceof ArrayType && !$type instanceof MapType) {
                return 0;
            }

            if ('mixed' === $type->getName() || ($type instanceof ObjectType && 'Reference' === $type->getClassName())) {
                return 2;
            }

            return 1;
        };
        // uasort keeps the original (possibly discriminator) keys attached to
        // each type, and is stable on ties since PHP 8.0.
        uasort($types, static function (Type $first, Type $second) use ($specificity): int {
            return $specificity($first) <=> $specificity($second);
        });

        return $types;
    }

    public function getDocTypeHint(string $namespace): string|Name|null
    {
        // An enum keeping unknown values documents its backing type once, after all branches.
        $unknownValueTypes = [];
        $stringTypes = array_map(static function ($type) use ($namespace, &$unknownValueTypes) {
            if ($type instanceof EnumType && null !== $type->getUnknownValueType()) {
                $unknownValueTypes[] = $type->getUnknownValueType();

                return $type->getTypeHint($namespace);
            }

            return $type->getDocTypeHint($namespace);
        }, $this->types);

        // A branch of the union without any usable type to document (e.g. an
        // empty `{}` sub-schema guessed as an unnamed Type) would otherwise
        // emit a malformed `@var ` tag: document it as `mixed` instead.
        $stringTypes = array_map(
            static fn (string|Name|null $typeHint): string|Name|null => null === $typeHint || '' === (string) $typeHint ? 'mixed' : $typeHint,
            $stringTypes
        );

        $stringTypes = array_map(static fn ($stringType): string => (string) $stringType, $stringTypes);

        // An empty usable-type union (every branch stripped by the guesser...
        // or resolved to nothing documentable) must not emit a malformed
        // empty `@var ` tag.
        $stringTypes = array_unique([...$stringTypes, ...$unknownValueTypes]);
        if ([] !== $unknownValueTypes && \in_array(Type::TYPE_NULL, $stringTypes, true)) {
            $stringTypes = [...array_diff($stringTypes, [Type::TYPE_NULL]), Type::TYPE_NULL];
        }

        $imploded = implode('|', $stringTypes);

        return '' === $imploded ? 'mixed' : $imploded;
    }

    public function getTypeHint(string $namespace): Identifier|Name|null
    {
        return $this->getNonNullType()?->getTypeHint($namespace);
    }

    public function getNativeTypeHint(string $namespace, bool $nullable): Node\ComplexType|Identifier|Name|null
    {
        return $this->getNonNullType()?->getNativeTypeHint($namespace, $nullable);
    }

    /**
     * Tell whether denormalizing any branch can produce null.
     */
    public function canBeNull(): bool
    {
        foreach ($this->types as $type) {
            if ($type->canBeNull()) {
                return true;
            }
        }

        return false;
    }

    /**
     * Return the only branch of the union, or its only branch besides null.
     */
    private function getNonNullType(): ?Type
    {
        if (1 === \count($this->types)) {
            return current($this->types);
        }

        // We have exactly two types: one null and an object
        if (2 === \count($this->types)) {
            list($type1, $type2) = array_values($this->types);

            if ($this->isOptionalType($type1)) {
                return $type2;
            }

            if ($this->isOptionalType($type2)) {
                return $type1;
            }
        }

        return null;
    }

    /**
     * @param array<array-key, Type> $types
     */
    private function hasLaterEnumWithBackingType(array $types, EnumType $enumType): bool
    {
        $after = false;
        foreach ($types as $type) {
            if ($type === $enumType) {
                $after = true;
            } elseif ($after && $type instanceof EnumType && $type->getName() === $enumType->getName()) {
                return true;
            }
        }

        return false;
    }

    private function isOptionalType(Type $nullType): bool
    {
        return 'null' === $nullType->getName();
    }

    private function isIssetCondition(Expr $condition): bool
    {
        return $condition instanceof Expr\FuncCall && $condition->name instanceof Name && 'isset' === $condition->name->toString();
    }

    /**
     * The values of the discriminator property that select a branch: the ones it was added with, else the one an
     * inline object branch narrows the property to (`const` or a one-value `enum`). Empty when the branch has none.
     *
     * @return list<string>
     */
    private function getBranchDiscriminants(int|string $key, Type $type): array
    {
        if (\array_key_exists($key, $this->discriminants)) {
            return $this->discriminants[$key];
        }

        if ($type instanceof ObjectType && \array_key_exists((string) $this->discriminatorProperty, $type->getNarrowedValues())) {
            return [(string) $type->getNarrowedValues()[(string) $this->discriminatorProperty]];
        }

        return [];
    }

    /**
     * @param non-empty-list<string> $discriminants
     */
    private function createDiscriminatorCondition(Expr $input, array $discriminants): Expr
    {
        $value = new Expr\ArrayDimFetch($input, new Scalar\String_($this->discriminatorProperty));
        $issetCondition = new Expr\FuncCall(new Name('isset'), [new Arg($value)]);

        // Both compare loosely, so an integer value of the data matches its mapping key, which is always a string.
        $valueCondition = 1 === \count($discriminants)
            ? new Expr\BinaryOp\Equal($value, new Scalar\String_($discriminants[0]))
            : new Expr\FuncCall(new Name('\in_array'), [
                new Arg($value),
                new Arg(new Expr\Array_(array_map(static fn (string $discriminant): Expr\ArrayItem => new Expr\ArrayItem(new Scalar\String_($discriminant)), $discriminants))),
            ]);

        return new Expr\BinaryOp\LogicalAnd($issetCondition, $valueCondition);
    }

    public function createDenormalizationStatement(Context $context, Expr $input, bool $normalizerFromObject = true): array
    {
        $output = new Expr\Variable($context->getUniqueVariableName('value'));
        $statements = [
            new Stmt\Expression(new Expr\Assign($output, $input)),
        ];

        /** @var Stmt\If_|null $ifStmt */
        $ifStmt = null;
        $hasNullBranch = false;
        [$types, $objectBranchConditions] = $this->getObjectBranchConditions($input, $this->getTypesSorted());
        $listItemConditions = $this->getListItemConditions($input, $types, false);

        if ($this->discriminatorProperty) {
            // A branch told by its discriminator value comes before one that is not, which takes any object.
            $discriminated = array_filter($types, fn (Type $type, int|string $key): bool => [] !== $this->getBranchDiscriminants($key, $type), \ARRAY_FILTER_USE_BOTH);
            $types = $discriminated + array_diff_key($types, $discriminated);
        }
        foreach ($types as $discriminant => $type) {
            if ($type instanceof EnumType) {
                $typeStatements = [];
                $typeOutput = $type->createUnionBranchValueStatement($input);
                $condition = $type->createUnionBranchConditionStatement($input, $this->hasLaterEnumWithBackingType($types, $type));
            } else {
                list($typeStatements, $typeOutput) = $type->createDenormalizationStatement($context, $input, $normalizerFromObject);
                $condition = $type->createConditionStatement($input);

                if (isset($objectBranchConditions[$discriminant])) {
                    $condition = new Expr\BinaryOp\BooleanAnd($condition, $objectBranchConditions[$discriminant]);
                }

                if (isset($listItemConditions[$discriminant])) {
                    $condition = new Expr\BinaryOp\BooleanAnd($condition, $listItemConditions[$discriminant]);
                }
            }

            if ($this->discriminatorProperty && [] !== ($branchDiscriminants = $this->getBranchDiscriminants($discriminant, $type))) {
                $condition = new Expr\BinaryOp\LogicalAnd($condition, $this->createDiscriminatorCondition($input, $branchDiscriminants));
            }
            $statement = array_merge($typeStatements, [new Stmt\Expression(new Expr\Assign($output, $typeOutput))]);

            // The mixed branch tests isset(), which is always true once the
            // null branch has failed (e.g. `type: [object, null]` without
            // properties): it is the catch-all, so it becomes the else.
            if (null !== $ifStmt && $hasNullBranch && $this->isIssetCondition($condition)) {
                $ifStmt->else = new Stmt\Else_($statement);

                break;
            }
            $hasNullBranch = $hasNullBranch || 'null' === $type->getName();

            if ($ifStmt === null) {
                $ifStmt = new Stmt\If_($condition, ['stmts' => $statement]);
            } else {
                $ifStmt->elseifs[] = new Stmt\ElseIf_($condition, $statement);
            }
        }

        if (null !== $ifStmt) {
            $this->appendDateFallbackStatements($context, $input, $output, $ifStmt);
            $statements[] = $ifStmt;
        }

        return [$statements, $output];
    }

    /**
     * Tell apart the models of a union whose branches are several objects.
     *
     * Each of them is an array once decoded, so without more the first model would take the data
     * of every branch, drop the properties it does not declare, and fail on an enum value of
     * another branch. A branch is picked, in this order:
     *
     * 1. through the property that the branches narrow to their own value (`const` or a one-value
     *    `enum`, `{"error": "invalid_grant"}`);
     * 2. when the data has a property that only this branch declares, and none that only another
     *    branch declares;
     * 3. when the data has no property that only another branch declares;
     * 4. a branch whose properties are unknown keeps its own condition.
     *
     * Data that no branch matches keeps its decoded value, untouched. An explicit discriminator
     * keeps its own conditions.
     *
     * @param array<array-key, Type> $types
     *
     * @return array{array<array-key, Type>, array<array-key, Expr>} The types, branches of an object in the order above, and the additional condition of each object branch
     */
    private function getObjectBranchConditions(Expr $input, array $types): array
    {
        if (null !== $this->discriminatorProperty) {
            return [$types, []];
        }

        /** @var array<array-key, ObjectType> $objectTypes */
        $objectTypes = array_filter($types, static fn (Type $type): bool => $type instanceof ObjectType && 'Reference' !== $type->getClassName());
        $classes = array_unique(array_map(static fn (ObjectType $type): string => $type->getFqdn(), $objectTypes));

        if (\count($classes) < 2) {
            return [$types, []];
        }

        // The property that the most branches narrow, each to a value of its own.
        $narrowedProperty = null;
        $narrowedBranches = [];
        foreach ($objectTypes as $objectType) {
            foreach (array_keys($objectType->getNarrowedValues()) as $property) {
                $branches = [];

                foreach ($objectTypes as $key => $candidate) {
                    if (\array_key_exists($property, $candidate->getNarrowedValues())) {
                        $branches[$key] = $candidate->getNarrowedValues()[$property];
                    }
                }

                $distinctValues = array_unique(array_map(static fn (int|string $value): string => \gettype($value) . ':' . $value, $branches));
                if (\count($branches) >= 2 && \count($distinctValues) === \count($branches) && \count($branches) > \count($narrowedBranches)) {
                    $narrowedProperty = (string) $property;
                    $narrowedBranches = $branches;
                }
            }
        }

        // The properties that only one branch declares.
        $ownProperties = [];
        foreach ($objectTypes as $key => $objectType) {
            $declaredProperties = $objectType->getDeclaredProperties();

            if (null === $declaredProperties) {
                continue;
            }

            $otherProperties = [];
            foreach ($objectTypes as $otherKey => $otherType) {
                if ($otherKey !== $key && $otherType->getFqdn() !== $objectType->getFqdn()) {
                    $otherProperties = [...$otherProperties, ...($otherType->getDeclaredProperties() ?? [])];
                }
            }

            $ownProperties[$key] = array_values(array_diff($declaredProperties, $otherProperties));
        }

        $conditions = [];
        $ranks = [];
        foreach ($objectTypes as $key => $objectType) {
            if (null !== $narrowedProperty && \array_key_exists($key, $narrowedBranches)) {
                $value = $narrowedBranches[$key];
                // ($input['property'] ?? null) === 'value'
                $conditions[$key] = new Expr\BinaryOp\Identical(
                    new Expr\BinaryOp\Coalesce(
                        new Expr\ArrayDimFetch($input, new Scalar\String_($narrowedProperty)),
                        new Expr\ConstFetch(new Name('null'))
                    ),
                    \is_int($value) ? new Scalar\LNumber($value) : new Scalar\String_($value)
                );
                $ranks[$key] = 0;

                continue;
            }

            if (!\array_key_exists($key, $ownProperties)) {
                $ranks[$key] = 3;

                continue;
            }

            $otherOwnProperties = [];
            foreach ($ownProperties as $otherKey => $properties) {
                if ($otherKey !== $key) {
                    $otherOwnProperties = [...$otherOwnProperties, ...$properties];
                }
            }

            $branchConditions = [];
            if ([] !== $ownProperties[$key]) {
                // [] !== \array_intersect_key($input, ['own' => true, ...])
                $branchConditions[] = new Expr\BinaryOp\NotIdentical(self::createEmptyArray(), self::createIntersectKeyCall($input, $ownProperties[$key]));
            }

            if ([] !== $otherOwnProperties) {
                // [] === \array_intersect_key($input, ['ownToAnother' => true, ...])
                $branchConditions[] = new Expr\BinaryOp\Identical(self::createEmptyArray(), self::createIntersectKeyCall($input, array_values(array_unique($otherOwnProperties))));
            }

            $ranks[$key] = [] !== $ownProperties[$key] ? 1 : 2;

            if ([] !== $branchConditions) {
                $conditions[$key] = array_reduce(
                    \array_slice($branchConditions, 1),
                    static fn (Expr $condition, Expr $branchCondition): Expr => new Expr\BinaryOp\BooleanAnd($condition, $branchCondition),
                    $branchConditions[0]
                );
            }
        }

        // Order the object branches as above, keeping their place among the other branches.
        $sortedObjectKeys = array_keys($objectTypes);
        usort($sortedObjectKeys, static fn (int|string $first, int|string $second): int => $ranks[$first] <=> $ranks[$second]);
        $sortedTypes = [];
        foreach ($types as $key => $type) {
            if (\array_key_exists($key, $objectTypes)) {
                $key = array_shift($sortedObjectKeys);
                $type = $objectTypes[$key];
            }

            $sortedTypes[$key] = $type;
        }

        return [$sortedTypes, $conditions];
    }

    /**
     * Tell apart the lists of a union with several list branches, `list<Cat>|list<int>`: every decoded list passes
     * the condition of each of them, so the first branch would take the data of all. A list branch is taken when
     * every item matches its item type (and, for models, the conditions telling the item models apart, see
     * getObjectBranchConditions()). A branch whose items can be anything keeps its own condition.
     *
     * @param array<array-key, Type> $types
     *
     * @return array<array-key, Expr> The additional condition of each list branch
     */
    private function getListItemConditions(Expr $input, array $types, bool $normalization): array
    {
        /** @var array<array-key, ArrayType> $listTypes */
        $listTypes = array_filter($types, static fn (Type $type): bool => $type instanceof ArrayType && !$type instanceof MapType && !$type instanceof TupleType);

        if (\count($listTypes) < 2) {
            return [];
        }

        $item = new Expr\Variable('item');
        $itemObjectConditions = [];
        if (!$normalization) {
            [, $itemObjectConditions] = $this->getObjectBranchConditions($item, array_map(static fn (ArrayType $type): Type => $type->getItemType(), $listTypes));
        }

        $conditions = [];
        foreach ($listTypes as $key => $listType) {
            $itemCondition = self::createItemCondition($listType->getItemType(), $item, $normalization);

            if (null === $itemCondition) {
                continue;
            }

            if (isset($itemObjectConditions[$key])) {
                $itemCondition = new Expr\BinaryOp\BooleanAnd($itemCondition, $itemObjectConditions[$key]);
            }

            // \count(\array_filter($input, static fn ($item) => <item condition>)) === \count($input)
            $conditions[$key] = new Expr\BinaryOp\Identical(
                new Expr\FuncCall(new Name('\count'), [new Arg(new Expr\FuncCall(new Name('\array_filter'), [
                    new Arg($input),
                    new Arg(new Expr\ArrowFunction(['static' => true, 'params' => [new Node\Param($item)], 'expr' => $itemCondition])),
                ]))]),
                new Expr\FuncCall(new Name('\count'), [new Arg($input)])
            );
        }

        return $conditions;
    }

    /**
     * The condition an item of a list branch must match, null when any item matches.
     */
    private static function createItemCondition(Type $itemType, Expr $item, bool $normalization): ?Expr
    {
        if ($itemType instanceof self) {
            $condition = null;

            foreach ($itemType->getTypes() as $type) {
                $typeCondition = self::createItemCondition($type, $item, $normalization);

                if (null === $typeCondition) {
                    return null;
                }

                $condition = null === $condition ? $typeCondition : new Expr\BinaryOp\BooleanOr($condition, $typeCondition);
            }

            return $condition;
        }

        if ('mixed' === $itemType->getName() || ($itemType instanceof ObjectType && 'Reference' === $itemType->getClassName())) {
            return null;
        }

        if ($itemType instanceof EnumType && !$normalization) {
            return $itemType->createUnionBranchConditionStatement($item, false);
        }

        return $normalization ? $itemType->createNormalizationConditionStatement($item) : $itemType->createConditionStatement($item);
    }

    private static function createEmptyArray(): Expr\Array_
    {
        return new Expr\Array_([], ['kind' => Expr\Array_::KIND_SHORT]);
    }

    /**
     * \array_intersect_key($input, ['property' => true, ...]).
     *
     * @param string[] $properties
     */
    private static function createIntersectKeyCall(Expr $input, array $properties): Expr\FuncCall
    {
        return new Expr\FuncCall(new Name('\array_intersect_key'), [
            new Arg($input),
            new Arg(new Expr\Array_(array_map(
                static fn (string $property): Node\ArrayItem => new Node\ArrayItem(new Expr\ConstFetch(new Name('true')), new Scalar\String_($property)),
                $properties
            ), ['kind' => Expr\Array_::KIND_SHORT])),
        ]);
    }

    /**
     * A string that matches no branch would otherwise fall through as the raw
     * input and TypeError any typed setter (GH#1038). When one of the branches
     * is a date, append two guards: an empty string resolves to null when the
     * union explicitly admits null (a deliberate leniency — an empty string is
     * the common wire encoding of an absent date, and unlike the plain date
     * property path the union has declared that absence is a valid value), and
     * any other non-parsing string is reported with the same clean
     * InvalidDateException the plain date path throws since GH#764 / GH#752.
     */
    private function appendDateFallbackStatements(Context $context, Expr $input, Expr $output, Stmt\If_ $ifStmt): void
    {
        // A catch-all else already takes every value no branch matched.
        if (null !== $this->discriminatorProperty || null !== $ifStmt->else) {
            return;
        }

        $dateFormat = null;
        $hasNullBranch = false;

        foreach ($this->getTypesSorted() as $type) {
            if (null === $dateFormat && ($type instanceof DateTimeType || $type instanceof DateType) && !empty($type->getInputFormat())) {
                $dateFormat = $type->getInputFormat();
            }

            if ('null' === $type->getName()) {
                $hasNullBranch = true;
            }
        }

        if (null === $dateFormat) {
            return;
        }

        if ($hasNullBranch) {
            // elseif ('' === $input) { $output = null; }
            $ifStmt->elseifs[] = new Stmt\ElseIf_(
                new Expr\BinaryOp\Identical(new Scalar\String_(''), $input),
                [new Stmt\Expression(new Expr\Assign($output, new Expr\ConstFetch(new Name('null'))))]
            );
        }

        // elseif (is_string($input)) { throw new InvalidDateException($input, $format); }
        $ifStmt->elseifs[] = new Stmt\ElseIf_(
            new Expr\FuncCall(new Name('is_string'), [new Arg($input)]),
            [new Stmt\Expression(new Expr\Throw_(new Expr\New_(
                new Name\FullyQualified(\sprintf('%s\\Runtime\\Normalizer\\InvalidDateException', $context->getCurrentSchema()->getNamespace())),
                [
                    new Arg($input),
                    new Arg(new Scalar\String_($dateFormat)),
                ]
            )))]
        );
    }

    public function createNormalizationStatement(Context $context, Expr $input, bool $normalizerFromObject = true, bool $inputMayBeNull = true): array
    {
        $output = new Expr\Variable($context->getUniqueVariableName('value'));
        $statements = [
            new Stmt\Expression(new Expr\Assign($output, $input)),
        ];

        /** @var Stmt\If_|null $ifStmt */
        $ifStmt = null;
        $types = $this->getTypesSorted();
        $listItemConditions = $this->getListItemConditions($input, $types, true);
        foreach ($types as $key => $type) {
            // Every branch condition (is_object(), is_string(), !is_null(), ...)
            // already guarantees a non-null input, so the branch statements are
            // emitted without their null-safety wrappers.
            list($typeStatements, $typeOutput) = $type->createNormalizationStatement($context, $input, $normalizerFromObject, false);

            $condition = $type->createNormalizationConditionStatement($input);
            if (isset($listItemConditions[$key])) {
                $condition = new Expr\BinaryOp\BooleanAnd($condition, $listItemConditions[$key]);
            }
            $statement = array_merge($typeStatements, [new Stmt\Expression(new Expr\Assign($output, $typeOutput))]);

            if ($ifStmt === null) {
                $ifStmt = new Stmt\If_($condition, ['stmts' => $statement]);
            } else {
                $ifStmt->elseifs[] = new Stmt\ElseIf_($condition, $statement);
            }
        }

        if (null !== $ifStmt) {
            $statements[] = $ifStmt;
        }

        return [$statements, $output];
    }
}
