<?php

namespace Jane\Component\OpenApi31\Generator\Endpoint;

use Jane\Component\JsonSchema\Generator\Context\Context;
use Jane\Component\JsonSchema\JsonSchema\Model\JsonSchema;
use Jane\Component\JsonSchema\Tools\InflectorTrait;
use Jane\Component\JsonSchemaRuntime\Reference;
use Jane\Component\OpenApi31\Generator\EndpointGenerator;
use Jane\Component\OpenApi31\Generator\Parameter\NonBodyParameterGenerator;
use Jane\Component\OpenApi31\Generator\RequestBodyGenerator;
use Jane\Component\OpenApi31\Guesser\GuessClass;
use Jane\Component\OpenApi31\JsonSchema\Model\Parameter;
use Jane\Component\OpenApi31\JsonSchema\Model\RequestBody;
use Jane\Component\OpenApiCommon\Generator\Endpoint\ConstructorParametersTrait;
use Jane\Component\OpenApiCommon\Generator\Endpoint\OperationDocTrait;
use Jane\Component\OpenApiCommon\Generator\Endpoint\PathParameterNameTrait;
use Jane\Component\OpenApiCommon\Guesser\Guess\OperationGuess;
use PhpParser\Comment\Doc;
use PhpParser\Modifiers;
use PhpParser\Node;
use PhpParser\Node\Expr;
use PhpParser\Node\Name;
use PhpParser\Node\Stmt;

trait GetConstructorTrait
{
    use ConstructorParametersTrait;
    use GetResponseContentTrait;
    use InflectorTrait;
    use OperationDocTrait;
    use PathParameterNameTrait;

