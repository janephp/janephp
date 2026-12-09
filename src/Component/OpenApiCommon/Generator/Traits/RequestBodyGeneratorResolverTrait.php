<?php

namespace Jane\Component\OpenApiCommon\Generator\Traits;

use Jane\Component\JsonSchema\Generator\Context\Context;
use Jane\Component\OpenApiCommon\Generator\ContentType;
use Jane\Component\OpenApiCommon\Generator\RequestBodyContent\AbstractBodyContentGenerator;
use Jane\Component\OpenApiCommon\Generator\RequestBodyContent\RequestBodyContentGeneratorInterface;
use PhpParser\Node\Arg;
use PhpParser\Node\Expr;
use PhpParser\Node\Name;
use PhpParser\Node\Scalar;
use PhpParser\Node\Stmt;

/**
 * Shared by the OpenAPI 3.0 and 3.1 request body generators: finds the content generator of a
 * declared media type and builds the `getBody()` branches.
 *
 * Media types are matched without their parameters and case-insensitively (RFC 9110):
 * `application/json; charset=utf-8` and `Application/JSON` are JSON. Any `+json` type is JSON and
 * any `+xml` type XML. The declared media type, parameters included, is the `Content-Type` sent;
 * a `+json` or `+xml` range (`application/*+json`) is sent as `application/json` or `application/xml`.
 *
 * Expects the `$generators` (indexed by media type without parameters) and
 * `$defaultRequestBodyGenerator` properties, and the RequestBodyBranchesTrait.
 */
trait RequestBodyGeneratorResolverTrait
{
    public function addRequestBodyGenerator(array $contentTypes, RequestBodyContentGeneratorInterface $requestBodyGenerator): void
    {
        foreach ($contentTypes as $contentType) {
            $this->generators[ContentType::withoutParameters($contentType)] = $requestBodyGenerator;
        }
    }

    private function resolveBodyContentGenerator(string $contentType): RequestBodyContentGeneratorInterface
    {
        $mediaType = ContentType::withoutParameters($contentType);

        if (isset($this->generators[$mediaType])) {
            return $this->generators[$mediaType];
        }

        if (ContentType::isJson($mediaType) && isset($this->generators['application/json'])) {
            return $this->generators['application/json'];
        }

        if (ContentType::isXml($mediaType) && isset($this->generators['application/xml'])) {
            return $this->generators['application/xml'];
        }

        return $this->defaultRequestBodyGenerator;
    }

    /**
     * The `Content-Type` a body declared with this media type is sent with.
     */
    private function sentContentType(string $contentType): string
    {
        if (ContentType::isWildcard($contentType)) {
            if (ContentType::isJson($contentType)) {
                return 'application/json';
            }

            if (ContentType::isXml($contentType)) {
                return 'application/xml';
            }
        }

        return $contentType;
    }

    /**
     * The distinct media types of a request body, without parameters and lowercased: the caller
     * chooses among them when there are several.
     *
     * @return list<string>
     */
    public function getDeclaredContentTypes(?object $requestBody): array
    {
        $contentTypes = [];
        foreach (($requestBody->content ?? null) ?? [] as $contentType => $content) {
            $contentTypes[] = ContentType::withoutParameters((string) $contentType);
        }

        return array_values(array_unique($contentTypes));
    }

    /**
     * A required request body whose JSON schema allows null: null is a value to send, not an absent body.
     */
    private function isNullableRequiredBody(?object $requestBody): bool
    {
        return null !== $this->nullBodyContentType($requestBody);
    }

    /**
     * The `Content-Type` a null body is sent with: the first JSON media type whose schema allows null,
     * for a required body only.
     */
    private function nullBodyContentType(?object $requestBody): ?string
    {
        if (!($requestBody->required ?? false)) {
            return null;
        }

        foreach (($requestBody->content ?? null) ?? [] as $contentType => $content) {
            $contentType = (string) $contentType;
            $generator = $this->resolveBodyContentGenerator($contentType);

            if (ContentType::isJson($contentType) && $generator instanceof AbstractBodyContentGenerator && $generator->isNullable($content)) {
                return $this->sentContentType($contentType);
            }
        }

        return null;
    }

    /**
     * @return Stmt[] the `getBody()` statements of a request body declaring a content
     */
    private function getRequestBodySerializeStatements(object $requestBody, string $reference, Context $context): array
    {
        $declaredContentTypes = $this->getDeclaredContentTypes($requestBody);
        $hasChoice = \count($declaredContentTypes) > 1;
        $body = new Expr\PropertyFetch(new Expr\Variable('this'), 'body');
        $chosen = new Expr\PropertyFetch(new Expr\Variable('this'), 'requestContentType');
        $branches = [];

        foreach (($requestBody->content ?? null) ?? [] as $contentType => $content) {
            $contentType = (string) $contentType;
            $generator = $this->resolveBodyContentGenerator($contentType);
            $branch = new Stmt\If_(
                $generator->getTypeCondition($content, $reference . '/content/' . $contentType, $context),
                [
                    'stmts' => $generator->getSerializeStatements($content, $this->sentContentType($contentType), $reference . '/content/' . $contentType, $context),
                ]
            );
            $branch->setAttribute('mediaType', ContentType::withoutParameters($contentType));
            $branches[] = $branch;
        }

        // With a choice, every branch is reachable: the media type the caller chose decides.
        $statements = $this->orderRequestBodyBranches($branches, $hasChoice);

        if ($hasChoice) {
            foreach ($statements as $statement) {
                $statement->cond = new Expr\BinaryOp\BooleanAnd(
                    new Expr\BinaryOp\BooleanOr(
                        new Expr\BinaryOp\Identical(new Expr\ConstFetch(new Name('null')), $chosen),
                        new Expr\BinaryOp\Identical(new Scalar\String_($statement->getAttribute('mediaType')), $chosen)
                    ),
                    $statement->cond
                );
            }
        }

        // A required body whose schema allows null sends a JSON null.
        if (null !== $nullContentType = $this->nullBodyContentType($requestBody)) {
            array_unshift($statements, new Stmt\If_(
                new Expr\BinaryOp\Identical(new Expr\ConstFetch(new Name('null')), $body),
                [
                    'stmts' => [new Stmt\Return_(new Expr\Array_([
                        new Expr\Array_([
                            new Expr\ArrayItem(
                                new Expr\Array_([new Expr\ArrayItem(new Scalar\String_($nullContentType))]),
                                new Scalar\String_('Content-Type')
                            ),
                        ]),
                        new Scalar\String_('null'),
                    ]))],
                ]
            ));
        }

        if ($hasChoice) {
            $statements[] = new Stmt\If_(
                new Expr\BinaryOp\BooleanAnd(
                    new Expr\BinaryOp\NotIdentical(new Expr\ConstFetch(new Name('null')), $chosen),
                    new Expr\BinaryOp\NotIdentical(new Expr\ConstFetch(new Name('null')), $body)
                ),
                [
                    'stmts' => [new Stmt\Expression(new Expr\Throw_(new Expr\New_(new Name\FullyQualified('InvalidArgumentException'), [
                        new Arg(new Expr\FuncCall(new Name\FullyQualified('sprintf'), [
                            new Arg(new Scalar\String_('The request body does not match the schema of its "%s" content type.')),
                            new Arg($chosen),
                        ])),
                    ])))],
                ]
            );
        }

        $statements[] = new Stmt\Return_(new Expr\Array_([
            new Expr\Array_(),
            new Expr\ConstFetch(new Name('null')),
        ]));

        return $statements;
    }
}
