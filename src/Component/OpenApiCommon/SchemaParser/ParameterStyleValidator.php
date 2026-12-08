<?php

namespace Jane\Component\OpenApiCommon\SchemaParser;

/**
 * Detects OpenAPI 3.x parameters whose `style` is not allowed for their location (`in`).
 *
 * The specification lists the styles of each location: `matrix`, `label` and `simple` for a path
 * parameter; `form`, `spaceDelimited`, `pipeDelimited` and `deepObject` for a query parameter;
 * `simple` for a header and `form` for a cookie. Any other combination cannot be serialized.
 */
final class ParameterStyleValidator
{
    /** @var array<string, list<string>> */
    private const ALLOWED_STYLES = [
        'path' => ['matrix', 'label', 'simple'],
        'query' => ['form', 'spaceDelimited', 'pipeDelimited', 'deepObject'],
        'header' => ['simple'],
        'cookie' => ['form'],
    ];

    /** @var array<string> */
    private const HTTP_METHODS = [
        'get',
        'put',
        'post',
        'delete',
        'options',
        'head',
        'patch',
        'trace',
    ];

    /**
     * Returns one human readable error per parameter with a style its location does not allow,
     * each pointing at the offending location as a JSON pointer (RFC 6901).
     *
     * @param array<mixed> $document
     *
     * @return array<string>
     */
    public static function validate(array $document): array
    {
        $errors = [];

        foreach (['paths', 'webhooks'] as $section) {
            if (!isset($document[$section]) || !\is_array($document[$section])) {
                continue;
            }

            foreach ($document[$section] as $path => $pathItem) {
                if (!\is_array($pathItem)) {
                    continue;
                }

                $pathPointer = '/' . $section . '/' . self::escapePointerToken((string) $path);
                self::validateParameters($pathItem['parameters'] ?? null, $pathPointer . '/parameters', $errors);

                foreach (self::HTTP_METHODS as $method) {
                    if (\is_array($pathItem[$method] ?? null)) {
                        self::validateParameters($pathItem[$method]['parameters'] ?? null, $pathPointer . '/' . $method . '/parameters', $errors);
                    }
                }
            }
        }

        if (isset($document['components']['parameters']) && \is_array($document['components']['parameters'])) {
            self::validateParameters($document['components']['parameters'], '/components/parameters', $errors);
        }

        return $errors;
    }

    /**
     * @param array<string> $errors
     */
    private static function validateParameters(mixed $parameters, string $pointer, array &$errors): void
    {
        if (!\is_array($parameters)) {
            return;
        }

        foreach ($parameters as $key => $parameter) {
            if (!\is_array($parameter) || !\is_string($parameter['style'] ?? null) || !\is_string($parameter['in'] ?? null)) {
                continue;
            }

            $allowedStyles = self::ALLOWED_STYLES[$parameter['in']] ?? null;
            if (null === $allowedStyles || \in_array($parameter['style'], $allowedStyles, true)) {
                continue;
            }

            $errors[] = \sprintf(
                'Style "%s" of the %s parameter "%s" is not allowed in its location, expected %s at "%s".',
                $parameter['style'],
                $parameter['in'],
                \is_string($parameter['name'] ?? null) ? $parameter['name'] : (string) $key,
                implode(' or ', array_map(static fn (string $style): string => '"' . $style . '"', $allowedStyles)),
                $pointer . '/' . self::escapePointerToken((string) $key) . '/style'
            );
        }
    }

    private static function escapePointerToken(string $token): string
    {
        return str_replace(['~', '/'], ['~0', '~1'], $token);
    }
}
