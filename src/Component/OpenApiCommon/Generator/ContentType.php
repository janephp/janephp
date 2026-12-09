<?php

namespace Jane\Component\OpenApiCommon\Generator;

final class ContentType
{
    /**
     * The media type without its parameters (`; charset=utf-8`), lowercased: media types are case-insensitive (RFC 9110).
     */
    public static function withoutParameters(string $contentType): string
    {
        $baseType = strstr($contentType, ';', true);

        return strtolower(trim(false === $baseType ? $contentType : $baseType));
    }

    /**
     * `application/json` and the structured syntax suffix `+json` (`application/merge-patch+json`, `application/*+json`).
     */
    public static function isJson(string $contentType): bool
    {
        $mediaType = self::withoutParameters($contentType);

        return 'application/json' === $mediaType || str_ends_with($mediaType, '+json');
    }

    /**
     * `application/xml`, `text/xml` and the structured syntax suffix `+xml`.
     */
    public static function isXml(string $contentType): bool
    {
        $mediaType = self::withoutParameters($contentType);

        return 'application/xml' === $mediaType || 'text/xml' === $mediaType || str_ends_with($mediaType, '+xml');
    }

    public static function isFormUrlEncoded(string $contentType): bool
    {
        return 'application/x-www-form-urlencoded' === self::withoutParameters($contentType);
    }

    public static function isMultipart(string $contentType): bool
    {
        return str_starts_with(self::withoutParameters($contentType), 'multipart/');
    }

    /**
     * A media type range (`*\/*`, `application/*`, `application/*+json`): a match constraint, not a type a request can be sent with.
     */
    public static function isWildcard(string $contentType): bool
    {
        return str_contains(self::withoutParameters($contentType), '*');
    }

    /**
     * A `text/*` type, the range included.
     */
    public static function isText(string $contentType): bool
    {
        return str_starts_with(self::withoutParameters($contentType), 'text/');
    }
}
