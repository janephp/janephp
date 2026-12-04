<?php

declare(strict_types=1);

namespace Jane\Component\OpenApiRuntime\Client\Plugin;

use Jane\Component\OpenApiRuntime\Client\AuthenticationPlugin;
use Symfony\Contracts\HttpClient\HttpClientInterface;
use Symfony\Contracts\HttpClient\ResponseInterface;
use Symfony\Contracts\HttpClient\ResponseStreamInterface;

/**
 * Decorator carrying the authentication plugins of a generated client.
 *
 * Instances act as decorator factories: applying one to an HttpClientInterface
 * returns a client that reads the endpoint's security requirements from the
 * request 'extra' option bag (the only option group Symfony HttpClient
 * guarantees to forward untouched), applies the AuthenticationPlugin instances
 * of a single requirement and strips the marker before forwarding the request.
 *
 * The requirements are alternatives (logical OR), each one listing the scopes
 * to apply together (logical AND). The applied one is:
 *
 * 1. the first non-empty requirement whose scopes all have a registered plugin;
 * 2. otherwise none when an empty requirement allows anonymous access;
 * 3. otherwise the registered plugins of the first requirement that has some.
 *
 * Credentials of different alternatives are never sent together.
 */
final class AuthenticationRegistry implements HttpClientInterface
{
    /**
     * Request 'extra' option holding the endpoint's security requirements, a
     * list<list<string>> (one list of scopes per alternative). A flat
     * list<string>, as sent by clients generated before alternatives were
     * kept, is read as a single requirement.
     */
    public const SCOPES_OPTION = 'jane_authentication_scopes';

    /**
     * @param AuthenticationPlugin[] $authenticationPlugins
     */
    public function __construct(
        private readonly array $authenticationPlugins,
        private readonly ?HttpClientInterface $httpClient = null,
    ) {
    }

    /**
     * Decorator factory: apply the registry on top of an HttpClientInterface.
     */
    public function __invoke(HttpClientInterface $httpClient): self
    {
        return new self($this->authenticationPlugins, $httpClient);
    }

    public function request(string $method, string $url, array $options = []): ResponseInterface
    {
        $scopes = $options['extra'][self::SCOPES_OPTION] ?? null;

        if (null !== $scopes) {
            unset($options['extra'][self::SCOPES_OPTION]);

            if ([] === $options['extra']) {
                unset($options['extra']);
            }

            foreach ($this->selectAlternative(self::normalizeRequirements((array) $scopes)) as $authenticationPlugin) {
                $authenticationPlugin->decorate($method, $url, $options);
            }
        }

        return $this->inner()->request($method, $url, $options);
    }

    public function stream(ResponseInterface|iterable $responses, ?float $timeout = null): ResponseStreamInterface
    {
        return $this->inner()->stream($responses, $timeout);
    }

    public function withOptions(array $options): static
    {
        return new self($this->authenticationPlugins, $this->inner()->withOptions($options));
    }

    /**
     * @param array<mixed> $scopes
     *
     * @return list<list<string>>
     */
    private static function normalizeRequirements(array $scopes): array
    {
        $requirements = [];
        $legacy = [];
        foreach ($scopes as $requirement) {
            if (\is_string($requirement)) {
                $legacy[] = $requirement;
            } elseif (\is_array($requirement)) {
                $requirements[] = array_values(array_filter($requirement, 'is_string'));
            }
        }

        if ([] !== $legacy) {
            array_unshift($requirements, $legacy);
        }

        return $requirements;
    }

    /**
     * @param list<list<string>> $requirements
     *
     * @return list<AuthenticationPlugin> the plugins to apply, in registration order
     */
    private function selectAlternative(array $requirements): array
    {
        $registeredScopes = [];
        foreach ($this->authenticationPlugins as $authenticationPlugin) {
            $registeredScopes[$authenticationPlugin->getScope()] = true;
        }

        $allowsAnonymous = false;
        foreach ($requirements as $requirement) {
            if ([] === $requirement) {
                $allowsAnonymous = true;

                continue;
            }

            if ([] === array_diff($requirement, array_keys($registeredScopes))) {
                return $this->pluginsFor($requirement);
            }
        }

        if ($allowsAnonymous) {
            return [];
        }

        foreach ($requirements as $requirement) {
            $plugins = $this->pluginsFor($requirement);
            if ([] !== $plugins) {
                return $plugins;
            }
        }

        return [];
    }

    /**
     * @param list<string> $scopes
     *
     * @return list<AuthenticationPlugin>
     */
    private function pluginsFor(array $scopes): array
    {
        $plugins = [];
        foreach ($this->authenticationPlugins as $authenticationPlugin) {
            if (\in_array($authenticationPlugin->getScope(), $scopes, true)) {
                $plugins[] = $authenticationPlugin;
            }
        }

        return $plugins;
    }

    private function inner(): HttpClientInterface
    {
        return $this->httpClient ?? throw new \LogicException(\sprintf('The "%s" decorator must be applied to a "%s" (via its __invoke method) before use.', self::class, HttpClientInterface::class));
    }
}
