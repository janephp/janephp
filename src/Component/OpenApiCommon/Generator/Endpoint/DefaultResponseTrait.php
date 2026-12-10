<?php

namespace Jane\Component\OpenApiCommon\Generator\Endpoint;

use Jane\Component\OpenApiCommon\Generator\Traits\StatusCodeRangeTrait;
use PhpParser\Node\Expr;
use PhpParser\Node\Scalar;
use PhpParser\Node\Stmt;

/**
 * The `default` response covers the statuses no other response declares. Its statements are
 * generated twice, shared by every OpenAPI version: for a 2xx status, which returns its value,
 * and for any other one, which throws the `default` exception of the operation.
 */
trait DefaultResponseTrait
{
    use StatusCodeRangeTrait;

    /**
     * True while the statements of a non-2xx status reaching the `default` response are
     * generated.
     */
    private bool $defaultResponseIsError = false;

    /**
     * Run $generate for a non-2xx status reaching the `default` response.
     *
     * @template T
     *
     * @param callable(): T $generate
     *
     * @return T
     */
    private function generateDefaultErrorStatements(callable $generate): mixed
    {
        $this->defaultResponseIsError = true;

        try {
            return $generate();
        } finally {
            $this->defaultResponseIsError = false;
        }
    }

    /**
     * `if ($status >= 200 && $status < 300) { <success> } else { <error> }`.
     *
     * @param Stmt[] $successStatements
     * @param Stmt[] $errorStatements   None with `generate-error-exceptions: false`
     */
    private function createDefaultResponseStatement(array $successStatements, array $errorStatements): Stmt\If_
    {
        return new Stmt\If_(
            new Expr\BinaryOp\BooleanAnd(
                new Expr\BinaryOp\GreaterOrEqual(new Expr\Variable('status'), new Scalar\LNumber(200)),
                new Expr\BinaryOp\Smaller(new Expr\Variable('status'), new Scalar\LNumber(300))
            ),
            [
                'stmts' => $successStatements,
                'else' => [] === $errorStatements ? null : new Stmt\Else_($errorStatements),
            ]
        );
    }

    /**
     * The lowest status a response handles: 200 for the `default` response of a 2xx status,
     * 400 for that of any other one.
     */
    private function statusLowerBound(string $status): int
    {
        if ('default' === $status) {
            return $this->defaultResponseIsError ? 400 : 200;
        }

        return $this->isStatusCodeRange($status) ? $this->statusCodeRangeBounds($status)[0] : (int) $status;
    }

    /**
     * Whether the statements being generated are those of a non-2xx status reaching the
     * `default` response.
     */
    private function isDefaultErrorPass(string $status): bool
    {
        return 'default' === $status && $this->defaultResponseIsError;
    }
}
