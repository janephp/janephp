<?php

namespace Jane\Component\JsonSchema\Guesser\Guess;

use Jane\Component\JsonSchema\Generator\Context\Context;
use PhpParser\Node\Expr;
use PhpParser\Node\Name;
use PhpParser\Node\Scalar;
use PhpParser\Node\Stmt;

/**
 * A list whose items are typed by their position: `prefixItems` (JSON Schema 2020-12) or an `items` array (up to
 * 2019-09). The items after the positional ones follow the rest type: `items` next to `prefixItems`,
 * `additionalItems` next to an `items` array, any value when the schema leaves it out. A `false` rest closes the
 * list.
 */
class TupleType extends ArrayType
{
    /**
     * @param list<Type> $positionalTypes
     * @param Type|null  $restType        null when no item may follow the positional ones
     */
    public function __construct(
        object $object,
        private readonly array $positionalTypes,
        private readonly ?Type $restType,
        private readonly int $minItems = 0,
    ) {
        parent::__construct($object, new MultipleType($object, array_values(array_filter([...$positionalTypes, $restType]))));
    }

    /**
     * `array{0: A, 1?: B, ...<int, R>}`: a position is optional from `minItems` on, and the shape stays open while
     * items may follow the positional ones, typed by the rest type. The `list{}` form with keys is not understood by
     * every static analyser.
     */
    public function getDocTypeHint(string $namespace): string|Name|null
    {
        $items = [];
        foreach ($this->positionalTypes as $position => $type) {
            $items[] = \sprintf('%d%s: %s', $position, $position < $this->minItems ? '' : '?', $this->getItemDocTypeHint($type, $namespace));
        }

        if (null !== $this->restType) {
            $restDocTypeHint = $this->getItemDocTypeHint($this->restType, $namespace);
            $items[] = 'mixed' === $restDocTypeHint ? '...' : \sprintf('...<int, %s>', $restDocTypeHint);
        }

        return \sprintf('array{%s}', implode(', ', $items));
    }

    public function createDenormalizationStatement(Context $context, Expr $input, bool $normalizerFromObject = true): array
    {
        return $this->createTupleStatements($context, $input, static fn (Type $type, Expr $value): array => $type->createDenormalizationStatement($context, $value, $normalizerFromObject));
    }

    public function createNormalizationStatement(Context $context, Expr $input, bool $normalizerFromObject = true, bool $inputMayBeNull = true): array
    {
        [$fillStatements, $valuesVar] = $this->createTupleStatements($context, $input, static fn (Type $type, Expr $value): array => $type->createNormalizationStatement($context, $value, $normalizerFromObject));

        if (!$inputMayBeNull) {
            return [$fillStatements, $valuesVar];
        }

        // $values = null; if (null !== $input) { ... }
        return [[
            new Stmt\Expression(new Expr\Assign($valuesVar, new Expr\ConstFetch(new Name('null')))),
            new Stmt\If_(new Expr\BinaryOp\NotIdentical(new Expr\ConstFetch(new Name('null')), $input), ['stmts' => $fillStatements]),
        ], $valuesVar];
    }

    /**
     * $values = [];
     * foreach ($input as $key => $value) {
     *     if (0 === $key) { $values[] = <first item>; } elseif (...) { ... } else { $values[] = <rest item>; }
     * }.
     *
     * @param callable(Type, Expr): array{Stmt[], Expr} $itemStatements
     *
     * @return array{Stmt[], Expr\Variable}
     */
    private function createTupleStatements(Context $context, Expr $input, callable $itemStatements): array
    {
        $valuesVar = new Expr\Variable($context->getUniqueVariableName('values'));
        $keyVar = new Expr\Variable($context->getUniqueVariableName('key'));
        $valueVar = new Expr\Variable($context->getUniqueVariableName('value'));

        $branch = static function (Type $type) use ($itemStatements, $valuesVar, $valueVar): array {
            [$statements, $output] = $itemStatements($type, $valueVar);

            return [...$statements, new Stmt\Expression(new Expr\Assign(new Expr\ArrayDimFetch($valuesVar), $output))];
        };

        $ifStmt = null;
        foreach ($this->positionalTypes as $position => $type) {
            $condition = new Expr\BinaryOp\Identical(new Scalar\LNumber($position), $keyVar);

            if (null === $ifStmt) {
                $ifStmt = new Stmt\If_($condition, ['stmts' => $branch($type)]);
            } else {
                $ifStmt->elseifs[] = new Stmt\ElseIf_($condition, $branch($type));
            }
        }

        // The items after the positional ones: typed by the rest type, kept as they are when the list is closed
        // (validation reports them).
        $ifStmt->else = new Stmt\Else_($branch($this->restType ?? new Type($this->object, 'mixed')));

        return [[
            new Stmt\Expression(new Expr\Assign($valuesVar, new Expr\Array_())),
            new Stmt\Foreach_($input, $valueVar, ['keyVar' => $keyVar, 'stmts' => [$ifStmt]]),
        ], $valuesVar];
    }
}
