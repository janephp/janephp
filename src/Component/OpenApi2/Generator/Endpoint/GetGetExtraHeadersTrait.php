<?php

namespace Jane\Component\OpenApi2\Generator\Endpoint;

use Jane\Component\OpenApi2\JsonSchema\Model\OpenApi;
use Jane\Component\OpenApiCommon\Guesser\Guess\OperationGuess;
use PhpParser\Modifiers;
use PhpParser\Node\Expr;
use PhpParser\Node\Name;
use PhpParser\Node\Scalar;
use PhpParser\Node\Stmt;

trait GetGetExtraHeadersTrait
{
    use MediaTypesTrait;

    /**
     * It's a server side specification: what the operation produces is what the client accepts. The
     * operation's `produces` overrides the global one, and every media type but text/html is accepted.
     */
    public function getExtraHeadersMethod(OpenApi $openApi, OperationGuess $operation): ?Stmt\ClassMethod
    {
        $items = [];
        foreach ($this->effectiveProduces($openApi, $operation) as $mediaType) {
            if ('text/html' === $mediaType) {
                continue;
            }

            $items[] = new Expr\ArrayItem(new Scalar\String_($mediaType));
        }

        if ([] === $items) {
            return null;
        }

        return new Stmt\ClassMethod('getExtraHeaders', [
            'flags' => Modifiers::PUBLIC,
            'stmts' => [
                new Stmt\Return_(new Expr\Array_([
                    new Expr\ArrayItem(new Expr\Array_($items), new Scalar\String_('Accept')),
                ])),
            ],
            'returnType' => new Name('array'),
        ]);
    }
}
