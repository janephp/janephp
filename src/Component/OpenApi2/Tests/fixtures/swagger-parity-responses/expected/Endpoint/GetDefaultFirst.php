<?php

namespace Jane\Component\OpenApi2\Tests\Expected\SwaggerParityResponses\Endpoint;

class GetDefaultFirst extends \Jane\Component\OpenApi2\Tests\Expected\SwaggerParityResponses\Runtime\Client\BaseEndpoint implements \Jane\Component\OpenApi2\Tests\Expected\SwaggerParityResponses\Runtime\Client\Endpoint
{
    use \Jane\Component\OpenApi2\Tests\Expected\SwaggerParityResponses\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'GET';
    }
    public function getUri(): string
    {
        return '/default-first';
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
     *
     * @return \Jane\Component\OpenApi2\Tests\Expected\SwaggerParityResponses\Model\Pet|\Jane\Component\OpenApi2\Tests\Expected\SwaggerParityResponses\Model\Error
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if (200 === $status) {
            return $serializer->deserialize($body, 'Jane\Component\OpenApi2\Tests\Expected\SwaggerParityResponses\Model\Pet', 'json');
        }
        return $serializer->deserialize($body, 'Jane\Component\OpenApi2\Tests\Expected\SwaggerParityResponses\Model\Error', 'json');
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