<?php

declare(strict_types=1);

namespace Jane\Component\JsonSchemaRuntime;

use League\Uri\UriString;

/**
 * Resolves the JSON Schema identifier keywords that a JSON Pointer cannot reach: `$id` (the base URI of the `$ref`s
 * it encloses, and a target in itself), `$anchor`, `$dynamicAnchor` and the draft-07 plain-name `$id: "#name"`.
 *
 * A decoded document is first indexed, each identifier recorded in the {@see ReferenceResolver} with the
 * `file#/json/pointer` location it designates; its references are then rewritten to that location, so the rest of
 * the pipeline (and its class keys) only ever sees physical file references:
 *
 * - a `$ref` whose URI, resolved against the enclosing `$id`, is a known `$id` points into the schema carrying it;
 * - a plain-name fragment (`#pet`, `other.json#pet`) points to the schema carrying the anchor;
 * - a `$dynamicRef` is resolved statically to its `$dynamicAnchor`, like a `$recursiveRef` (the dynamic scope is
 *   not followed) and, without a sibling `$ref`, becomes one.
 *
 * Every other reference is left untouched: it keeps resolving against the physical file, as it always did.
 * The draft-04 `id` keyword is not supported.
 */
final class SchemaIdentifiers
{
    /** Keywords holding instance data, never schemas: identifier-looking keys in them are data too. */
    private const DATA_KEYWORDS = ['enum', 'const', 'default', 'examples', 'example'];

    /** Keywords whose keys are names (of properties, definitions, components…), never keywords. */
    private const NAME_MAPS = ['properties', 'patternProperties', '$defs', 'definitions', 'dependentSchemas', 'dependencies', 'schemas', 'responses', 'parameters', 'requestBodies', 'headers', 'pathItems', 'callbacks', 'links', 'securitySchemes', 'paths', 'webhooks', 'content', 'encoding'];

    public function __construct(
        private readonly ReferenceResolver $resolver = new ReferenceResolver(),
    ) {
    }

    /**
     * The key a document is cached and referenced under: what a reference resolved against its origin gives.
     */
    public function documentKey(string $origin): string
    {
        return (string) (new Reference('#', $origin, $this->resolver))->getMergedUri()->withFragment('');
    }

    /**
     * Index then rewrite a JSON document.
     *
     * @return string the document, unchanged when it has no reference to rewrite
     */
    public function processJson(string $contents, string $document): string
    {
        if (!$this->mayNeedProcessing($contents)) {
            return $contents;
        }

        try {
            $decoded = json_decode($contents, false, 512, \JSON_THROW_ON_ERROR);
        } catch (\JsonException) {
            return $contents;
        }

        $this->index($decoded, $document);
        $changed = false;
        $rewritten = $this->rewriteNode($decoded, $document, $document, false, $changed);

        if (!$changed) {
            return $contents;
        }

        return json_encode($rewritten, \JSON_UNESCAPED_SLASHES | \JSON_UNESCAPED_UNICODE | \JSON_PRESERVE_ZERO_FRACTION | \JSON_THROW_ON_ERROR);
    }

    /**
     * Index then rewrite a decoded document (arrays or objects).
     */
    public function process(mixed $data, string $document): mixed
    {
        $this->index($data, $document);
        $changed = false;
        $rewritten = $this->rewriteNode($data, $document, $document, false, $changed);

        return $changed ? $rewritten : $data;
    }

    /**
     * Record the identifiers declared in a decoded document, once per document.
     */
    public function index(mixed $data, string $document): void
    {
        if (!$this->resolver->markIdentifiersIndexed($document)) {
            return;
        }

        $this->indexNode($data, $document, $document, '', true, false);
    }

    /**
     * Whether a JSON text may hold an identifier or a reference to one; cheap enough to skip most documents.
     */
    private function mayNeedProcessing(string $contents): bool
    {
        // An identifier, a reference to a plain-name fragment, or to an identifier of another document
        return 1 === preg_match('/"\$(id|anchor|dynamicAnchor|dynamicRef)"/', $contents)
            || $this->resolver->hasIdentifiers()
            || 1 === preg_match('/"\$ref"\s*:\s*"[^"#]*#[^\/"]/', $contents);
    }

