<?php

namespace Jane\Component\OpenApi2\Generator\Endpoint;

use Jane\Component\JsonSchema\Generator\Context\Context;
use Jane\Component\JsonSchema\Tools\InflectorTrait;
use Jane\Component\JsonSchemaRuntime\Reference;
use Jane\Component\OpenApi2\Generator\Parameter\BodyParameterGenerator;
use Jane\Component\OpenApi2\Generator\Parameter\NonBodyParameterGenerator;
use Jane\Component\OpenApi2\Guesser\GuessClass;
use Jane\Component\OpenApi2\JsonSchema\Model\BodyParameter;
use Jane\Component\OpenApi2\JsonSchema\Model\FormDataParameterSubSchema;
use Jane\Component\OpenApi2\JsonSchema\Model\HeaderParameterSubSchema;
use Jane\Component\OpenApi2\JsonSchema\Model\PathParameterSubSchema;
use Jane\Component\OpenApi2\JsonSchema\Model\QueryParameterSubSchema;
use Jane\Component\OpenApiCommon\Generator\Endpoint\ConstructorParametersTrait;
use Jane\Component\OpenApiCommon\Generator\Endpoint\PathParameterNameTrait;
use Jane\Component\OpenApiCommon\Guesser\Guess\OperationGuess;
use PhpParser\Comment\Doc;
use PhpParser\Modifiers;
use PhpParser\Node\Expr;
use PhpParser\Node\Stmt;

trait GetConstructorTrait
{
    use ConstructorParametersTrait;
    use InflectorTrait;
    use PathParameterNameTrait;

    public function getConstructor(OperationGuess $operation, Context $context, GuessClass $guessClass, BodyParameterGenerator $bodyParameterGenerator, NonBodyParameterGenerator $nonBodyParameterGenerator): array
    {
        $pathParams = $pathParamsDoc = $pathParamsWithDefaultValue = $pathParamsWithDefaultValueDoc = $queryParamsDoc = $formParamsDoc = $headerParamsDoc = $methodStatements = $pathProperties = $queryParamsInfo = [];
        $bodyParam = $bodyDoc = $bodyAssign = null;
        $queryParamsRequired = $formParamsRequired = $headerParamsRequired = false;

        $parameters = $references = [];
        foreach ($operation->getParameters() as $key => $parameter) {
            $references[$key] = $operation->getReference() . '/parameters/' . $key;

            if ($parameter instanceof Reference) {
                // the model of a body parameter given as a reference is registered under the referenced parameter
                [$references[$key], $parameter] = $guessClass->resolveParameterWithReference($parameter);
            }

            $parameters[$key] = $parameter;
        }

        [$pathPropertyNames, $pathVariableNames, $bodyVariableName] = $this->resolveConstructorParameterNames($parameters);

        foreach ($parameters as $key => $parameter) {
            if ($parameter instanceof PathParameterSubSchema) {
                $pathPropertyName = $pathPropertyNames[$key];
                $pathVariableName = $pathVariableNames[$key];
                if (null === ($parameter->default ?? null)) {
                    $pathParams[] = $nonBodyParameterGenerator->generateMethodParameter($parameter, $context, $operation->getReference() . '/parameters/' . $key, $pathVariableName);
                    $pathParamsDoc[] = $nonBodyParameterGenerator->generateMethodDocParameter($parameter, $context, $operation->getReference() . '/parameters/' . $key, $pathVariableName);
                } else {
                    $pathParamsWithDefaultValue[] = $nonBodyParameterGenerator->generateMethodParameter($parameter, $context, $operation->getReference() . '/parameters/' . $key, $pathVariableName);
                    $pathParamsWithDefaultValueDoc[] = $nonBodyParameterGenerator->generateMethodDocParameter($parameter, $context, $operation->getReference() . '/parameters/' . $key, $pathVariableName);
                }

                $methodStatements[] = new Stmt\Expression(new Expr\Assign(new Expr\PropertyFetch(new Expr\Variable('this'), $pathPropertyName), new Expr\Variable($pathVariableName)));
                $pathProperties[] = new Stmt\Property(Modifiers::PROTECTED, [
                    new Stmt\PropertyProperty($pathPropertyName),
                ]);
            }

            if ($parameter instanceof BodyParameter) {
                $bodyParam = $bodyParameterGenerator->generateMethodParameter($parameter, $context, $references[$key], $bodyVariableName);
                $bodyDoc = $bodyParameterGenerator->generateMethodDocParameter($parameter, $context, $references[$key], $bodyVariableName);
                $bodyAssign = new Stmt\Expression(new Expr\Assign(new Expr\PropertyFetch(new Expr\Variable('this'), 'body'), new Expr\Variable($bodyVariableName)));
            }

            if ($parameter instanceof QueryParameterSubSchema) {
                $queryParamsDoc[] = $nonBodyParameterGenerator->generateOptionDocParameter($parameter);
                $queryParamsInfo[$parameter->name] = ['default' => $parameter->default ?? null, 'types' => $nonBodyParameterGenerator->getOptionAllowedTypes($parameter)];
                $queryParamsRequired = $queryParamsRequired || $nonBodyParameterGenerator->isOptionRequired($parameter);
            }

            if ($parameter instanceof FormDataParameterSubSchema) {
                $formParamsDoc[] = $nonBodyParameterGenerator->generateOptionDocParameter($parameter);
                $formParamsRequired = $formParamsRequired || $nonBodyParameterGenerator->isOptionRequired($parameter);
            }

            if ($parameter instanceof HeaderParameterSubSchema) {
                $headerParamsDoc[] = $nonBodyParameterGenerator->generateOptionDocParameter($parameter);
                $headerParamsRequired = $headerParamsRequired || $nonBodyParameterGenerator->isOptionRequired($parameter);
            }
        }

        $methodStatements = array_merge(
            $methodStatements,
            $bodyAssign !== null ? [$bodyAssign] : [],
            \count($queryParamsDoc) > 0 ? [new Stmt\Expression(new Expr\Assign(new Expr\PropertyFetch(new Expr\Variable('this'), 'queryParameters'), new Expr\Variable('queryParameters')))] : [],
            \count($formParamsDoc) > 0 ? [new Stmt\Expression(new Expr\Assign(new Expr\PropertyFetch(new Expr\Variable('this'), 'formParameters'), new Expr\Variable('formParameters')))] : [],
            \count($headerParamsDoc) > 0 ? [new Stmt\Expression(new Expr\Assign(new Expr\PropertyFetch(new Expr\Variable('this'), 'headerParameters'), new Expr\Variable('headerParameters')))] : []
        );

        if (\count($methodStatements) === 0) {
            return [null, [], '/**', [], $queryParamsInfo];
        }

        $methodParams = $this->dropDefaultsBeforeRequired(array_merge(
            $pathParams,
            $pathParamsWithDefaultValue,
            $bodyParam ? [$bodyParam] : [],
            \count($queryParamsDoc) > 0 ? [$this->optionsArrayParameter('queryParameters', $queryParamsRequired)] : [],
            \count($formParamsDoc) > 0 ? [$this->optionsArrayParameter('formParameters', $formParamsRequired)] : [],
            \count($headerParamsDoc) > 0 ? [$this->optionsArrayParameter('headerParameters', $headerParamsRequired)] : []
        ));

        $methodDocumentations = array_merge(
            $pathParamsDoc,
            $pathParamsWithDefaultValueDoc,
            $bodyDoc ? [$bodyDoc] : [],
            \count($queryParamsDoc) > 0 ? [$nonBodyParameterGenerator->generateOptionsArrayDocParameter('queryParameters', $queryParamsDoc)] : [],
            \count($formParamsDoc) > 0 ? [$nonBodyParameterGenerator->generateOptionsArrayDocParameter('formParameters', $formParamsDoc)] : [],
            \count($headerParamsDoc) > 0 ? [$nonBodyParameterGenerator->generateOptionsArrayDocParameter('headerParameters', $headerParamsDoc)] : []
        );

        $methodParamsDoc = ['/**'];
        if ($operation->getOperation()->description ?? null) {
            foreach (explode("\n", $operation->getOperation()->description ?? null) as $line) {
                $methodParamsDoc[] = rtrim(' * ' . str_replace('*/', '*\\/', $line));
            }
        }
        $methodParamsDoc[] = implode("\n", $methodDocumentations);
        $methodParamsDoc[] = ' */';

        $methodParamsDoc = implode("\n", $methodParamsDoc);

        return [new Stmt\ClassMethod('__construct', [
            'flags' => Modifiers::PUBLIC,
            'params' => $methodParams,
            'stmts' => $methodStatements,
        ], [
            'comments' => [new Doc($methodParamsDoc),
            ], ]), $methodParams, $methodParamsDoc, $pathProperties, $queryParamsInfo];
    }