    public function getConstructor(OperationGuess $operation, Context $context, GuessClass $guessClass, NonBodyParameterGenerator $nonBodyParameterGenerator, RequestBodyGenerator $requestBodyGenerator): array
    {
        $pathParams = $pathParamsDoc = $pathParamsWithDefaultValue = $pathParamsWithDefaultValueDoc = $queryParamsDoc = $headerParamsDoc = $cookieParamsDoc = $methodStatements = $pathProperties = $queryParamsInfo = [];
        $bodyParam = $bodyDoc = $bodyAssign = null;
        $queryParamsRequired = $headerParamsRequired = $cookieParamsRequired = false;
        $parameters = [];
        $contentTypes = $this->getContentTypes($operation, $guessClass, $context);

        foreach ($operation->getParameters() as $key => $parameter) {
            if (\is_array($parameter) && isset($parameter['$ref'])) {
                $parameter = new Reference($parameter['$ref'], $operation->getReference() . '/parameters/' . $key);
            }

            if ($parameter instanceof Reference) {
                $parameter = $guessClass->resolveParameter($parameter);
            }

            if (!$parameter instanceof \stdClass && $parameter instanceof Parameter && $parameter->schema instanceof Reference) {
                [, $schema] = $guessClass->resolve($parameter->schema, JsonSchema::class);
                $parameter->schema = $schema;
            }

            $parameters[$key] = $parameter;
        }

        $requestBody = $operation->getOperation()->requestBody ?? null;
        $hasRequestBody = $requestBody instanceof RequestBody && null !== $requestBody->content;
        // the caller chooses the media type of a body declaring several
        $requestContentTypes = $hasRequestBody ? $requestBodyGenerator->getDeclaredContentTypes($requestBody) : [];
        $hasContentTypeChoice = \count($requestContentTypes) > 1;
        [$pathPropertyNames, $pathVariableNames] = $this->resolveConstructorParameterNames($parameters, $hasRequestBody, \count($contentTypes) > 1, $hasContentTypeChoice);

        foreach ($parameters as $key => $parameter) {
            if ($parameter instanceof Parameter && EndpointGenerator::IN_PATH === ($parameter->in ?? null)) {
                $pathPropertyName = $pathPropertyNames[$key];
                $pathVariableName = $pathVariableNames[$key];
                $pathParam = $nonBodyParameterGenerator->generateMethodParameter($parameter, $context, $operation->getReference() . '/parameters/' . $key, $pathVariableName);
                $pathParamDoc = $nonBodyParameterGenerator->generateMethodDocParameter($parameter, $context, $operation->getReference() . '/parameters/' . $key, $pathVariableName);
                // A parameter with a default, also null for an optional one, goes after the required ones.
                if (null === $pathParam?->default) {
                    $pathParams[] = $pathParam;
                    $pathParamsDoc[] = $pathParamDoc;
                } else {
                    $pathParamsWithDefaultValue[] = $pathParam;
                    $pathParamsWithDefaultValueDoc[] = $pathParamDoc;
                }

                $methodStatements[] = new Stmt\Expression(new Expr\Assign(new Expr\PropertyFetch(new Expr\Variable('this'), $pathPropertyName), new Expr\Variable($pathVariableName)));
                $pathProperties[] = new Stmt\Property(Modifiers::PROTECTED, [
                    new Stmt\PropertyProperty($pathPropertyName),
                ]);
            }

            if ($parameter instanceof Parameter && EndpointGenerator::IN_QUERY === ($parameter->in ?? null)) {
                $queryParamsDoc[] = $nonBodyParameterGenerator->generateOptionDocParameter($parameter, $context);
                $queryParamsInfo[$parameter->name ?? ''] = ['default' => $parameter->schema instanceof JsonSchema ? ($parameter->schema->default ?? null) : null, 'types' => $nonBodyParameterGenerator->getOptionAllowedTypes($parameter, $context)];
                $queryParamsRequired = $queryParamsRequired || $nonBodyParameterGenerator->isOptionRequired($parameter);
            }
            if ($parameter instanceof Parameter && EndpointGenerator::IN_HEADER === ($parameter->in ?? null)) {
                $headerParamsDoc[] = $nonBodyParameterGenerator->generateOptionDocParameter($parameter, $context);
                $headerParamsRequired = $headerParamsRequired || $nonBodyParameterGenerator->isOptionRequired($parameter);
            }
            if ($parameter instanceof Parameter && EndpointGenerator::IN_COOKIE === ($parameter->in ?? null)) {
                $cookieParamsDoc[] = $nonBodyParameterGenerator->generateOptionDocParameter($parameter, $context);
                $cookieParamsRequired = $cookieParamsRequired || $nonBodyParameterGenerator->isOptionRequired($parameter);
            }
        }

        if (($requestBody = $operation->getOperation()->requestBody ?? null) instanceof RequestBody && null !== $requestBody->content) {
            $bodyParam = $requestBodyGenerator->generateMethodParameter($requestBody, $operation->getReference() . '/requestBody', $context);
            $bodyDoc = $requestBodyGenerator->generateMethodDocParameter($requestBody, $operation->getReference() . '/requestBody', $context);
            $bodyAssign = new Stmt\Expression(new Expr\Assign(new Expr\PropertyFetch(new Expr\Variable('this'), 'body'), new Expr\Variable('requestBody')));
        }

        if (\count($contentTypes) > 1) {
            $pathProperties[] = new Stmt\Property(Modifiers::PROTECTED, [new Stmt\PropertyProperty('accept')], []);
        }

        $methodStatements = array_merge(
            $methodStatements,
            $bodyAssign !== null ? [$bodyAssign] : [],
            \count($queryParamsDoc) > 0 ? [new Stmt\Expression(new Expr\Assign(new Expr\PropertyFetch(new Expr\Variable('this'), 'queryParameters'), new Expr\Variable('queryParameters')))] : [],
            \count($headerParamsDoc) > 0 ? [new Stmt\Expression(new Expr\Assign(new Expr\PropertyFetch(new Expr\Variable('this'), 'headerParameters'), new Expr\Variable('headerParameters')))] : [],
            \count($cookieParamsDoc) > 0 ? [new Stmt\Expression(new Expr\Assign(new Expr\PropertyFetch(new Expr\Variable('this'), 'cookieParameters'), new Expr\Variable('cookieParameters')))] : [],
            \count($contentTypes) > 1 ? [new Stmt\Expression(new Expr\Assign(new Expr\PropertyFetch(new Expr\Variable('this'), 'accept'), new Expr\Variable('accept')))] : [],
            $hasContentTypeChoice ? [new Stmt\Expression(new Expr\Assign(
                new Expr\PropertyFetch(new Expr\Variable('this'), 'requestContentType'),
                new Expr\MethodCall(new Expr\Variable('this'), 'chooseRequestContentType', [
                    new Node\Arg(new Expr\Variable('contentType')),
                    new Node\Arg(new Expr\Array_(array_map(static fn (string $contentType): Expr\ArrayItem => new Expr\ArrayItem(new Node\Scalar\String_($contentType)), $requestContentTypes))),
                ])
            ))] : []
        );

        $docHeader = $this->operationDocHeader($operation);

        if (\count($methodStatements) === 0) {
            // No constructor: the header still documents the client method.
            return [null, [], implode("\n", array_merge(['/**'], $docHeader)), [], $queryParamsInfo];
        }

        $methodParams = $this->dropDefaultsBeforeRequired(array_merge(
            $pathParams,
            $pathParamsWithDefaultValue,
            $bodyParam ? [$bodyParam] : [],
            \count($queryParamsDoc) > 0 ? [$this->optionsArrayParameter('queryParameters', $queryParamsRequired)] : [],
            \count($headerParamsDoc) > 0 ? [$this->optionsArrayParameter('headerParameters', $headerParamsRequired)] : [],
            \count($cookieParamsDoc) > 0 ? [$this->optionsArrayParameter('cookieParameters', $cookieParamsRequired)] : [],
            \count($contentTypes) > 1 ? [new Node\Param(new Expr\Variable('accept'), new Expr\Array_(), new Name('array'))] : [],
            $hasContentTypeChoice ? [new Node\Param(new Expr\Variable('contentType'), new Expr\ConstFetch(new Name('null')), new Node\NullableType(new Node\Identifier('string')))] : []
        ));

        $methodDocumentations = array_merge(
            $pathParamsDoc,
            $pathParamsWithDefaultValueDoc,
            $bodyDoc ? [$bodyDoc] : [],
            \count($queryParamsDoc) > 0 ? [$nonBodyParameterGenerator->generateOptionsArrayDocParameter('queryParameters', $queryParamsDoc)] : [],
            \count($headerParamsDoc) > 0 ? [$nonBodyParameterGenerator->generateOptionsArrayDocParameter('headerParameters', $headerParamsDoc)] : [],
            \count($cookieParamsDoc) > 0 ? [$nonBodyParameterGenerator->generateOptionsArrayDocParameter('cookieParameters', $cookieParamsDoc)] : [],
            \count($contentTypes) > 1 ? [' * @param array $accept Accept content header ' .
                str_replace('*/', '*\\/', implode('|', $this->getContentTypes($operation, $guessClass, $context)))] : [],
            $hasContentTypeChoice ? [' * @param string|null $contentType Content-Type of the request body ' .
                str_replace('*/', '*\\/', implode('|', $requestContentTypes)) . ', null for the first one the body matches'] : []
        );

        $parametersDoc = [implode("\n", $methodDocumentations), ' */'];
        // The client method documentation, then the constructor one, without `@deprecated`.
        $methodParamsDoc = implode("\n", array_merge(['/**'], $docHeader, $parametersDoc));
        $constructorDoc = implode("\n", array_merge(['/**'], $this->operationDocHeader($operation, false, false), $parametersDoc));

        return [
            new Stmt\ClassMethod(
                '__construct',
                [
                    'flags' => Modifiers::PUBLIC,
                    'params' => $methodParams,
                    'stmts' => $methodStatements,
                ],
                [
                    'comments' => [
                        new Doc($constructorDoc),
                    ],
                ]
            ),
            $methodParams,
            $methodParamsDoc,
            $pathProperties,
            $queryParamsInfo,
        ];
    }

