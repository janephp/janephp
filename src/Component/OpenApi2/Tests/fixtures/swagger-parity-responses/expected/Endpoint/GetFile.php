<?php

namespace Jane\Component\OpenApi2\Tests\Expected\SwaggerParityResponses\Endpoint;

class GetFile extends \Jane\Component\OpenApi2\Tests\Expected\SwaggerParityResponses\Runtime\Client\BaseEndpoint implements \Jane\Component\OpenApi2\Tests\Expected\SwaggerParityResponses\Runtime\Client\Endpoint
{
    use \Jane\Component\OpenApi2\Tests\Expected\SwaggerParityResponses\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'GET';
    }
    public function getUri(): string
    {
        return '/file';
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer): array
    {
        return [[], null];
    }
    public function getExtraHeaders(): array
    {
        return ['Accept' => ['application/octet-stream']];
    }
    /**
     * {@inheritdoc}
     *
     * @throws \Jane\Component\OpenApi2\Tests\Expected\SwaggerParityResponses\Exception\BadResponseException
     *
     * @return string
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if (200 === $status) {
            return $body;
        }
        throw new \Jane\Component\OpenApi2\Tests\Expected\SwaggerParityResponses\Exception\BadResponseException($status, $body, $response);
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
        return null;
    }
}