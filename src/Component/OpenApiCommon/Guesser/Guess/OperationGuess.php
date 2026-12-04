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

    private string $path;
    private array $parameters;
    /** @var list<list<string>> */
    private array $securityRequirements;
    /** @var string[] Sub-namespace segments from the "x-namespace" extension; empty when the endpoint uses the flat layout */
    private array $subNamespace = [];
    /** Fetch mode of the operation (a FetchMode value); only meaningful on GET/HEAD, other verbs are always eager */
    private string $fetchMode;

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
}
