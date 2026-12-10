<?php

namespace Jane\Component\OpenApi3\Tests\Expected\RecursiveAnyJsonValue\Endpoint;

class GetDocument extends \Jane\Component\OpenApi3\Tests\Expected\RecursiveAnyJsonValue\Runtime\Client\BaseEndpoint implements \Jane\Component\OpenApi3\Tests\Expected\RecursiveAnyJsonValue\Runtime\Client\Endpoint
{
    use \Jane\Component\OpenApi3\Tests\Expected\RecursiveAnyJsonValue\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'GET';
    }
    public function getUri(): string
    {
        return '/documents';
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
     * @throws \Jane\Component\OpenApi3\Tests\Expected\RecursiveAnyJsonValue\Exception\BadResponseException
     *
     * @return \Jane\Component\OpenApi3\Tests\Expected\RecursiveAnyJsonValue\Model\Document
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if ($contentType !== null && (200 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            return $this->deserializeResponse($serializer, $body, 'Jane\Component\OpenApi3\Tests\Expected\RecursiveAnyJsonValue\Model\Document', 'json');
        }
        throw new \Jane\Component\OpenApi3\Tests\Expected\RecursiveAnyJsonValue\Exception\BadResponseException($status, $body, $response);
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
        return \Jane\Component\OpenApi3\Tests\Expected\RecursiveAnyJsonValue\Model\Document::class;
    }
}