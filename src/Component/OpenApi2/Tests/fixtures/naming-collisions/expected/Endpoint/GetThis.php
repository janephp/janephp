<?php

namespace Jane\Component\OpenApi2\Tests\Expected\NamingCollisions\Endpoint;

class GetThis extends \Jane\Component\OpenApi2\Tests\Expected\NamingCollisions\Runtime\Client\BaseEndpoint implements \Jane\Component\OpenApi2\Tests\Expected\NamingCollisions\Runtime\Client\Endpoint
{
    protected $this;
    /**
     * @param string $this2
     */
    public function __construct(string $this2)
    {
        $this->this = $this2;
    }
    use \Jane\Component\OpenApi2\Tests\Expected\NamingCollisions\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'GET';
    }
    public function getUri(): string
    {
        return str_replace(['{this}'], [rawurlencode($this->this)], '/this/{this}');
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
     * @throws \Jane\Component\OpenApi2\Tests\Expected\NamingCollisions\Exception\BadResponseException
     *
     * @return null
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if (204 === $status) {
            return null;
        }
        throw new \Jane\Component\OpenApi2\Tests\Expected\NamingCollisions\Exception\BadResponseException($status, $body, $response);
    }
    public function getAuthenticationScopes(): array
    {
        return [['api-key'], ['api_key']];
    }
    public function getFetchMode(): string
    {
        return \Jane\Component\OpenApiRuntime\Client\FetchMode::Lazy->value;
    }
    public function getTargetClass(): ?string
    {
        return null;
    }
}