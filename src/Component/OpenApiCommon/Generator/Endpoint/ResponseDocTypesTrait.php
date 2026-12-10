<?php

namespace Jane\Component\OpenApiCommon\Generator\Endpoint;

/**
 * The docblock return types of transformResponseBody(), shared by every OpenAPI version.
 */
trait ResponseDocTypesTrait
{
    /**
     * Remove the duplicates of a list of docblock types, some of which may be unions
     * (`string|null`). `mixed` absorbs every other type.
     *
     * @param string[] $types
     *
     * @return string[]
     */
    private static function uniqueDocTypes(array $types): array
    {
        $unique = [];

        foreach ($types as $type) {
            // Split on the `|` outside of parentheses and generics: `(A|B)[]` stays one type.
            $depth = 0;
            $current = '';

            foreach (str_split($type) as $character) {
                if ('(' === $character || '<' === $character) {
                    ++$depth;
                } elseif (')' === $character || '>' === $character) {
                    --$depth;
                }

                if ('|' === $character && 0 === $depth) {
                    $unique[$current] = $current;
                    $current = '';

                    continue;
                }

                $current .= $character;
            }

            $unique[$current] = $current;
        }

        unset($unique['']);

        return isset($unique['mixed']) ? ['mixed'] : array_values($unique);
    }

    /**
     * The docblock type of the decoded JSON of a schema `type` other than `object`, or null for
     * an unknown one. `json_decode()` gives an int for `2`, so a `number` is both.
     */
    private static function scalarDocType(mixed $type): ?string
    {
        return match ($type) {
            'string' => 'string',
            'number' => 'float|int',
            'boolean' => 'bool',
            'integer' => 'int',
            'array' => 'array',
            default => null,
        };
    }
}
