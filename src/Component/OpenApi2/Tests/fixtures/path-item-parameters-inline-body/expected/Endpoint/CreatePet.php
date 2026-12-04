<?php

namespace Jane\Component\OpenApi2\Tests\Expected\PathItemParametersInlineBody\Endpoint;

class CreatePet extends \Jane\Component\OpenApi2\Tests\Expected\PathItemParametersInlineBody\Runtime\Client\BaseEndpoint implements \Jane\Component\OpenApi2\Tests\Expected\PathItemParametersInlineBody\Runtime\Client\Endpoint
{
    protected $ownerId;
    /**
     * @param int $ownerId
     * @param \Jane\Component\OpenApi2\Tests\Expected\PathItemParametersInlineBody\Model\OwnersOwnerIdPetsPostBody $pet
     */
    public function __construct(int $ownerId, \Jane\Component\OpenApi2\Tests\Expected\PathItemParametersInlineBody\Model\OwnersOwnerIdPetsPostBody $pet)
    {
        $this->ownerId = $ownerId;
        $this->body = $pet;
    }
    use \Jane\Component\OpenApi2\Tests\Expected\PathItemParametersInlineBody\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'POST';
    }
    public function getUri(): string
    {
        return str_replace(['{ownerId}'], [rawurlencode((string) $this->ownerId)], '/owners/{ownerId}/pets');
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
     * @throws \Jane\Component\OpenApi2\Tests\Expected\PathItemParametersInlineBody\Exception\BadResponseException
     *
     * @return null
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if (201 === $status) {
            return null;
        }
        throw new \Jane\Component\OpenApi2\Tests\Expected\PathItemParametersInlineBody\Exception\BadResponseException($status, $body, $response);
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