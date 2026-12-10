<?php

namespace Jane\Component\OpenApiCommon\Generator\Client;

/**
 * Resolves the URL of an OpenAPI 3.x Server Object.
 *
 * - each `{name}` placeholder is replaced by the `default` of its server variable;
 * - the port of the URL is kept;
 * - a relative URL is resolved against the location of the document when it is
 *   served over http(s) (RFC 3986), otherwise it stays a relative path.
 *
 * @internal
 */
final class ServerUrlResolver
{
    /**
     * @param object|array<string, mixed>|null $server   the Server Object
     * @param string|null                      $origin   where the document was loaded from (a file path or an URL)
     * @param string|null                      $fallback an absolute URL a relative server URL is resolved against when the origin is not an http(s) URL
     * @param (callable(string): void)|null    $warn     receives a message for each problem found in the server
     *
     * @return string|null an absolute URL (`scheme://host[:port][/path]`), a relative path (`/path`), or null when the server has no usable URL
     */
    public static function resolve(object|array|null $server, ?string $origin = null, ?string $fallback = null, ?callable $warn = null): ?string
    {
        $template = self::read($server, 'url');

        if (!\is_string($template) || '' === $template) {
            return null;
        }

        $variables = self::read($server, 'variables');
        $hasPortPlaceholder = str_contains($template, '{port}');
        $unresolved = [];

        $url = preg_replace_callback('/\{([^{}]+)\}/', static function (array $matches) use ($variables, &$unresolved): string {
            $default = self::variableDefault($variables, $matches[1]);

            if (null === $default) {
                $unresolved[] = $matches[1];

                return $matches[0];
            }

            return $default;
        }, $template);

        if ([] !== $unresolved) {
            if (null !== $warn) {
                $warn(\sprintf('The server URL "%s" uses the variable(s) "%s" without a default value: it is ignored, set the "base_uri" of the HTTP client yourself.', $template, implode('", "', array_unique($unresolved))));
            }

            return null;
        }

        $parts = parse_url($url);

        if (false === $parts) {
            if (null !== $warn) {
                $warn(\sprintf('The server URL "%s" is not a valid URL: it is ignored.', $template));
            }

            return null;
        }

        $httpOrigin = null !== $origin && preg_match('#^https?://#i', $origin) ? $origin : null;

        if (\array_key_exists('host', $parts) && !isset($parts['scheme']) && null !== $httpOrigin) {
            // A network-path reference (`//host/path`) takes the scheme of the document.
            $parts['scheme'] = strtolower((string) parse_url($httpOrigin, \PHP_URL_SCHEME));
        }

        if (!\array_key_exists('host', $parts)) {
            $base = $httpOrigin ?? $fallback;

            if (null === $base) {
                return '/' . trim($parts['path'] ?? '', '/');
            }

            $parts = parse_url(self::resolveReference($base, $url));

            if (false === $parts || !\array_key_exists('host', $parts)) {
                return null;
            }
        }

        $baseUri = ($parts['scheme'] ?? 'https') . '://' . trim($parts['host'], '/');

        if (isset($parts['port'])) {
            $baseUri .= ':' . $parts['port'];
        } elseif (!$hasPortPlaceholder && null !== ($port = self::variableDefault($variables, 'port'))) {
            // A `port` variable without a `{port}` placeholder used to be appended to the host: kept for compatibility.
            $baseUri .= ':' . $port;
        }

        if (isset($parts['path'])) {
            $baseUri .= '/' . trim($parts['path'], '/');
        }

        return $baseUri;
    }

    /**
     * The first server of a `servers` list, null when there is none.
     *
     * @return object|array<string, mixed>|null
     */
    public static function firstServer(mixed $servers): object|array|null
    {
        if (!is_iterable($servers)) {
            return null;
        }

        foreach ($servers as $server) {
            return \is_object($server) || \is_array($server) ? $server : null;
        }

        return null;
    }

    public static function isAbsolute(string $url): bool
    {
        return str_contains($url, '://');
    }

    /**
     * Resolves a relative reference against an absolute base URL (RFC 3986, section 5.2).
     */
    private static function resolveReference(string $base, string $reference): string
    {
        $baseParts = parse_url($base);
        $authority = ($baseParts['scheme'] ?? 'https') . '://' . ($baseParts['host'] ?? '') . (isset($baseParts['port']) ? ':' . $baseParts['port'] : '');

        $reference = explode('?', explode('#', $reference, 2)[0], 2)[0];

        if (str_starts_with($reference, '/')) {
            return $authority . self::removeDotSegments($reference);
        }

        $basePath = $baseParts['path'] ?? '/';
        $directory = substr($basePath, 0, (int) strrpos($basePath, '/') + 1);

        if ('' === $directory) {
            $directory = '/';
        }

        return $authority . self::removeDotSegments($directory . $reference);
    }

    private static function removeDotSegments(string $path): string
    {
        $output = [];

        foreach (explode('/', $path) as $segment) {
            if ('.' === $segment) {
                continue;
            }

            if ('..' === $segment) {
                if (\count($output) > 1) {
                    array_pop($output);
                }

                continue;
            }

            $output[] = $segment;
        }

        $resolved = implode('/', $output);

        return str_starts_with($resolved, '/') ? $resolved : '/' . $resolved;
    }

    private static function variableDefault(mixed $variables, string $name): ?string
    {
        if (\is_array($variables) || $variables instanceof \ArrayAccess) {
            $variable = isset($variables[$name]) ? $variables[$name] : null;
        } elseif (\is_object($variables)) {
            $variable = $variables->{$name} ?? null;
        } else {
            return null;
        }

        $default = self::read($variable, 'default');

        return \is_scalar($default) ? (string) $default : null;
    }

    private static function read(mixed $object, string $property): mixed
    {
        if (\is_array($object)) {
            return $object[$property] ?? null;
        }

        if (\is_object($object)) {
            return $object->{$property} ?? null;
        }

        return null;
    }
}