    /**
     * @param array<int|string, mixed> $parameters resolved parameters, indexed by their key in the operation
     *
     * @return array{0: array<int|string, string>, 1: array<int|string, string>} path property names and path variable names, indexed by parameter key
     */
    private function resolveConstructorParameterNames(array $parameters, bool $hasRequestBody, bool $hasAccept, bool $hasContentTypeChoice = false): array
    {
        $pathKeys = $names = [];
        $reservedVariables = $hasRequestBody ? ['requestBody'] : [];

        foreach ($parameters as $key => $parameter) {
            if (!$parameter instanceof Parameter) {
                continue;
            }

            if (EndpointGenerator::IN_PATH === ($parameter->in ?? null)) {
                $pathKeys[] = $key;
                $names[] = $parameter->name ?? null;
            } elseif (EndpointGenerator::IN_QUERY === ($parameter->in ?? null)) {
                $reservedVariables[] = 'queryParameters';
            } elseif (EndpointGenerator::IN_HEADER === ($parameter->in ?? null)) {
                $reservedVariables[] = 'headerParameters';
            } elseif (EndpointGenerator::IN_COOKIE === ($parameter->in ?? null)) {
                $reservedVariables[] = 'cookieParameters';
            }
        }

        if ($hasAccept) {
            $reservedVariables[] = 'accept';
        }

        if ($hasContentTypeChoice) {
            $reservedVariables[] = 'contentType';
        }

        return [
            array_combine($pathKeys, $this->resolvePathPropertyNames($names, $hasAccept)),
            array_combine($pathKeys, $this->resolveParameterVariableNames($names, array_values(array_unique($reservedVariables)))),
        ];
    }
}
