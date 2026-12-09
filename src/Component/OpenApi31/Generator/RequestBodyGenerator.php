<?php

namespace Jane\Component\OpenApi31\Generator;

use Jane\Component\JsonSchema\Generator\Context\Context;
use Jane\Component\OpenApi31\JsonSchema\Model\RequestBody;
use Jane\Component\OpenApiCommon\Generator\RequestBodyContent\AbstractBodyContentGenerator;
use Jane\Component\OpenApiCommon\Generator\RequestBodyContent\RequestBodyContentGeneratorInterface;
use Jane\Component\OpenApiCommon\Generator\Traits\RequestBodyBranchesTrait;
use Jane\Component\OpenApiCommon\Generator\Traits\RequestBodyGeneratorResolverTrait;
use PhpParser\Node\Expr;
use PhpParser\Node\Name;
use PhpParser\Node\Param;
use PhpParser\Node\Stmt;

class RequestBodyGenerator
{
    use RequestBodyBranchesTrait;
    use RequestBodyGeneratorResolverTrait;

    /** @var RequestBodyContentGeneratorInterface[] indexed by media type, without parameters and lowercased */
    private array $generators = [];

    public function __construct(
        private readonly RequestBodyContentGeneratorInterface $defaultRequestBodyGenerator,
    ) {
    }

    public function generateMethodParameter($requestBody, string $reference, Context $context): ?Param
    {
        if (!$requestBody instanceof RequestBody || !($requestBody->content ?? null)) {
            return null;
        }

        $name = 'requestBody';
        [$types, $onlyArray] = $this->getTypes($requestBody, $reference, $context);
        $paramType = null;
        if (\count($types) === 1 && $types[0] !== AbstractBodyContentGenerator::PHP_TYPE_MIXED) {
            $paramType = $types[0];
        }

        if ($onlyArray) {
            $paramType = 'array';
        }

        $default = null;
        if (!($requestBody->required ?? null) || !$context->isStrict()) {
            $default = new Expr\ConstFetch(new Name('null'));
            $paramType = null === $paramType ? $paramType : "?$paramType";
        } elseif (null !== $paramType && $this->isNullableRequiredBody($requestBody)) {
            // a required body whose schema allows null: null is sent as a JSON null
            $paramType = "?$paramType";
        }

        return new Param(new Expr\Variable($name), $default, $paramType === null ? $paramType : new Name($paramType));
    }

    public function generateMethodDocParameter($requestBody, string $reference, Context $context): string
    {
        if (!$requestBody instanceof RequestBody) {
            return '';
        }

        [$types] = $this->getTypes($requestBody, $reference, $context);

        if (!($requestBody->required ?? null) || !$context->isStrict() || $this->isNullableRequiredBody($requestBody)) {
            array_unshift($types, 'null');
        }

        return \sprintf(' * @param %s $%s', implode('|', $types), 'requestBody');
    }

    private function getTypes(?RequestBody $requestBody, string $reference, Context $context): array
    {
        $types = [];

        if (!$requestBody || !($requestBody->content ?? null)) {
            return $types;
        }

        $onlyArray = null;

        foreach (($requestBody->content ?? null ?? []) as $contentType => $content) {
            $generator = $this->resolveBodyContentGenerator((string) $contentType);

            [$newTypes, $isArray] = $generator->getTypes($content, $reference . '/content/' . $contentType, $context);

            if ($onlyArray === null) {
                $onlyArray = $isArray;
            } else {
                $onlyArray = $onlyArray && $isArray;
            }

            $types = array_merge($types, $newTypes);
        }

        return [array_unique($types), $onlyArray];
    }

    public function getSerializeStatements(?RequestBody $requestBody, string $reference, Context $context): array
    {
        if (!$requestBody || !($requestBody->content ?? null)) {
            return [
                new Stmt\Return_(new Expr\Array_([
                    new Expr\Array_(),
                    new Expr\ConstFetch(new Name('null')),
                ])),
            ];
        }

        return $this->getRequestBodySerializeStatements($requestBody, $reference, $context);
    }
}
