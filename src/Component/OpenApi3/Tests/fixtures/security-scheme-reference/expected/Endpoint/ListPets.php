<?php

namespace Jane\Component\OpenApi3\Tests\Expected\SecuritySchemeReference\Endpoint;

class ListPets extends \Jane\Component\OpenApi3\Tests\Expected\SecuritySchemeReference\Runtime\Client\BaseEndpoint implements \Jane\Component\OpenApi3\Tests\Expected\SecuritySchemeReference\Runtime\Client\Endpoint
{
    use \Jane\Component\OpenApi3\Tests\Expected\SecuritySchemeReference\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'GET';
    }
    public function getUri(): string
    {
        return '/pets';
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer): array
    {
        return [[], null];
    }
    /**
     * {@inheritdoc}
     *
     * @throws \Jane\Component\OpenApi3\Tests\Expected\SecuritySchemeReference\Exception\BadResponseException
     *
     * @return null
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if (200 === $status) {
            return null;
        }
        throw new \Jane\Component\OpenApi3\Tests\Expected\SecuritySchemeReference\Exception\BadResponseException($status, $body, $response);
    }
    public function getAuthenticationScopes(): array
    {
        return [['ApiKeyAuth']];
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