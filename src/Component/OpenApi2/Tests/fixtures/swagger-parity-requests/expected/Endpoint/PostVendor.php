<?php

namespace Jane\Component\OpenApi2\Tests\Expected\SwaggerParityRequests\Endpoint;

class PostVendor extends \Jane\Component\OpenApi2\Tests\Expected\SwaggerParityRequests\Runtime\Client\BaseEndpoint implements \Jane\Component\OpenApi2\Tests\Expected\SwaggerParityRequests\Runtime\Client\Endpoint
{
    /**
     * @param \Jane\Component\OpenApi2\Tests\Expected\SwaggerParityRequests\Model\Pet $pet
     */
    public function __construct(\Jane\Component\OpenApi2\Tests\Expected\SwaggerParityRequests\Model\Pet $pet)
    {
        $this->body = $pet;
    }
    use \Jane\Component\OpenApi2\Tests\Expected\SwaggerParityRequests\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'POST';
    }
    public function getUri(): string
    {
        return '/vendor';
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer): array
    {
        return $this->getSerializedObjectBody($serializer, 'application/vnd.api+json');
    }
    public function getExtraHeaders(): array
    {
        return ['Accept' => ['application/json', 'application/xml']];
    }
    /**
     * {@inheritdoc}
     *
     * @throws \Jane\Component\OpenApi2\Tests\Expected\SwaggerParityRequests\Exception\BadResponseException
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
        throw new \Jane\Component\OpenApi2\Tests\Expected\SwaggerParityRequests\Exception\BadResponseException($status, $body, $response);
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