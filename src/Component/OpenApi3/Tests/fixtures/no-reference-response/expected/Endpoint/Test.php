<?php

namespace Jane\Component\OpenApi3\Tests\Expected\NoReferenceResponse\Endpoint;

class Test extends \Jane\Component\OpenApi3\Tests\Expected\NoReferenceResponse\Runtime\Client\BaseEndpoint implements \Jane\Component\OpenApi3\Tests\Expected\NoReferenceResponse\Runtime\Client\Endpoint
{
    use \Jane\Component\OpenApi3\Tests\Expected\NoReferenceResponse\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'POST';
    }
    public function getUri(): string
    {
        return '/test';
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
     * @throws \Jane\Component\OpenApi3\Tests\Expected\NoReferenceResponse\Exception\BadResponseException
     *
     * @return \Jane\Component\OpenApi3\Tests\Expected\NoReferenceResponse\Model\TestPostResponse201
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if ($contentType !== null && (201 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            return $this->deserializeResponse($serializer, $body, 'Jane\Component\OpenApi3\Tests\Expected\NoReferenceResponse\Model\TestPostResponse201', 'json');
        }
        throw new \Jane\Component\OpenApi3\Tests\Expected\NoReferenceResponse\Exception\BadResponseException($status, $body, $response);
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