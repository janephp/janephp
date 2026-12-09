<?php

namespace Jane\Component\OpenApiCommon\Generator\RequestBodyContent;

use Jane\Component\JsonSchema\Generator\Context\Context;
use PhpParser\Node\Arg;
use PhpParser\Node\Expr;
use PhpParser\Node\Name;
use PhpParser\Node\Scalar;
use PhpParser\Node\Stmt;

class JsonBodyContentGenerator extends AbstractBodyContentGenerator
{
    public const JSON_TYPES = [
        'application/json',
        'application/merge-patch+json',
        'application/ld+json',
        'application/hal+json',
        'application/vnd.api+json',
        'application/problem+json',
    ];

    public function getSerializeStatements($content, string $contentType, string $reference, Context $context): array
    {
        $bodyExpr = new Expr\PropertyFetch(new Expr\Variable('this'), 'body');
        $serializeExpr = new Expr\MethodCall(
            new Expr\Variable('serializer'),
            'serialize',
            [
                new Arg($bodyExpr),
                new Arg(new Scalar\String_('json')),
            ]
        );

        $array = false;
        $schema = ($content->schema ?? null);
        $classGuess = $this->guessClass->guessClass($schema, $reference . '/schema', $context->getRegistry(), $array);

        // A PHP array with other keys than 0, 1, 2... encodes as a JSON object. A list (of models
        // or of scalars) must go out as a JSON array, so the keys are dropped. The type condition
        // already checked that the body is an array.
        if ($array && (null !== $classGuess || 'array' === $this->schemaTypeAndFormat($schema)[0])) {
            $serializeExpr = new Expr\MethodCall(
                new Expr\Variable('serializer'),
                'serialize',
                [
                    new Arg(new Expr\FuncCall(new Name('array_values'), [new Arg($bodyExpr)])),
                    new Arg(new Scalar\String_('json')),
                ]
            );
        }

        // A named-object payload normalized to an empty PHP array must be sent as a JSON object ('{}'),
        // not as an empty JSON array ('[]') (@see https://github.com/janephp/janephp/issues/680).
        // So must a free-form object (`type: object` without a model, a `$ref` to one, a map): the
        // body is a \stdClass.
        if (!$array && (null !== $classGuess || 'object' === $this->schemaTypeAndFormat($schema)[0] || [] !== $this->compositeClasses($content, $reference, $context))) {
            $serializeExpr = new Expr\StaticCall(
                new Name\FullyQualified(\sprintf('%s\\Runtime\\Client\\JsonPayload', $context->getCurrentSchema()->getNamespace())),
                'encode',
                [
                    new Arg(new Expr\Variable('serializer')),
                    new Arg($bodyExpr),
                ]
            );
        }

        // A date goes out as a JSON string, formatted as the model dates are (`date-format`, `full-date-format`).
        if (null !== ($dateFormat = $this->dateFormat($content))) {
            $serializeExpr = new Expr\FuncCall(new Name('json_encode'), [
                new Arg(new Expr\MethodCall($bodyExpr, 'format', [new Arg(new Scalar\String_($dateFormat))])),
                new Arg(new Expr\ConstFetch(new Name('\\JSON_THROW_ON_ERROR'))),
            ]);
        }

        return [new Stmt\Return_(new Expr\Array_([
            new Expr\Array_([
                new Expr\ArrayItem(
                    new Expr\Array_([new Expr\ArrayItem(new Scalar\String_($contentType))]),
                    new Scalar\String_('Content-Type')
                ),
            ]),
            $serializeExpr,
        ]))];
    }
}
