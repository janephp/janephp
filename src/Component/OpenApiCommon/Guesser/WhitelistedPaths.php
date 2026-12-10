<?php

namespace Jane\Component\OpenApiCommon\Guesser;

use Jane\Component\JsonSchema\Exception\InvalidOptionException;

/**
 * The `whitelisted-paths` option: a list of entries, each a path regex
 * (`'^/pets'`), or a `[path regex]` or `[path regex, method(s)]` pair
 * (`['^/pets', 'GET']`, `['^/pets', ['get', 'post']]`).
 *
 * A path regex is matched against the specification path of each operation,
 * without delimiters: a `#` in it needs no escaping.
 *
 * @internal
 */
final class WhitelistedPaths
{
    /**
     * Checks the structure of the option and that each path regex compiles.
     *
     * @throws InvalidOptionException
     */
    public static function validate(array $whitelistedPaths): void
    {
        foreach ($whitelistedPaths as $index => $entry) {
            $prefix = \sprintf('whitelisted-paths[%s]', $index);

            if (\is_array($entry) && array_is_list($entry) && \in_array(\count($entry), [1, 2], true)) {
                $methods = $entry[1] ?? [];

                if (!\is_string($methods) && !(\is_array($methods) && array_is_list($methods) && array_filter($methods, \is_string(...)) === $methods)) {
                    throw new InvalidOptionException(\sprintf('%s: the methods must be a string or a list of strings; %s given.', $prefix, get_debug_type($methods)));
                }

                $entry = $entry[0];
            }

            if (!\is_string($entry)) {
                throw new InvalidOptionException(\sprintf('%s: expected a path regex or a [path regex, method(s)] entry; %s given.', $prefix, get_debug_type($entry)));
            }

            if (null !== $error = self::compileError($entry)) {
                throw new InvalidOptionException(\sprintf('%s: "%s" is not a valid path regex: %s.', $prefix, $entry, $error));
            }
        }
    }

    /**
     * The methods to generate for the path: those of every entry that matches
     * it, upper-cased, or null when no entry matches. An entry without methods
     * allows every method of $allMethods. The entries are checked by
     * {@see self::validate()} when the registry gets them.
     *
     * @param list<string> $allMethods
     *
     * @return list<string>|null
     */
    public static function allowedMethods(string $path, array $whitelistedPaths, array $allMethods): ?array
    {
        $allowedMethods = null;

        foreach ($whitelistedPaths as $entry) {
            $regex = \is_array($entry) ? $entry[0] : $entry;
            $methods = \is_array($entry) && \array_key_exists(1, $entry) ? (array) $entry[1] : $allMethods;

            if (1 === preg_match(self::regex($regex), $path)) {
                $allowedMethods = array_merge($allowedMethods ?? [], array_map(strtoupper(...), $methods));
            }
        }

        return null === $allowedMethods ? null : array_values(array_unique($allowedMethods));
    }

    /**
     * Why the path regex does not compile, or null when it does.
     */
    public static function compileError(string $pattern): ?string
    {
        $error = null;
        set_error_handler(static function (int $type, string $message) use (&$error): bool {
            $error = preg_replace('/^preg_match\(\): /', '', $message);

            return true;
        });

        try {
            $result = preg_match(self::regex($pattern), '');
        } finally {
            restore_error_handler();
        }

        return false === $result ? ($error ?? preg_last_error_msg()) : null;
    }

    /**
     * Delimits a path regex with `#`, escaping each `#` it holds that is not
     * escaped yet.
     */
    public static function regex(string $pattern): string
    {
        $escaped = '';
        $length = \strlen($pattern);

        for ($i = 0; $i < $length; ++$i) {
            $char = $pattern[$i];

            if ('\\' === $char && $i + 1 < $length) {
                $escaped .= $char . $pattern[++$i];
            } elseif ('#' === $char) {
                $escaped .= '\#';
            } else {
                $escaped .= $char;
            }
        }

        return '#' . $escaped . '#';
    }
}
