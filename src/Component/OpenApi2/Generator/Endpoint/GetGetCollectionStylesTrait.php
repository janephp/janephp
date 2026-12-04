<?php

namespace Jane\Component\OpenApi2\Generator\Endpoint;

use Jane\Component\JsonSchemaRuntime\Reference;
use Jane\Component\OpenApi2\Guesser\GuessClass;
use Jane\Component\OpenApi2\JsonSchema\Model\FormDataParameterSubSchema;
use Jane\Component\OpenApi2\JsonSchema\Model\HeaderParameterSubSchema;
use Jane\Component\OpenApi2\JsonSchema\Model\PathParameterSubSchema;
use Jane\Component\OpenApi2\JsonSchema\Model\QueryParameterSubSchema;
use Jane\Component\OpenApiCommon\Guesser\Guess\OperationGuess;
use PhpParser\Modifiers;
use PhpParser\Node\Expr;
use PhpParser\Node\Name;
use PhpParser\Node\Scalar;
use PhpParser\Node\Stmt;

/**
 * The OpenAPI 2 `collectionFormat` of array parameters, declared as the runtime styles of OpenAPI 3:
 *
 * | collectionFormat | style                                       |
 * |------------------|---------------------------------------------|
 * | csv              | form, not exploded (simple in a path)       |
 * | ssv              | spaceDelimited                              |
 * | tsv              | tabDelimited                                |
 * | pipes            | pipeDelimited                               |
 * | multi            | form, exploded (query and formData only)    |
 *
 * Only an explicit `collectionFormat` declares a style: an array parameter without one keeps the
 * PHP bracket notation (`a[0]=x&a[1]=y`). A parameter named with `[]` (`tags[]`) repeats that name
 * (`tags[]=x&tags[]=y`) unless it declares another format.
 */
trait GetGetCollectionStylesTrait
{
    /**
     * @return Stmt\ClassMethod[] getQueryStyles(), getFormStyles(), getHeaderStyles() and getPathStyles(), for those that declare a style
     */
    public function getCollectionStylesMethods(OperationGuess $operation, GuessClass $guessClass): array
    {
        $styles = ['getQueryStyles' => [], 'getFormStyles' => [], 'getHeaderStyles' => [], 'getPathStyles' => []];

        foreach ($operation->getParameters() as $parameter) {
            if ($parameter instanceof Reference) {
                $parameter = $guessClass->resolveParameter($parameter);
            }

            $methodName = match (true) {
                $parameter instanceof QueryParameterSubSchema => 'getQueryStyles',
                $parameter instanceof FormDataParameterSubSchema => 'getFormStyles',
                $parameter instanceof HeaderParameterSubSchema => 'getHeaderStyles',
                $parameter instanceof PathParameterSubSchema => 'getPathStyles',
                default => null,
            };

            if (null === $methodName || 'array' !== ($parameter->type ?? null)) {
                continue;
            }

            $name = $parameter->name ?? '';
            $hasBrackets = str_ends_with($name, '[]') && \in_array($methodName, ['getQueryStyles', 'getFormStyles'], true);
            $style = $this->collectionStyle($parameter->collectionFormat ?? null, $methodName, $hasBrackets);

            if (null === $style) {
                continue;
            }

            $items = [
                new Expr\ArrayItem(new Scalar\String_($style[0]), new Scalar\String_('style')),
                new Expr\ArrayItem(new Expr\ConstFetch(new Name($style[1] ? 'true' : 'false')), new Scalar\String_('explode')),
            ];

            // The options resolver key drops the `[]` suffix: the name on the wire keeps it.
            $key = $name;
            if ($hasBrackets) {
                $key = substr($name, 0, -2);
                $items[] = new Expr\ArrayItem(new Scalar\String_($name), new Scalar\String_('name'));
            }

            $styles[$methodName][$key] = new Expr\ArrayItem(new Expr\Array_($items), new Scalar\String_($key));
        }

        $methods = [];
        foreach ($styles as $methodName => $items) {
            if ([] === $items) {
                continue;
            }

            $methods[] = new Stmt\ClassMethod($methodName, [
                'flags' => Modifiers::PROTECTED,
                'stmts' => [new Stmt\Return_(new Expr\Array_(array_values($items)))],
                'returnType' => new Name('array'),
            ]);
        }

        return $methods;
    }

    /**
     * The names of the path parameters that declare a style, indexed like the placeholders of getGetUri().
     *
     * @param string[] $placeholders
     *
     * @return array<int, string>
     */
    private function styledPathParameterNames(OperationGuess $operation, GuessClass $guessClass, array $placeholders): array
    {
        $styled = [];

        foreach ($operation->getParameters() as $parameter) {
            if ($parameter instanceof Reference) {
                $parameter = $guessClass->resolveParameter($parameter);
            }

            if ($parameter instanceof PathParameterSubSchema && 'array' === ($parameter->type ?? null) && null !== $this->collectionStyle($parameter->collectionFormat ?? null, 'getPathStyles', false)) {
                $index = array_search($parameter->name, $placeholders, true);

                if (false !== $index) {
                    $styled[$index] = $parameter->name;
                }
            }
        }

        return $styled;
    }

    /**
     * @return array{0: string, 1: bool}|null the style and whether it is exploded, null to keep the legacy encoding
     */
    private function collectionStyle(?string $collectionFormat, string $methodName, bool $hasBrackets): ?array
    {
        $repeatable = \in_array($methodName, ['getQueryStyles', 'getFormStyles'], true);

        return match ($collectionFormat) {
            'csv' => ['getPathStyles' === $methodName ? 'simple' : 'form', false],
            'ssv' => ['spaceDelimited', false],
            'tsv' => ['tabDelimited', false],
            'pipes' => ['pipeDelimited', false],
            // multi only exists for query and formData parameters: a path or a header joins with commas.
            'multi' => $repeatable ? ['form', true] : ['getPathStyles' === $methodName ? 'simple' : 'form', false],
            default => $hasBrackets ? ['form', true] : null,
        };
    }
}
