<?php

namespace Jane\Component\OpenApiCommon\Registry;

use Jane\Component\JsonSchema\Exception\InvalidOptionException;
use Jane\Component\JsonSchema\Registry\Registry as BaseRegistry;
use Jane\Component\JsonSchema\Registry\RegistryInterface;
use Jane\Component\OpenApiCommon\Guesser\Guess\SecuritySchemeGuess;
use Jane\Component\OpenApiCommon\Guesser\WhitelistedPaths;

class Registry extends BaseRegistry implements RegistryInterface
{
    /**
     * Defaults to an empty string so that reads on a fresh registry (e.g.
     * getOptionsHash()) are safe; it is set by GenerateCommand::newRegistry()
     * before any meaningful use.
     */
    private string $openApiClass = '';
    /** @var array<string> */
    private array $whitelistedPaths = [];
    private array $customQueryResolver = [];
    private bool $throwUnexpectedStatusCode = true;
    private bool $generateErrorExceptions = true;
    /** @var list<array<mixed>> */
    private array $pagination = [];

    public function setOpenApiClass(string $openApiClass): void
    {
        $this->openApiClass = $openApiClass;
    }

    public function getOpenApiClass(): string
    {
        return $this->openApiClass;
    }

    /**
     * @throws InvalidOptionException when an entry is malformed or its path regex does not compile
     */
    public function setWhitelistedPaths(array $whitelistedPaths): void
    {
        WhitelistedPaths::validate($whitelistedPaths);

        $this->whitelistedPaths = $whitelistedPaths;
    }

    public function getWhitelistedPaths(): array
    {
        return $this->whitelistedPaths;
    }

    public function setCustomQueryResolver(array $customQueryResolver): void
    {
        $this->customQueryResolver = $customQueryResolver;
    }

    public function getCustomQueryResolver(): array
    {
        return $this->customQueryResolver;
    }

    public function setThrowUnexpectedStatusCode(bool $throwUnexpectedStatusCode): void
    {
        $this->throwUnexpectedStatusCode = $throwUnexpectedStatusCode;
    }

    public function getThrowUnexpectedStatusCode(): bool
    {
        return $this->throwUnexpectedStatusCode;
    }

    public function setGenerateErrorExceptions(bool $generateErrorExceptions): void
    {
        $this->generateErrorExceptions = $generateErrorExceptions;
    }

    public function getGenerateErrorExceptions(): bool
    {
        return $this->generateErrorExceptions;
    }

    /**
     * @param list<array<mixed>> $pagination
     */
    public function setPagination(array $pagination): void
    {
        $this->pagination = $pagination;
    }

    /**
     * @return list<array<mixed>>
     */
    public function getPagination(): array
    {
        return $this->pagination;
    }

    public function hasSecurityScheme($securitySchemeReference): bool
    {
        return null !== $this->getClass($securitySchemeReference);
    }

    public function getSecurityScheme($securitySchemeReference): ?SecuritySchemeGuess
    {
        /** @var Schema $schema */
        $schema = $this->getSchema($securitySchemeReference);

        if (null === $schema) {
            return null;
        }

        return $schema->getSecurityScheme($securitySchemeReference);
    }

    public function getOptionsHash(): string
    {
        return md5(json_encode([
            'open-api-class' => $this->getOpenApiClass(),
            'whitelisted-paths' => $this->getWhitelistedPaths(),
            'throw-unexpected-status-code' => $this->getThrowUnexpectedStatusCode(),
            'generate-error-exceptions' => $this->getGenerateErrorExceptions(),
            'pagination' => $this->getPagination(),
            'custom-query-resolver' => $this->getCustomQueryResolver(),
        ]));
    }
}
