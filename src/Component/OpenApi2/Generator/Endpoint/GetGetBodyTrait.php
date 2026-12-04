<?php

namespace Jane\Component\OpenApi2\Generator\Endpoint;

use Jane\Component\JsonSchema\Generator\Context\Context;
use Jane\Component\JsonSchemaRuntime\Reference;
use Jane\Component\OpenApi2\JsonSchema\Model\BodyParameter;
use Jane\Component\OpenApi2\JsonSchema\Model\FormDataParameterSubSchema;
use Jane\Component\OpenApi2\JsonSchema\Model\OpenApi;
use Jane\Component\OpenApi2\JsonSchema\Model\Schema;
use Jane\Component\OpenApiCommon\Guesser\Guess\OperationGuess;
use PhpParser\Modifiers;
use PhpParser\Node\Arg;
use PhpParser\Node\Expr;
use PhpParser\Node\Name;
use PhpParser\Node\Param;
use PhpParser\Node\Scalar;
use PhpParser\Node\Stmt;
use Symfony\Component\Serializer\SerializerInterface;

trait GetGetBodyTrait
{
    use MediaTypesTrait;

    public function getGetBody(OperationGuess $operation, Context $context): Stmt\ClassMethod
    {
        $hasBody = $isSerializableBody = $isFormBody = $hasFileInForm = false;
        $isObjectBody = $isStringBody = $isStructuredBody = $isBinaryBody = false;
        $openApi = $context->getCurrentSchema()->getParsed();
        $consumes = $this->effectiveConsumes($openApi instanceof OpenApi ? $openApi : null, $operation);
        $jsonType = $this->firstJsonMediaType($consumes);

        foreach ($operation->getParameters() as $key => $parameter) {
            $parameterReference = $operation->getReference() . '/parameters/' . $key;

            if ($parameter instanceof Reference) {
                [$parameterReference, $parameter] = $this->guessClass->resolveParameterWithReference($parameter);
            }

            if ($parameter instanceof BodyParameter && ($parameter->schema ?? null) !== null) {
                $hasBody = true;

                $schema = ($parameter->schema ?? null);
                $array = false;
                $classGuess = $this->guessClass->guessClass($schema, $parameterReference, $context->getRegistry(), $array);

                if (null !== $classGuess) {
                    // A named-object payload normalized to an empty PHP array must be sent as a JSON object
                    // ('{}'), not as an empty JSON array ('[]') (@see https://github.com/janephp/janephp/issues/680).
                    $isSerializableBody = $isStructuredBody = true;
                    $isObjectBody = !$array;
                } elseif ($schema instanceof Schema && 'object' === ($schema->type ?? null)) {
                    // So must a free-form object (`type: object` without a model, a `$ref` to one, a
                    // map): the body is a \stdClass. guessClass() resolved a reference in $schema.
                    $isSerializableBody = $isStructuredBody = true;
                    $isObjectBody = true;
                } elseif ($schema instanceof Schema && \in_array($schema->type ?? null, ['string', 'file'], true)) {
                    $isStringBody = true;
                    // Binary content is never JSON encoded, nor labelled as JSON.
                    $isBinaryBody = 'file' === $schema->type || 'binary' === ($schema->format ?? null);
                    $isSerializableBody = null !== $jsonType && !$isBinaryBody;
                } else {
                    // An integer, a number, a boolean, an array, or a schema without a type.
                    $isSerializableBody = true;
                    $isStructuredBody = !$schema instanceof Schema || \in_array($schema->type ?? null, ['array', null], true);
                }
            }

            if ($parameter instanceof FormDataParameterSubSchema) {
                $isFormBody = true;

                if (($parameter->type ?? null) === 'file') {
                    $hasFileInForm = true;
                }
            }
        }

        $method = new Stmt\ClassMethod('getBody', [
            'flags' => Modifiers::PUBLIC,
            'params' => [
                new Param(new Expr\Variable('serializer'), null, new Name\FullyQualified(SerializerInterface::class)),
            ],
            'returnType' => new Name('array'),
        ]);

        if ($hasBody) {
            // Binary content is never labelled as JSON.
            $bodyConsumes = $isBinaryBody ? array_values(array_filter($consumes, fn (string $type): bool => !$this->isJsonMediaType($type))) : $consumes;
            $method->stmts = [new Stmt\Return_($this->getBodyCall($bodyConsumes, $jsonType, $isSerializableBody, $isObjectBody, $isStringBody, $isStructuredBody))];

            return $method;
        }

        // multipart/form-data is used for a file parameter, and when the operation consumes it
        // (unless it prefers application/x-www-form-urlencoded).
        $isMultipart = $hasFileInForm || (\in_array('multipart/form-data', $consumes, true) && 'application/x-www-form-urlencoded' !== ($consumes[0] ?? null));

        if ($isFormBody && $isMultipart) {
            $method->stmts = [
                new Stmt\Return_(new Expr\MethodCall(
                    new Expr\Variable('this'),
                    'getMultipartBody'
                )),
            ];

            return $method;
        }

        if ($isFormBody) {
            $method->stmts = [
                new Stmt\Return_(new Expr\MethodCall(
                    new Expr\Variable('this'),
                    'getFormBody'
                )),
            ];

            return $method;
        }

        $method->stmts = [
            new Stmt\Return_(new Expr\Array_([
                new Expr\Array_(),
                new Expr\ConstFetch(new Name('null')),
            ])),
        ];

        return $method;
    }

    /**
     * A body is sent as JSON when the operation consumes a JSON type or declares nothing, with that
     * type as Content-Type. Otherwise it is form encoded for application/x-www-form-urlencoded, and
     * sent as is with the first type the operation consumes. A model, an object or an array that
     * the operation does not consume as JSON nor as a form keeps going out as JSON.
     *
     * @param string[] $consumes
     */
    private function getBodyCall(array $consumes, ?string $jsonType, bool $isSerializableBody, bool $isObjectBody, bool $isStringBody, bool $isStructuredBody): Expr
    {
        $serializer = new Arg(new Expr\Variable('serializer'));
        $contentType = $consumes[0] ?? null;
        $isForm = 'application/x-www-form-urlencoded' === $contentType && !$isStringBody;

        // A model, an object or an array has no other serialization than JSON: it keeps going out
        // as JSON when the operation consumes neither JSON nor a form (application/xml...).
        if ($isSerializableBody && ([] === $consumes || null !== $jsonType || ($isStructuredBody && !$isForm))) {
            $arguments = [$serializer];
            if (null !== $jsonType && 'application/json' !== $jsonType) {
                $arguments[] = new Arg(new Scalar\String_($jsonType));
            }

            return new Expr\MethodCall(new Expr\Variable('this'), $isObjectBody ? 'getSerializedObjectBody' : 'getSerializedBody', $arguments);
        }

        if ($isForm) {
            return new Expr\MethodCall(new Expr\Variable('this'), 'getFormEncodedBody', [$serializer]);
        }

        if (null === $contentType) {
            // A string body of an operation that declares no media type keeps going out as is,
            // without a Content-Type.
            return new Expr\Array_([
                new Expr\ArrayItem(new Expr\Array_()),
                new Expr\ArrayItem(new Expr\PropertyFetch(new Expr\Variable('this'), 'body')),
            ]);
        }

        return new Expr\MethodCall(new Expr\Variable('this'), 'getRawBody', [new Arg(new Scalar\String_($contentType))]);
    }
}
