<?php

namespace Jane\Component\OpenApi31\Tests\Expected\NamingCollisions\Endpoint;

class GetAccept extends \Jane\Component\OpenApi31\Tests\Expected\NamingCollisions\Runtime\Client\BaseEndpoint implements \Jane\Component\OpenApi31\Tests\Expected\NamingCollisions\Runtime\Client\Endpoint
{
    protected $accept;
    /**
     * @param string $accept
     */
    public function __construct(string $accept)
    {
        $this->accept = $accept;
    }
    use \Jane\Component\OpenApi31\Tests\Expected\NamingCollisions\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'GET';
    }
    public function getUri(): string
    {
        return str_replace(['{accept}'], [rawurlencode($this->accept)], '/accept/{accept}');
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer): array
    {
        return [[], null];
    }
    /**
     * {@inheritdoc}
     *
     * @throws \Jane\Component\OpenApi31\Tests\Expected\NamingCollisions\Exception\BadResponseException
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
        throw new \Jane\Component\OpenApi31\Tests\Expected\NamingCollisions\Exception\BadResponseException($status, $body, $response);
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