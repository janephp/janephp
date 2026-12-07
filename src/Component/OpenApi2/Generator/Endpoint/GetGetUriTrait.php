<?php

namespace Jane\Component\OpenApi2\Generator\Endpoint;

use Jane\Component\JsonSchema\Tools\InflectorTrait;
use Jane\Component\JsonSchemaRuntime\Reference;
use Jane\Component\OpenApi2\Guesser\GuessClass;
use Jane\Component\OpenApi2\JsonSchema\Model\OpenApi;
use Jane\Component\OpenApi2\JsonSchema\Model\PathParameterSubSchema;
use Jane\Component\OpenApiCommon\Generator\Endpoint\PathParameterNameTrait;
use Jane\Component\OpenApiCommon\Guesser\Guess\OperationGuess;
use PhpParser\Modifiers;
use PhpParser\Node\Arg;
use PhpParser\Node\ArrayItem;
use PhpParser\Node\Expr;
use PhpParser\Node\Name;
use PhpParser\Node\Scalar;
use PhpParser\Node\Stmt;

trait GetGetUriTrait
{
    use GetGetCollectionStylesTrait;
    use InflectorTrait;
    use PathParameterNameTrait;

    public function getGetUri(OperationGuess $operation, GuessClass $guessClass, ?OpenApi $openApi = null): Stmt\ClassMethod
    {
        $path = $this->basePathPrefix($openApi) . $operation->getPath();
        $placeholders = [];
        $types = [];

        foreach ($operation->getParameters() as $parameter) {
            if ($parameter instanceof Reference) {
                $parameter = $guessClass->resolveParameter($parameter);
            }

            if ($parameter instanceof PathParameterSubSchema) {
                // $url = str_replace('{param}', $param, $url)
                $placeholders[] = $parameter->name;
                $types[] = $parameter->type ?? null;
            }
        }

        $propertyNames = $this->resolvePathPropertyNames($placeholders);
        // A path parameter with a `collectionFormat` goes through the runtime encoder (getPathStyles()).
        $styledParameterNames = $this->styledPathParameterNames($operation, $guessClass, $placeholders);

        if (\count($placeholders) === 0) {
            return new Stmt\ClassMethod('getUri', [
                'flags' => Modifiers::PUBLIC,
                'stmts' => [
                    new Stmt\Return_(new Scalar\String_($path)),
                ],
                'returnType' => new Name('string'),
            ]);
        }

        return new Stmt\ClassMethod('getUri', [
            'flags' => Modifiers::PUBLIC,
            'stmts' => [
                new Stmt\Return_(new Expr\FuncCall(new Name('str_replace'), [
                    new Arg(new Expr\Array_(array_map(function ($name) {
                        return new ArrayItem(new Scalar\String_('{' . $name . '}'));
                    }, $placeholders))),
                    new Arg(new Expr\Array_($this->buildPathPropertyFetchArrayItems($propertyNames, $types, [] === $styledParameterNames ? null : $styledParameterNames))),
                    new Arg(new Scalar\String_($path)),
                ])),
            ],
            'returnType' => new Name('string'),
        ]);
    }

    /**
     * Without a `host`, no server URL carries the `basePath`: the URI of each endpoint starts with it.
     */
    private function basePathPrefix(?OpenApi $openApi): string
    {
        if (null === $openApi || null !== ($openApi->host ?? null)) {
            return '';
        }

        return rtrim('/' . trim(($openApi->basePath ?? null) ?? '', '/'), '/');
    }
}
