<?php

namespace Jane\Component\OpenApi31\Tests\Expected\Simple\Endpoint;

class ShowPetById extends \Jane\Component\OpenApi31\Tests\Expected\Simple\Runtime\Client\BaseEndpoint implements \Jane\Component\OpenApi31\Tests\Expected\Simple\Runtime\Client\Endpoint
{
    protected $petId;
    /**
     * Info for a specific pet
     * @param string $petId
     */
    public function __construct(string $petId)
    {
        $this->petId = $petId;
    }
    use \Jane\Component\OpenApi31\Tests\Expected\Simple\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'GET';
    }
    public function getUri(): string
    {
        return str_replace(['{petId}'], [rawurlencode($this->petId)], '/pets/{petId}');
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
     * @throws \Jane\Component\OpenApi31\Tests\Expected\Simple\Exception\BadResponseException
     *
     * @return \Jane\Component\OpenApi31\Tests\Expected\Simple\Model\Pet
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if ($contentType !== null && (200 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            return $this->deserializeResponse($serializer, $body, 'Jane\Component\OpenApi31\Tests\Expected\Simple\Model\Pet', 'json');
        }
        throw new \Jane\Component\OpenApi31\Tests\Expected\Simple\Exception\BadResponseException($status, $body, $response);
    }
    public function getAuthenticationScopes(): array
    {
        return [['bearerAuth']];
    }
    public function getFetchMode(): string
    {
        return \Jane\Component\OpenApiRuntime\Client\FetchMode::Lazy->value;
    }
    public function getTargetClass(): ?string
    {
        return \Jane\Component\OpenApi31\Tests\Expected\Simple\Model\Pet::class;
    }
}