<?php

namespace Jane\Component\OpenApiCommon\Generator\RequestBodyContent;

use Jane\Component\JsonSchema\Generator\Context\Context;
use PhpParser\Node\Arg;
use PhpParser\Node\Expr;
use PhpParser\Node\Scalar;
use PhpParser\Node\Stmt;

/**
 * A body of any other media type (`text/plain`, `application/octet-stream`, `*\/*`...) is sent as is:
 * a string or a resource as its content, a scalar as its string, an array or an object as its JSON
 * (@see BaseEndpoint::getRawBody()). A media type range is replaced by a concrete type when sent.
 */
class DefaultBodyContentGenerator extends AbstractBodyContentGenerator
{
    public function getSerializeStatements($content, string $contentType, string $reference, Context $context): array
    {
        $bodyExpr = new Expr\PropertyFetch(new Expr\Variable('this'), 'body');

        if (null !== ($dateFormat = $this->dateFormat($content))) {
            return [new Stmt\Return_(new Expr\Array_([
                new Expr\Array_([
                    new Expr\ArrayItem(
                        new Expr\Array_([new Expr\ArrayItem(new Scalar\String_($contentType))]),
                        new Scalar\String_('Content-Type')
                    ),
                ]),
                new Expr\MethodCall($bodyExpr, 'format', [new Arg(new Scalar\String_($dateFormat))]),
            ]))];
        }

        return [new Stmt\Return_(new Expr\MethodCall(new Expr\Variable('this'), 'getRawBody', [
            new Arg(new Scalar\String_($contentType)),
            new Arg(new Expr\Variable('serializer')),
        ]))];
    }
}
