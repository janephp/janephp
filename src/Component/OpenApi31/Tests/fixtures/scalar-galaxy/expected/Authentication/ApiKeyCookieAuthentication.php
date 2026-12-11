<?php

namespace Jane\Component\OpenApi31\Tests\Expected\ScalarGalaxy\Authentication;

class ApiKeyCookieAuthentication implements \Jane\Component\OpenApiRuntime\Client\AuthenticationPlugin
{
    private $apiKey;
    public function __construct(string $apiKey)
    {
        $this->{'apiKey'} = $apiKey;
    }
    public function decorate(string $method, string $url, array &$options): void
    {
        $options['headers']['Cookie'] = implode('; ', array_filter([$options['headers']['Cookie'] ?? null, 'api_key=' . (string) preg_replace_callback('/[^\x21\x23-\x2B\x2D-\x3A\x3C-\x5B\x5D-\x7E]/', static fn(array $matches): string => rawurlencode($matches[0]), (string) $this->{'apiKey'})]));
    }
    public function getScope(): string
    {
        return 'apiKeyCookie';
    }
}