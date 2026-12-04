<?php

namespace Jane\Component\OpenApi31\Tests\Expected\LazyRuntime\Endpoint;

class PostFreeForm extends \Jane\Component\OpenApi31\Tests\Expected\LazyRuntime\Runtime\Client\BaseEndpoint implements \Jane\Component\OpenApi31\Tests\Expected\LazyRuntime\Runtime\Client\Endpoint
{
    /**
     * @param \stdClass $requestBody
     */
    public function __construct(\stdClass $requestBody)
    {
        $this->body = $requestBody;
    }
    use \Jane\Component\OpenApi31\Tests\Expected\LazyRuntime\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'POST';
    }
    public function getUri(): string
    {
        return '/free-form';
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer): array
    {
        if ($this->body instanceof \stdClass) {
            return [['Content-Type' => ['application/json']], \Jane\Component\OpenApi31\Tests\Expected\LazyRuntime\Runtime\Client\JsonPayload::encode($serializer, $this->body)];
        }
        return [[], null];
    }
    /**
     * {@inheritdoc}
     *
     * @throws \Jane\Component\OpenApi31\Tests\Expected\LazyRuntime\Exception\BadResponseException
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
        throw new \Jane\Component\OpenApi31\Tests\Expected\LazyRuntime\Exception\BadResponseException($status, $body, $response);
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