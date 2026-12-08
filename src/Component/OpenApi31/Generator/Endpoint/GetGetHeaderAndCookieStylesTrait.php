<?php

namespace Jane\Component\OpenApi31\Generator\Endpoint;

use Jane\Component\JsonSchemaRuntime\Reference;
use Jane\Component\OpenApi31\Generator\EndpointGenerator;
use Jane\Component\OpenApi31\Guesser\GuessClass;
use Jane\Component\OpenApi31\JsonSchema\Model\Parameter;
use Jane\Component\OpenApiCommon\Guesser\Guess\OperationGuess;
use PhpParser\Modifiers;
use PhpParser\Node\Expr;
use PhpParser\Node\Name;
use PhpParser\Node\Scalar;
use PhpParser\Node\Stmt;

trait GetGetHeaderAndCookieStylesTrait
{
    use ParameterContentTypeTrait;

    /**
     * Declares the serialization of the header parameters the runtime cannot send as is: the ones
     * with a `content` (encoded with its media type) and the arrays and objects (`simple` style).
     */
    public function getHeaderStylesMethod(OperationGuess $operation, GuessClass $guessClass): ?Stmt\ClassMethod
    {
        $styles = [];
        foreach ($this->getParametersIn($operation, $guessClass, EndpointGenerator::IN_HEADER) as $parameter) {
            $contentType = $this->getParameterContentType($parameter);
            if (null !== $contentType) {
                $styles[$parameter->name] = [new Expr\ArrayItem(new Scalar\String_($contentType), new Scalar\String_('contentType'))];

                continue;
            }

            if (null === $guessClass->allowsCollection($parameter->schema ?? null)) {
                continue;
            }

            $styles[$parameter->name] = [
                new Expr\ArrayItem(new Scalar\String_('simple'), new Scalar\String_('style')),
                new Expr\ArrayItem(new Expr\ConstFetch(new Name(($parameter->explode ?? false) ? 'true' : 'false')), new Scalar\String_('explode')),
            ];
        }

        return $this->createStylesMethod('getHeaderStyles', $styles);
    }

    /**
     * Declares the cookie parameters with a `content`, encoded with its media type.
     */
    public function getCookieStylesMethod(OperationGuess $operation, GuessClass $guessClass): ?Stmt\ClassMethod
    {
        $styles = [];
        foreach ($this->getParametersIn($operation, $guessClass, EndpointGenerator::IN_COOKIE) as $parameter) {
            $contentType = $this->getParameterContentType($parameter);
            if (null !== $contentType) {
                $styles[$parameter->name] = [new Expr\ArrayItem(new Scalar\String_($contentType), new Scalar\String_('contentType'))];
            }
        }

        return $this->createStylesMethod('getCookieStyles', $styles);
    }

    /**
     * @return list<Parameter>
     */
    private function getParametersIn(OperationGuess $operation, GuessClass $guessClass, string $in): array
    {
        $parameters = [];
        foreach ($operation->getParameters() as $parameter) {
            if ($parameter instanceof Reference) {
                $parameter = $guessClass->resolveParameter($parameter);
            }

            if ($parameter instanceof Parameter && $in === ($parameter->in ?? null) && null !== ($parameter->name ?? null)) {
                $parameters[] = $parameter;
            }
        }

        return $parameters;
    }

    /**
     * @param array<string, list<Expr\ArrayItem>> $styles
     */
    private function createStylesMethod(string $methodName, array $styles): ?Stmt\ClassMethod
    {
        if ([] === $styles) {
            return null;
        }

        $arrayItems = [];
        foreach ($styles as $parameterName => $items) {
            $arrayItems[] = new Expr\ArrayItem(new Expr\Array_($items), new Scalar\String_((string) $parameterName));
        }

        return new Stmt\ClassMethod($methodName, [
            'flags' => Modifiers::PROTECTED,
            'stmts' => [
                new Stmt\Return_(new Expr\Array_($arrayItems)),
            ],
            'returnType' => new Name('array'),
        ]);
    }
}
