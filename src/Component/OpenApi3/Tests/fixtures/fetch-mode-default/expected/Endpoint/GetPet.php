<?php

namespace Jane\Component\OpenApi3\Tests\FetchModeDefault\Endpoint;

class GetPet extends \Jane\Component\OpenApi3\Tests\FetchModeDefault\Runtime\Client\BaseEndpoint implements \Jane\Component\OpenApi3\Tests\FetchModeDefault\Runtime\Client\Endpoint
{
    protected $petId;
    /**
     * @param string $petId
     */
    public function __construct(string $petId)
    {
        $this->petId = $petId;
    }
    use \Jane\Component\OpenApi3\Tests\FetchModeDefault\Runtime\Client\EndpointTrait;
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
     * @throws \Jane\Component\OpenApi3\Tests\FetchModeDefault\Exception\GetPetNotFoundException
     * @throws \Jane\Component\OpenApi3\Tests\FetchModeDefault\Exception\BadResponseException
     *
     * @return \Jane\Component\OpenApi3\Tests\FetchModeDefault\Model\PetsPetIdGetResponse200
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if ($contentType !== null && (200 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            return $this->deserializeResponse($serializer, $body, 'Jane\Component\OpenApi3\Tests\FetchModeDefault\Model\PetsPetIdGetResponse200', 'json');
        }
        if ($contentType !== null && (404 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Jane\Component\OpenApi3\Tests\FetchModeDefault\Exception\GetPetNotFoundException($this->deserializeResponse($serializer, $body, 'Jane\Component\OpenApi3\Tests\FetchModeDefault\Model\PetsPetIdGetResponse404', 'json'), $response);
        }
        throw new \Jane\Component\OpenApi3\Tests\FetchModeDefault\Exception\BadResponseException($status, $body, $response);
    }
    public function getAuthenticationScopes(): array
    {
        return [['apiKey']];
    }
    public function getFetchMode(): string
    {
        return \Jane\Component\OpenApiRuntime\Client\FetchMode::Lazy->value;
    }
    public function getTargetClass(): ?string
    {
        return \Jane\Component\OpenApi3\Tests\FetchModeDefault\Model\PetsPetIdGetResponse200::class;
    }
}