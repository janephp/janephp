<?php

namespace Jane\Component\OpenApiCommon\Guesser\Guess;

use Jane\Component\OpenApiRuntime\Client\FetchMode;

class OperationGuess
{
    public const DELETE = 'DELETE';
    public const GET = 'GET';
    public const POST = 'POST';
    public const PUT = 'PUT';
    public const PATCH = 'PATCH';
    public const OPTIONS = 'OPTIONS';
    public const HEAD = 'HEAD';
    public const TRACE = 'TRACE';

    private string $path;
    private array $parameters;
    /** @var list<list<string>> */
    private array $securityRequirements;
    /** @var string[] Sub-namespace segments from the "x-namespace" extension; empty when the endpoint uses the flat layout */
    private array $subNamespace = [];
    /** Fetch mode of the operation (a FetchMode value); only meaningful on GET/HEAD, other verbs are always eager */
    private string $fetchMode;
    /** URL of the operation-level or path-level server: an absolute URL, or a path when it could not be made absolute */
    private ?string $serverUrl = null;

    public function __construct(
        object $pathItem,
        private readonly object $operation,
        string $path,
        private readonly string $method,
        private readonly string $reference,
        /*
         * Alternatives (logical OR) of the operation's security, each one listing the
         * scheme names to apply together (logical AND): `[['a'], ['b']]` is "a or b",
         * `[['a', 'b']]` is "a and b", `[[]]` allows anonymous access and `[]` means no security.
         * A flat list of scheme names (the format before alternatives were kept) is read as one requirement.
         */
        array $securityRequirements = [],
    ) {
        $this->path = preg_replace('#^/+#', '/', $path);
        $this->parameters = array_merge(
            ($pathItem->parameters ?? null) ?? [],
            ($operation->parameters ?? null) ?? []
        );
        $this->securityRequirements = self::normalizeSecurityRequirements($securityRequirements);
        // Assigned in the constructor rather than as a property default:
        // `FetchMode::Lazy->value` is not a valid constant expression on PHP 8.1.
        $this->fetchMode = FetchMode::Lazy->value;
    }

    public function getParameters(): array
    {
        return $this->parameters;
    }

    /**
     * An operation parameter overrides the path item parameter with the same `name` and `in`
     * (the specification forbids duplicates): it takes the place of the path item one.
     *
     * @param callable(mixed): mixed $resolve resolves a parameter, or a reference to one, to the parameter object
     */
    public function deduplicateParameters(callable $resolve): void
    {
        $parameters = $positions = [];
        foreach ($this->parameters as $parameter) {
            $identity = self::parameterIdentity($resolve($parameter));

            if (null !== $identity && isset($positions[$identity])) {
                $parameters[$positions[$identity]] = $parameter;

                continue;
            }

            $parameters[] = $parameter;
            if (null !== $identity) {
                $positions[$identity] = array_key_last($parameters);
            }
        }

        $this->parameters = $parameters;
    }

    /**
     * Drops the parameters the predicate matches.
     *
     * @param callable(mixed): mixed $resolve   resolves a parameter, or a reference to one, to the parameter object
     * @param callable(object): bool $predicate tells whether a resolved parameter is dropped
     */
    public function removeParameters(callable $resolve, callable $predicate): void
    {
        $this->parameters = array_values(array_filter($this->parameters, static function ($parameter) use ($resolve, $predicate): bool {
            $resolved = $resolve($parameter);

            return !\is_object($resolved) || !$predicate($resolved);
        }));
    }

    private static function parameterIdentity(mixed $parameter): ?string
    {
        if (!\is_object($parameter)) {
            return null;
        }

        $name = $parameter->name ?? null;
        $in = $parameter->in ?? null;

        if (!\is_string($name) || !\is_string($in)) {
            return null;
        }

        return $in . "\0" . $name;
    }

    public function getMethod(): string
    {
        return $this->method;
    }

    public function getOperation(): object
    {
        return $this->operation;
    }

    public function getPath(): string
    {
        return $this->path;
    }

    public function getReference(): string
    {
        return $this->reference;
    }

    /**
     * @return list<list<string>> One list of scheme names per alternative security requirement
     */
    public function getSecurityRequirements(): array
    {
        return $this->securityRequirements;
    }

    /**
     * @deprecated Flattening merges alternatives into one requirement; use getSecurityRequirements() instead
     *
     * @return list<string> Every scheme name used by any security requirement, without duplicates
     */
    public function getSecurityScopes(): array
    {
        return array_values(array_unique(array_merge([], ...$this->securityRequirements)));
    }

    /**
     * @return list<list<string>>
     */
    private static function normalizeSecurityRequirements(array $securityRequirements): array
    {
        if ([] !== $securityRequirements && array_filter($securityRequirements, 'is_string') === $securityRequirements) {
            return [array_values(array_unique($securityRequirements))];
        }

        $normalized = [];
        foreach ($securityRequirements as $requirement) {
            $normalized[] = array_values(array_map('strval', (array) $requirement));
        }

        return $normalized;
    }

    /**
     * @return string[] Sub-namespace segments (already sanitized), empty when the endpoint uses the flat layout
     */
    public function getSubNamespace(): array
    {
        return $this->subNamespace;
    }

    /**
     * @param string[] $subNamespace
     */
    public function setSubNamespace(array $subNamespace): void
    {
        $this->subNamespace = $subNamespace;
    }

    public function getFetchMode(): string
    {
        return $this->fetchMode;
    }

    public function setFetchMode(string $fetchMode): void
    {
        $this->fetchMode = $fetchMode;
    }

    public function getServerUrl(): ?string
    {
        return $this->serverUrl;
    }

    public function setServerUrl(?string $serverUrl): void
    {
        $this->serverUrl = $serverUrl;
    }
}