    private function indexNode(mixed $node, string $document, string $base, string $pointer, bool $documentScope, bool $nameMap): void
    {
        if (!\is_array($node) && !$node instanceof \stdClass) {
            return;
        }

        $isMap = $node instanceof \stdClass || !array_is_list($node);
        $members = $node instanceof \stdClass ? get_object_vars($node) : $node;

        if ($isMap && !$nameMap) {
            $id = $members['$id'] ?? null;

            if (\is_string($id)) {
                if (str_starts_with($id, '#')) {
                    // draft-07 plain-name fragment identifier
                    $this->registerAnchor(substr($id, 1), $document, $base, $pointer, $documentScope);
                } elseif ('' !== $id) {
                    $base = self::withoutFragment(self::resolveUri($base, $id));
                    $this->resolver->registerIdentifier($base, $document . '#' . $pointer);
                    $documentScope = $documentScope && '' === $pointer;
                }
            }

            foreach (['$anchor', '$dynamicAnchor'] as $keyword) {
                if (\is_string($members[$keyword] ?? null)) {
                    $this->registerAnchor($members[$keyword], $document, $base, $pointer, $documentScope);
                }
            }
        }

        foreach ($members as $key => $child) {
            if ($isMap && !$nameMap && \in_array($key, self::DATA_KEYWORDS, true)) {
                continue;
            }

            $this->indexNode($child, $document, $base, $pointer . '/' . self::escapeToken((string) $key), $documentScope, $isMap && !$nameMap && \in_array($key, self::NAME_MAPS, true));
        }
    }

    private function registerAnchor(string $name, string $document, string $base, string $pointer, bool $documentScope): void
    {
        if ('' === $name) {
            return;
        }

        $this->resolver->registerIdentifier($base . '#' . $name, $document . '#' . $pointer);

        // An anchor of the document resource is reachable through the document location as well
        if ($documentScope && $base !== $document) {
            $this->resolver->registerIdentifier($document . '#' . $name, $document . '#' . $pointer);
        }
    }

    private function rewriteNode(mixed $node, string $document, string $base, bool $nameMap, bool &$changed): mixed
    {
        if (!\is_array($node) && !$node instanceof \stdClass) {
            return $node;
        }

        $isObject = $node instanceof \stdClass;
        $members = $isObject ? get_object_vars($node) : $node;
        $isMap = $isObject || !array_is_list($node);
        $isSchemaLike = $isMap && !$nameMap;

        if ($isSchemaLike && \is_string($members['$id'] ?? null) && '' !== $members['$id'] && !str_starts_with($members['$id'], '#')) {
            $base = self::withoutFragment(self::resolveUri($base, $members['$id']));
        }

        $result = [];

        foreach ($members as $key => $child) {
            if ($isSchemaLike && \in_array($key, ['$ref', '$recursiveRef', '$dynamicRef'], true) && \is_string($child)) {
                $rewritten = $this->rewriteReference($child, $document, $base);

                if (null !== $rewritten) {
                    $changed = true;
                    $child = $rewritten;
                }

                // Resolved statically, a $dynamicRef is a $ref to its $dynamicAnchor
                if ('$dynamicRef' === $key && !\array_key_exists('$ref', $members)) {
                    $changed = true;
                    $key = '$ref';
                }

                $result[$key] = $child;

                continue;
            }

            if ($isSchemaLike && \in_array($key, self::DATA_KEYWORDS, true)) {
                $result[$key] = $child;

                continue;
            }

            $result[$key] = $this->rewriteNode($child, $document, $base, $isSchemaLike && \in_array($key, self::NAME_MAPS, true), $changed);
        }

        return $isObject ? (object) $result : $result;
    }

    /**
     * @return string|null the reference to write instead, or null to keep it
     */
    private function rewriteReference(string $reference, string $document, string $base): ?string
    {
        [$uri, $fragment] = explode('#', self::resolveUri($base, $reference), 2) + [1 => ''];

        if ('' !== $fragment && !str_starts_with($fragment, '/')) {
            $target = $this->resolver->resolveIdentifier($uri . '#' . $fragment);

            if (null === $target) {
                // As any reference matching no "$id", against the physical document
                $referencedDocument = self::withoutFragment($reference);
                $physicalUri = self::withoutFragment(self::resolveUri($document, $reference));

                if ('' !== $referencedDocument && $physicalUri !== $document) {
                    // The anchor may be declared in a document not loaded yet
                    $this->load($referencedDocument, $document);
                }

                $target = $this->resolver->resolveIdentifier($physicalUri . '#' . $fragment);
            }

            return null === $target ? null : $this->relativeTo($target, $document);
        }

        $target = $this->resolver->resolveIdentifier($uri);

        if (null === $target) {
            return null;
        }

        $rewritten = $this->relativeTo($target . $fragment, $document);

        return $rewritten === $reference ? null : $rewritten;
    }

