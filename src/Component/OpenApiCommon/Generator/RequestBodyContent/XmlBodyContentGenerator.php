<?php

namespace Jane\Component\OpenApiCommon\Generator\RequestBodyContent;

use Jane\Component\JsonSchema\Generator\Context\Context;
use PhpParser\Node\Arg;
use PhpParser\Node\Expr;
use PhpParser\Node\Scalar;
use PhpParser\Node\Stmt;

/**
 * An `application/xml`, `text/xml` or `+xml` body is encoded with the `xml` format of the serializer of
 * the client, which must have an encoder for it: it is never sent unencoded (@see BaseEndpoint::getEncodedBody()).
 */
class XmlBodyContentGenerator extends AbstractBodyContentGenerator
{
    public const XML_TYPES = [
        'application/xml',
        'text/xml',
    ];

    public function getSerializeStatements($content, string $contentType, string $reference, Context $context): array
    {
        return [new Stmt\Return_(new Expr\MethodCall(new Expr\Variable('this'), 'getEncodedBody', [
            new Arg(new Expr\Variable('serializer')),
            new Arg(new Scalar\String_('xml')),
            new Arg(new Scalar\String_($contentType)),
        ]))];
    }
}