    /**
     * The path parameters keep their names first; the body comes after them,
     * so a body named like a path parameter (or like "$queryParameters") is the
     * one that gets a suffix.
     *
     * @param array<int|string, mixed> $parameters resolved parameters, indexed by their key in the operation
     *
     * @return array{0: array<int|string, string>, 1: array<int|string, string>, 2: string} path property names and path variable names indexed by parameter key, then the body variable name
     */
    private function resolveConstructorParameterNames(array $parameters): array
    {
        $pathKeys = $names = [];
        $bodyName = '';
        $reservedVariables = [];

        foreach ($parameters as $key => $parameter) {
            if ($parameter instanceof PathParameterSubSchema) {
                $pathKeys[] = $key;
                $names[] = $parameter->name;
            } elseif ($parameter instanceof BodyParameter) {
                $bodyName = $parameter->name ?? '';
            } elseif ($parameter instanceof QueryParameterSubSchema) {
                $reservedVariables[] = 'queryParameters';
            } elseif ($parameter instanceof FormDataParameterSubSchema) {
                $reservedVariables[] = 'formParameters';
            } elseif ($parameter instanceof HeaderParameterSubSchema) {
                $reservedVariables[] = 'headerParameters';
            }
        }

        $propertyNames = $this->resolvePathPropertyNames($names);
        $variableNames = $this->resolveParameterVariableNames(array_merge($names, [$bodyName]), array_values(array_unique($reservedVariables)));
        $bodyVariableName = array_pop($variableNames);

        return [array_combine($pathKeys, $propertyNames), array_combine($pathKeys, $variableNames), $bodyVariableName];
    }
}
