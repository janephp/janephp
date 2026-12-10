<?php

namespace Jane\Component\OpenApi31\Tests\DiscriminatorRequestBodyExpected\Endpoint;

class PostPet extends \Jane\Component\OpenApi31\Tests\DiscriminatorRequestBodyExpected\Runtime\Client\BaseEndpoint implements \Jane\Component\OpenApi31\Tests\DiscriminatorRequestBodyExpected\Runtime\Client\Endpoint
{
    /**
     * @param \Jane\Component\OpenApi31\Tests\DiscriminatorRequestBodyExpected\Model\Pet $requestBody
     */
    public function __construct(\Jane\Component\OpenApi31\Tests\DiscriminatorRequestBodyExpected\Model\Pet $requestBody)
    {
        $this->body = $requestBody;
    }
    use \Jane\Component\OpenApi31\Tests\DiscriminatorRequestBodyExpected\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'POST';
    }
    public function getUri(): string
    {
        return '/pet';
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer): array
    {
        if ($this->body instanceof \Jane\Component\OpenApi31\Tests\DiscriminatorRequestBodyExpected\Model\Pet) {
            return [['Content-Type' => ['application/json']], \Jane\Component\OpenApi31\Tests\DiscriminatorRequestBodyExpected\Runtime\Client\JsonPayload::encode($serializer, $this->body)];
        }
        return [[], null];
    }
    public function getExtraHeaders(): array
    {
        return ['Accept' => ['application/json']];
    }
    /**
     * {@inheritdoc}
     *
     * @throws \Jane\Component\OpenApi31\Tests\DiscriminatorRequestBodyExpected\Exception\BadResponseException
     *
     * @return \Jane\Component\OpenApi31\Tests\DiscriminatorRequestBodyExpected\Model\Pet
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if ($contentType !== null && (200 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            return $this->deserializeResponse($serializer, $body, 'Jane\Component\OpenApi31\Tests\DiscriminatorRequestBodyExpected\Model\Pet', 'json');
        }
        throw new \Jane\Component\OpenApi31\Tests\DiscriminatorRequestBodyExpected\Exception\BadResponseException($status, $body, $response);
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