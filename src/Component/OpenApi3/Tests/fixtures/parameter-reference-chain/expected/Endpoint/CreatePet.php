<?php

namespace Jane\Component\OpenApi3\Tests\Expected\ParameterReferenceChain\Endpoint;

class CreatePet extends \Jane\Component\OpenApi3\Tests\Expected\ParameterReferenceChain\Runtime\Client\BaseEndpoint implements \Jane\Component\OpenApi3\Tests\Expected\ParameterReferenceChain\Runtime\Client\Endpoint
{
    /**
     * @param null|\Jane\Component\OpenApi3\Tests\Expected\ParameterReferenceChain\Model\Pet $requestBody
     */
    public function __construct(?\Jane\Component\OpenApi3\Tests\Expected\ParameterReferenceChain\Model\Pet $requestBody = null)
    {
        $this->body = $requestBody;
    }
    use \Jane\Component\OpenApi3\Tests\Expected\ParameterReferenceChain\Runtime\Client\EndpointTrait;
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
        if ($this->body instanceof \Jane\Component\OpenApi3\Tests\Expected\ParameterReferenceChain\Model\Pet) {
            return [['Content-Type' => ['application/json']], \Jane\Component\OpenApi3\Tests\Expected\ParameterReferenceChain\Runtime\Client\JsonPayload::encode($serializer, $this->body)];
        }
        return [[], null];
    }
    /**
     * {@inheritdoc}
     *
     * @throws \Jane\Component\OpenApi3\Tests\Expected\ParameterReferenceChain\Exception\BadResponseException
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
        throw new \Jane\Component\OpenApi3\Tests\Expected\ParameterReferenceChain\Exception\BadResponseException($status, $body, $response);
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