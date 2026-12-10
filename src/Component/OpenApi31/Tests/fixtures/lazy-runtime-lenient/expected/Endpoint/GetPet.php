<?php

namespace Jane\Component\OpenApi31\Tests\Expected\LazyRuntimeLenient\Endpoint;

class GetPet extends \Jane\Component\OpenApi31\Tests\Expected\LazyRuntimeLenient\Runtime\Client\BaseEndpoint implements \Jane\Component\OpenApi31\Tests\Expected\LazyRuntimeLenient\Runtime\Client\Endpoint
{
    use \Jane\Component\OpenApi31\Tests\Expected\LazyRuntimeLenient\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'GET';
    }
    public function getUri(): string
    {
        return '/pet';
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
     * @return null|\Jane\Component\OpenApi31\Tests\Expected\LazyRuntimeLenient\Model\Pet
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if ($contentType !== null && (200 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            return $this->deserializeResponse($serializer, $body, 'Jane\Component\OpenApi31\Tests\Expected\LazyRuntimeLenient\Model\Pet', 'json');
        }
        return null;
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