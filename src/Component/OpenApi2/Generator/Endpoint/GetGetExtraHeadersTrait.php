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
     * operation's `produces` overrides the global one, and every media type but text/html is accepted
     * (text/html too when it is the only one).
     */
    public function getExtraHeadersMethod(OpenApi $openApi, OperationGuess $operation): ?Stmt\ClassMethod
    {
        $produces = $this->effectiveProduces($openApi, $operation);
        // text/html is accepted only when it is the only media type: an operation producing
        // only text/html still asks for it.
        $acceptable = array_values(array_filter($produces, static fn (string $mediaType): bool => 'text/html' !== $mediaType)) ?: $produces;
        $items = [];
        foreach ($acceptable as $mediaType) {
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
