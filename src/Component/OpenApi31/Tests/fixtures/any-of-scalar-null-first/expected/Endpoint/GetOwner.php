<?php

namespace Jane\Component\OpenApi31\Tests\Expected\AnyOfScalarNullFirst\Endpoint;

class GetOwner extends \Jane\Component\OpenApi31\Tests\Expected\AnyOfScalarNullFirst\Runtime\Client\BaseEndpoint implements \Jane\Component\OpenApi31\Tests\Expected\AnyOfScalarNullFirst\Runtime\Client\Endpoint
{
    use \Jane\Component\OpenApi31\Tests\Expected\AnyOfScalarNullFirst\Runtime\Client\EndpointTrait;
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
     * @throws \Jane\Component\OpenApi31\Tests\Expected\AnyOfScalarNullFirst\Exception\BadResponseException
     *
     * @return \Jane\Component\OpenApi31\Tests\Expected\AnyOfScalarNullFirst\Model\Owner
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if ($contentType !== null && (200 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            return $this->deserializeResponse($serializer, $body, 'Jane\Component\OpenApi31\Tests\Expected\AnyOfScalarNullFirst\Model\Owner', 'json');
        }
        throw new \Jane\Component\OpenApi31\Tests\Expected\AnyOfScalarNullFirst\Exception\BadResponseException($status, $body, $response);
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
        return \Jane\Component\OpenApi31\Tests\Expected\AnyOfScalarNullFirst\Model\Owner::class;
    }
}