<?php

namespace Jane\Component\OpenApi2\Tests\Expected\LazyRuntime\Endpoint;

class PostEvent extends \Jane\Component\OpenApi2\Tests\Expected\LazyRuntime\Runtime\Client\BaseEndpoint implements \Jane\Component\OpenApi2\Tests\Expected\LazyRuntime\Runtime\Client\Endpoint
{
    /**
     * @param \Jane\Component\OpenApi2\Tests\Expected\LazyRuntime\Model\Event $body
     */
    public function __construct(\Jane\Component\OpenApi2\Tests\Expected\LazyRuntime\Model\Event $body)
    {
        $this->body = $body;
    }
    use \Jane\Component\OpenApi2\Tests\Expected\LazyRuntime\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'POST';
    }
    public function getUri(): string
    {
        return '/events';
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer): array
    {
        return $this->getSerializedObjectBody($serializer);
    }
    public function getExtraHeaders(): array
    {
        return ['Accept' => ['application/json']];
    }
    /**
     * {@inheritdoc}
     *
     * @throws \Jane\Component\OpenApi2\Tests\Expected\LazyRuntime\Exception\BadResponseException
     *
     * @return \Jane\Component\OpenApi2\Tests\Expected\LazyRuntime\Model\Event
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if (200 === $status) {
            return $this->deserializeResponse($serializer, $body, 'Jane\Component\OpenApi2\Tests\Expected\LazyRuntime\Model\Event', 'json');
        }
        throw new \Jane\Component\OpenApi2\Tests\Expected\LazyRuntime\Exception\BadResponseException($status, $body, $response);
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