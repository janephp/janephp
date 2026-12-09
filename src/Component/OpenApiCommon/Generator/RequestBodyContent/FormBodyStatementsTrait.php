<?php

namespace Jane\Component\OpenApiCommon\Generator\RequestBodyContent;

use Jane\Component\OpenApiCommon\Generator\ContentType;
use PhpParser\Node\Arg;
use PhpParser\Node\Expr;
use PhpParser\Node\Name;
use PhpParser\Node\Scalar;
use PhpParser\Node\Stmt;

/**
 * The `getBody()` statements of a multipart/form-data or application/x-www-form-urlencoded body,
 * shared by the OpenAPI 3.0 and 3.1 form generators: both delegate to the runtime
 * (BaseEndpoint::getMultipartEncodedBody() and BaseEndpoint::getFormEncodedBody()), with the
 * options computed from the `encoding` of the media type.
 */
trait FormBodyStatementsTrait
{
    /**
     * @param array<string, array{filename?: string, headers?: array<string, string>}>                         $partOptions
     * @param array<string, array{style?: string, explode?: bool, allowReserved?: bool, contentType?: string}> $encoding
     *
     * @return Stmt[]
     */
    private function formSerializeStatements(string $contentType, array $partOptions, array $encoding): array
    {
        if (ContentType::isMultipart($contentType)) {
            $arguments = [new Arg(new Expr\Variable('serializer'))];
            if ([] !== $partOptions) {
                $arguments[] = new Arg($this->valueToExpr($partOptions));
            }

            return [new Stmt\Return_(new Expr\MethodCall(new Expr\Variable('this'), 'getMultipartEncodedBody', $arguments))];
        }

        $arguments = [new Arg(new Expr\Variable('serializer')), new Arg(new Scalar\String_($contentType))];
        if ([] !== $encoding) {
            $arguments[] = new Arg($this->valueToExpr($encoding));
        }

        return [new Stmt\Return_(new Expr\MethodCall(new Expr\Variable('this'), 'getFormEncodedBody', $arguments))];
    }

    /**
     * The media type of a part: the first concrete one of an `encoding.contentType`, which may
     * list several (`image/png, image/jpeg`) or hold ranges (`image/*`), match constraints that are
     * not types a part can be sent with.
     */
    private function encodingContentType(?string $contentType): ?string
    {
        foreach (explode(',', $contentType ?? '') as $candidate) {
            $candidate = trim($candidate);

            if ('' !== $candidate && !ContentType::isWildcard($candidate)) {
                return $candidate;
            }
        }

        return null;
    }

    /**
     * The value of a part header declared in `encoding.headers`: its schema only describes it, so
     * only a `const` or a `default` can be sent.
     */
    private function encodingHeaderValue(mixed $value): ?string
    {
        return match (true) {
            \is_bool($value) => $value ? 'true' : 'false',
            \is_int($value), \is_float($value) => (string) $value,
            \is_string($value) => $value,
            default => null,
        };
    }

    private function valueToExpr(mixed $value): Expr
    {
        if (\is_array($value)) {
            $items = [];
            foreach ($value as $key => $item) {
                $items[] = new Expr\ArrayItem($this->valueToExpr($item), new Scalar\String_((string) $key));
            }

            return new Expr\Array_($items);
        }

        return match (true) {
            \is_bool($value) => new Expr\ConstFetch(new Name($value ? 'true' : 'false')),
            default => new Scalar\String_((string) $value),
        };
    }
}
