<?php

namespace Jane\Component\OpenApi2\Tests\Expected\NamingCollisions\Endpoint;

class GetItemByItemId extends \Jane\Component\OpenApi2\Tests\Expected\NamingCollisions\Runtime\Client\BaseEndpoint implements \Jane\Component\OpenApi2\Tests\Expected\NamingCollisions\Runtime\Client\Endpoint
{
    protected $item_id;
    /**
     * @param string $itemId
     */
    public function __construct(string $itemId)
    {
        $this->item_id = $itemId;
    }
    use \Jane\Component\OpenApi2\Tests\Expected\NamingCollisions\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'GET';
    }
    public function getUri(): string
    {
        return str_replace(['{item-id}'], [rawurlencode($this->item_id)], '/items/{item-id}');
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
     * @throws \Jane\Component\OpenApi2\Tests\Expected\NamingCollisions\Exception\BadResponseException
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
        throw new \Jane\Component\OpenApi2\Tests\Expected\NamingCollisions\Exception\BadResponseException($status, $body, $response);
    }
    public function getAuthenticationScopes(): array
    {
        return [['api-key'], ['api_key']];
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