    private function load(string $reference, string $document): void
    {
        try {
            $target = new Reference($reference . '#', $document, $this->resolver);

            // An indexed document is loaded already, or being loaded (a document referencing itself)
            if ($this->resolver->hasIndexedIdentifiers((string) $target->getMergedUri()->withFragment(''))) {
                return;
            }

            $target->resolve();
        } catch (\Throwable) {
            // resolving the reference itself reports the failure
        }
    }

    /**
     * Write the location "file#pointer" as a reference from the given document.
     */
    private function relativeTo(string $target, string $document): ?string
    {
        [$file, $pointer] = explode('#', $target, 2);

        if ($file === $document) {
            return '#' . $pointer;
        }

        if (str_starts_with($file, '/') || str_contains($file, ':')) {
            return $target;
        }

        // Both relative to the working directory: walk up from the referencing document
        $from = explode('/', \dirname($document));
        $to = explode('/', $file);
        $toName = array_pop($to);

        if (['.'] === $from) {
            $from = [];
        }

        $common = 0;
        while ($common < \count($from) && $common < \count($to) && $from[$common] === $to[$common]) {
            ++$common;
        }

        $up = \array_slice($from, $common);

        if (\in_array('..', $up, true)) {
            return null;
        }

        return str_repeat('../', \count($up)) . implode('/', [...\array_slice($to, $common), $toName]) . '#' . $pointer;
    }

    private static function escapeToken(string $token): string
    {
        return str_replace(['~', '/'], ['~0', '~1'], $token);
    }

    private static function withoutFragment(string $uri): string
    {
        $hashPosition = strpos($uri, '#');

        return false === $hashPosition ? $uri : substr($uri, 0, $hashPosition);
    }

    /**
     * RFC 3986 reference resolution (section 5.2), keeping the leading ".." of a relative base path as file paths do.
     */
    public static function resolveUri(string $base, string $reference): string
    {
        try {
            $ref = UriString::parse($reference);
            $baseParts = UriString::parse($base);
        } catch (\Throwable) {
            return $reference;
        }

        // An absolute reference, or a network-path one ("//host/path") that only takes the scheme of its base
        if (null !== $ref['scheme'] || null !== $ref['host']) {
            return self::build(['scheme' => $ref['scheme'] ?? $baseParts['scheme'], 'path' => self::removeDotSegments($ref['path'])] + $ref);
        }

        $target = ['path' => $baseParts['path'], 'query' => $ref['query'], 'fragment' => $ref['fragment']] + $baseParts;

        if ('' === $ref['path']) {
            $target['query'] = $ref['query'] ?? $baseParts['query'];
        } elseif (str_starts_with($ref['path'], '/')) {
            $target['path'] = self::removeDotSegments($ref['path']);
        } elseif (null !== $baseParts['host'] && '' === $baseParts['path']) {
            $target['path'] = self::removeDotSegments('/' . $ref['path']);
        } else {
            $slash = strrpos($baseParts['path'], '/');
            $target['path'] = self::removeDotSegments((false === $slash ? '' : substr($baseParts['path'], 0, $slash + 1)) . $ref['path']);
        }

        return self::build($target);
    }

    private static function removeDotSegments(string $path): string
    {
        if ('' === $path) {
            return '';
        }

        $absolute = str_starts_with($path, '/');
        $trailingSlash = str_ends_with($path, '/') || str_ends_with($path, '/.') || str_ends_with($path, '/..');
        $segments = [];

        foreach (explode('/', $absolute ? substr($path, 1) : $path) as $segment) {
            if ('.' === $segment || '' === $segment) {
                continue;
            }

            if ('..' === $segment) {
                if ([] !== $segments && '..' !== end($segments)) {
                    array_pop($segments);
                } elseif (!$absolute) {
                    $segments[] = '..';
                }

                continue;
            }

            $segments[] = $segment;
        }

        $result = ($absolute ? '/' : '') . implode('/', $segments);

        if ($trailingSlash && [] !== $segments) {
            $result .= '/';
        }

        return $result;
    }

    /**
     * @param array<string, string|int|null> $components
     */
    private static function build(array $components): string
    {
        $uri = '';

        if (null !== $components['scheme']) {
            $uri .= $components['scheme'] . ':';
        }

        if (null !== $components['host']) {
            $uri .= '//';

            if (null !== $components['user']) {
                $uri .= $components['user'] . (null !== $components['pass'] ? ':' . $components['pass'] : '') . '@';
            }

            $uri .= $components['host'] . (null !== $components['port'] ? ':' . $components['port'] : '');
        }

        $uri .= $components['path'];

        if (null !== $components['query']) {
            $uri .= '?' . $components['query'];
        }

        if (null !== $components['fragment']) {
            $uri .= '#' . $components['fragment'];
        }

        return $uri;
    }
}
