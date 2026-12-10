<?php

namespace Jane\Component\OpenApi2\Tests\Expected\DiscriminatorStandard\Endpoint;

class PostPet extends \Jane\Component\OpenApi2\Tests\Expected\DiscriminatorStandard\Runtime\Client\BaseEndpoint implements \Jane\Component\OpenApi2\Tests\Expected\DiscriminatorStandard\Runtime\Client\Endpoint
{
    /**
     * @param \Jane\Component\OpenApi2\Tests\Expected\DiscriminatorStandard\Model\Pet $pet
     */
    public function __construct(\Jane\Component\OpenApi2\Tests\Expected\DiscriminatorStandard\Model\Pet $pet)
    {
        $this->body = $pet;
    }
    use \Jane\Component\OpenApi2\Tests\Expected\DiscriminatorStandard\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'POST';
    }
    public function getUri(): string
    {
        return '/pets';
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
     * @throws \Jane\Component\OpenApi2\Tests\Expected\DiscriminatorStandard\Exception\BadResponseException
     *
     * @return \Jane\Component\OpenApi2\Tests\Expected\DiscriminatorStandard\Model\Pet
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if (200 === $status) {
            return $this->deserializeResponse($serializer, $body, 'Jane\Component\OpenApi2\Tests\Expected\DiscriminatorStandard\Model\Pet', 'json');
        }
        throw new \Jane\Component\OpenApi2\Tests\Expected\DiscriminatorStandard\Exception\BadResponseException($status, $body, $response);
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