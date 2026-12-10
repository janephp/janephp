<?php

namespace Jane\Component\OpenApi3\Tests\Expected\AuthenticationApiKeyQuery\Endpoint;

class GetFoo extends \Jane\Component\OpenApi3\Tests\Expected\AuthenticationApiKeyQuery\Runtime\Client\BaseEndpoint implements \Jane\Component\OpenApi3\Tests\Expected\AuthenticationApiKeyQuery\Runtime\Client\Endpoint
{
    use \Jane\Component\OpenApi3\Tests\Expected\AuthenticationApiKeyQuery\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'GET';
    }
    public function getUri(): string
    {
        return '/foo';
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer): array
    {
        return [[], null];
    }
    public function getExtraHeaders(): array
    {
        return ['Accept' => ['application/json']];
    }
    /**
     * {@inheritdoc}
     *
     * @throws \Jane\Component\OpenApi3\Tests\Expected\AuthenticationApiKeyQuery\Exception\BadResponseException
     *
     * @return \Jane\Component\OpenApi3\Tests\Expected\AuthenticationApiKeyQuery\Model\Foo
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if ($contentType !== null && (200 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            return $this->deserializeResponse($serializer, $body, 'Jane\Component\OpenApi3\Tests\Expected\AuthenticationApiKeyQuery\Model\Foo', 'json');
        }
        throw new \Jane\Component\OpenApi3\Tests\Expected\AuthenticationApiKeyQuery\Exception\BadResponseException($status, $body, $response);
    }
    public function getAuthenticationScopes(): array
    {
        return [];
    }
    public function getFetchMode(): string
    {
        return \Jane\Component\OpenApiRuntime\Client\FetchMode::Lazy->value;
    }
    public function getTargetClass(): ?string
    {
        return \Jane\Component\OpenApi3\Tests\Expected\AuthenticationApiKeyQuery\Model\Foo::class;
    }
}