<?php

namespace Jane\Component\JsonSchema\Guesser\Guess;

use Jane\Component\JsonSchema\Generator\Context\Context;
use PhpParser\Node;
use PhpParser\Node\Arg;
use PhpParser\Node\Expr;
use PhpParser\Node\Name;
use PhpParser\Node\Stmt;

class ArrayType extends Type
{
    use CheckNullableTrait;

    protected Type $itemType;

    public function __construct(object $object, Type $itemType, string $type = 'array')
    {
        parent::__construct($object, $type);

        $this->itemType = $itemType;
    }

    public function getItemType(): Type
    {
        return $this->itemType;
    }

    public function getDocTypeHint(string $namespace): string|Name|null
    {
        if ($this->itemType instanceof MultipleType) {
            $typesString = [];

            foreach ($this->itemType->getTypes() as $type) {
                $typesString[] = \sprintf('list<%1$s>', $this->getItemDocTypeHint($type, $namespace));
            }

            return implode('|', $typesString);
        }

        return \sprintf('list<%1$s>', $this->getItemDocTypeHint($this->itemType, $namespace));
    }

    /**
     * Documented type of an item, including null when denormalizing the item can produce it.
     */
    protected function getItemDocTypeHint(Type $itemType, string $namespace): string
    {
        $docTypeHint = (string) $itemType->getDocTypeHint($namespace);

        $nullable = $itemType->canBeNull()
            || ($this->isNullable($itemType->getObject()) && 'mixed' !== $docTypeHint && !str_ends_with($docTypeHint, '|null'));

        return $nullable ? $docTypeHint . '|null' : $docTypeHint;
    }

    public function createDenormalizationStatement(Context $context, Expr $input, bool $normalizerFromObject = true): array
    {
        $valuesVar = new Expr\Variable($context->getUniqueVariableName('values'));
        $statements = [
            // $values = [];
            new Stmt\Expression(new Expr\Assign($valuesVar, $this->createArrayValueStatement($context))),
        ];

        $loopValueVar = new Expr\Variable($context->getUniqueVariableName('value'));
        $loopKeyVar = $this->createLoopKeyStatement($context);

        list($subStatements, $outputExpr) = $this->itemType->createDenormalizationStatement($context, $loopValueVar, $normalizerFromObject);

        $loopStatements = array_merge($subStatements, [
            new Stmt\Expression(new Expr\Assign($this->createLoopOutputAssignement($valuesVar, $loopKeyVar), $outputExpr)),
        ]);

        // A nullable item (a nullable list, date or enum) keeps its null instead of being iterated or parsed:
        // if (null === $value) { $values[] = null; continue; }
        if ($this->isNullable($this->itemType->getObject()) && $this->itemDenormalizationNeedsNullGuard($subStatements, $outputExpr, $loopValueVar)) {
            array_unshift($loopStatements, new Stmt\If_(new Expr\BinaryOp\Identical(new Expr\ConstFetch(new Name('null')), $loopValueVar), [
                'stmts' => [
                    new Stmt\Expression(new Expr\Assign($this->createLoopOutputAssignement($valuesVar, $loopKeyVar), new Expr\ConstFetch(new Name('null')))),
                    new Stmt\Continue_(),
                ],
            ]));
        }

        $statements[] = new Stmt\Foreach_($input, $loopValueVar, [
            'keyVar' => $loopKeyVar,
            'stmts' => $loopStatements,
        ]);

        return [$statements, $valuesVar];
    }

    /**
     * Whether denormalizing an item would fail on null: a union and a model already give null for null, and an item
     * taken as is keeps it.
     *
     * @param Stmt[] $subStatements
     */
    private function itemDenormalizationNeedsNullGuard(array $subStatements, Expr $outputExpr, Expr\Variable $loopValueVar): bool
    {
        if ($this->itemType instanceof MultipleType || $this->itemType instanceof ObjectType) {
            return false;
        }

        return [] !== $subStatements || $outputExpr !== $loopValueVar;
    }

    public function createConditionStatement(Expr $input): Expr
    {
        return new Expr\BinaryOp\BooleanAnd(
            parent::createConditionStatement($input),
            new Expr\MethodCall(new Expr\Variable('this'), 'isOnlyNumericKeys', [
                new Arg($input),
            ])
        );
    }

    public function createNormalizationStatement(Context $context, Expr $input, bool $normalizerFromObject = true, bool $inputMayBeNull = true): array
    {
        $valuesVar = new Expr\Variable($context->getUniqueVariableName('values'));
        $loopValueVar = new Expr\Variable($context->getUniqueVariableName('value'));
        $loopKeyVar = $this->createLoopKeyStatement($context);

        // Loop items keep their null-safety wrapper even when the array itself
        // is known non-null: item nullability is not implied by the array's.
        list($subStatements, $outputExpr) = $this->itemType->createNormalizationStatement($context, $loopValueVar, $normalizerFromObject);

        $loopStatements = array_merge($subStatements, [
            new Stmt\Expression(new Expr\Assign($this->createNormalizationLoopOutputAssignement($valuesVar, $loopKeyVar), $outputExpr)),
        ]);

        $fillStatements = [
            // $values = [];
            new Stmt\Expression(new Expr\Assign($valuesVar, $this->createNormalizationArrayValueStatement($context))),
            new Stmt\Foreach_($input, $loopValueVar, [
                'keyVar' => $loopKeyVar,
                'stmts' => $loopStatements,
            ]),
        ];

        if (!$inputMayBeNull) {
            return [$fillStatements, $valuesVar];
        }

        // The input may hold null, such as a nullable list that the API sent as null:
        // keep it null instead of iterating over it.
        // $values = null; if (null !== $input) { $values = []; foreach (...) { ... } }
        $statements = [
            new Stmt\Expression(new Expr\Assign($valuesVar, new Expr\ConstFetch(new Name('null')))),
            new Stmt\If_(new Expr\BinaryOp\NotIdentical(new Expr\ConstFetch(new Name('null')), $input), [
                'stmts' => $fillStatements,
            ]),
        ];

        return [$statements, $valuesVar];
    }

    public function getTypeHint(string $namespace): Node\Identifier
    {
        return new Node\Identifier('array');
    }

    protected function createArrayValueStatement(Context $context): Expr
    {
        return new Expr\Array_();
    }

    protected function createNormalizationArrayValueStatement(Context $context): Expr
    {
        return new Expr\Array_();
    }

    protected function createLoopKeyStatement(Context $context): ?Expr
    {
        return null;
    }

    protected function createLoopOutputAssignement(Expr $valuesVar, $loopKeyVar): Expr
    {
        return new Expr\ArrayDimFetch($valuesVar);
    }

    protected function createNormalizationLoopOutputAssignement(Expr $valuesVar, $loopKeyVar): Expr
    {
        return new Expr\ArrayDimFetch($valuesVar);
    }
}
