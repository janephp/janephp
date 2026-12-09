<?php

namespace Jane\Component\OpenApi31\Tests\Expected\RequestBodySerialization\Endpoint;

class PostNullable extends \Jane\Component\OpenApi31\Tests\Expected\RequestBodySerialization\Runtime\Client\BaseEndpoint implements \Jane\Component\OpenApi31\Tests\Expected\RequestBodySerialization\Runtime\Client\Endpoint
{
    /**
     * @param null|string $requestBody
     */
    public function __construct(?string $requestBody)
    {
        $this->body = $requestBody;
    }
    use \Jane\Component\OpenApi31\Tests\Expected\RequestBodySerialization\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'POST';
    }
    public function getUri(): string
    {
        return '/nullable';
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer): array
    {
        if (null === $this->body) {
            return [['Content-Type' => ['application/json']], 'null'];
        }
        if (is_string($this->body)) {
            return [['Content-Type' => ['application/json']], $serializer->serialize($this->body, 'json')];
        }
        return [[], null];
    }
    /**
     * {@inheritdoc}
     *
     * @throws \Jane\Component\OpenApi31\Tests\Expected\RequestBodySerialization\Exception\BadResponseException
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
        throw new \Jane\Component\OpenApi31\Tests\Expected\RequestBodySerialization\Exception\BadResponseException($status, $body, $response);
    }
    public function getAuthenticationScopes(): array
    {
        return [];
    }
    public function getFetchMode(): string
    {
        return \Jane\Component\OpenApiRuntime\Client\FetchMode::Eager->value;
    }
    public function getTargetClass(): ?string
    {
        return null;
    }
}