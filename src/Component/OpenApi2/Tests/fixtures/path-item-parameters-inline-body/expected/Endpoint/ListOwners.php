<?php

namespace Jane\Component\OpenApi2\Tests\Expected\PathItemParametersInlineBody\Endpoint;

class ListOwners extends \Jane\Component\OpenApi2\Tests\Expected\PathItemParametersInlineBody\Runtime\Client\BaseEndpoint implements \Jane\Component\OpenApi2\Tests\Expected\PathItemParametersInlineBody\Runtime\Client\Endpoint
{
    use \Jane\Component\OpenApi2\Tests\Expected\PathItemParametersInlineBody\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'GET';
    }
    public function getUri(): string
    {
        return '/owners';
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
     * @throws \Jane\Component\OpenApi2\Tests\Expected\PathItemParametersInlineBody\Exception\BadResponseException
     *
     * @return \Jane\Component\OpenApi2\Tests\Expected\PathItemParametersInlineBody\Model\Owner[]
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if (200 === $status) {
            return $this->deserializeListResponse($serializer, $body, 'Jane\Component\OpenApi2\Tests\Expected\PathItemParametersInlineBody\Model\Owner[]', 'json');
        }
        throw new \Jane\Component\OpenApi2\Tests\Expected\PathItemParametersInlineBody\Exception\BadResponseException($status, $body, $response);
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