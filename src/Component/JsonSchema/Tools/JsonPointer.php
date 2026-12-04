<?php

namespace Jane\Component\JsonSchema\Tools;

/**
 * JSON Pointer (RFC 6901) helpers.
 */
final class JsonPointer
{
    /**
     * Escape a map key to use it as a reference token of a JSON Pointer: "~" becomes "~0" and "/" becomes "~1".
     */
    public static function escapeToken(string|int $token): string
    {
        return str_replace(['~', '/'], ['~0', '~1'], (string) $token);
    }
}
