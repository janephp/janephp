<?php

namespace Jane\Component\OpenApiCommon\Generator\Endpoint;

use Jane\Component\JsonSchema\Generator\Context\Context;
use Jane\Component\OpenApiCommon\Guesser\Guess\OperationGuess;
use Jane\Component\OpenApiCommon\Guesser\GuessClass;
use PhpParser\Modifiers;
use PhpParser\Node\Arg;
use PhpParser\Node\Expr;
use PhpParser\Node\Name;
use PhpParser\Node\Scalar;
use PhpParser\Node\Stmt;

trait GetGetExtraHeadersTrait
{
    public function getExtraHeadersMethod(OperationGuess $operation, GuessClass $guessClass, Context $context): ?Stmt\ClassMethod
    {
        $headers = [];
        $produces = $this->getContentTypes($operation, $guessClass, $context);

        if (\count($produces) === 0) {
            return null;
        }

        // Add all content types except text/html as default Accept content types, unless
        // text/html is the only one: an empty Accept would refuse every content type.
        $acceptable = array_values(array_filter($produces, static fn (string $contentType): bool => 'text/html' !== $contentType)) ?: $produces;
        $items = [];
        $accept = [];
        foreach ($acceptable as $contentType) {
            $items[] = new Expr\ArrayItem(new Scalar\String_($contentType));
            $accept[] = $contentType;
        }
        // Send several content types as one comma-separated line: an array value is
        // sent as one line per item, and some proxies keep only the first line.
        $headers[] = new Expr\ArrayItem(
            \count($accept) > 1 ? new Scalar\String_(implode(', ', $accept)) : new Expr\Array_($items),
            new Scalar\String_('Accept')
        );

        // The constructor only declares an `$accept` property for more than one
        // content type: a lone text/html one leaves no item but no property either.
        if (\count($items) === 1 || \count($produces) === 1) {
            return new Stmt\ClassMethod('getExtraHeaders', [
                'flags' => Modifiers::PUBLIC,
                'stmts' => [new Stmt\Return_(new Expr\Array_($headers))],
                'returnType' => new Name('array'),
            ]);
        }

        $returnDefault = new Stmt\If_(
            new Expr\FuncCall(new Name('empty'), [
                new Arg(new Expr\PropertyFetch(new Expr\Variable('this'), 'accept')),
            ]),
            [
                'stmts' => [
                    new Stmt\Return_(new Expr\Array_($headers)),
                ],
            ]
        );

        $returnAccept = new Stmt\Return_(new Expr\PropertyFetch(new Expr\Variable('this'), 'accept'));

        return new Stmt\ClassMethod('getExtraHeaders', [
            'flags' => Modifiers::PUBLIC,
            'stmts' => [$returnDefault, $returnAccept],
            'returnType' => new Name('array'),
        ]);
    }
}
