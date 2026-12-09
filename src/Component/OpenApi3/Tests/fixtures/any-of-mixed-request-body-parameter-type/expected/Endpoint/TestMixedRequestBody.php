<?php

namespace Jane\Component\OpenApi3\Tests\Expected\AnyOfMixedRequestBodyParameterType\Endpoint;

class TestMixedRequestBody extends \Jane\Component\OpenApi3\Tests\Expected\AnyOfMixedRequestBodyParameterType\Runtime\Client\BaseEndpoint implements \Jane\Component\OpenApi3\Tests\Expected\AnyOfMixedRequestBodyParameterType\Runtime\Client\Endpoint
{
    /**
     * @param \Jane\Component\OpenApi3\Tests\Expected\AnyOfMixedRequestBodyParameterType\Model\FooBarAnyOf0|\Jane\Component\OpenApi3\Tests\Expected\AnyOfMixedRequestBodyParameterType\Model\FooBarAnyOf1|array $requestBody
     */
    public function __construct($requestBody)
    {
        $this->body = $requestBody;
    }
    use \Jane\Component\OpenApi3\Tests\Expected\AnyOfMixedRequestBodyParameterType\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'POST';
    }
    public function getUri(): string
    {
        return '/test-simple';
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer): array
    {
        if ($this->body instanceof \Jane\Component\OpenApi3\Tests\Expected\AnyOfMixedRequestBodyParameterType\Model\FooBarAnyOf0 || $this->body instanceof \Jane\Component\OpenApi3\Tests\Expected\AnyOfMixedRequestBodyParameterType\Model\FooBarAnyOf1 || is_array($this->body)) {
            return [['Content-Type' => ['application/json']], \Jane\Component\OpenApi3\Tests\Expected\AnyOfMixedRequestBodyParameterType\Runtime\Client\JsonPayload::encode($serializer, $this->body)];
        }
        return [[], null];
    }
    /**
     * {@inheritdoc}
     *
     * @throws \Jane\Component\OpenApi3\Tests\Expected\AnyOfMixedRequestBodyParameterType\Exception\BadResponseException
     *
     * @return null
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if (200 === $status) {
            return null;
        }
        throw new \Jane\Component\OpenApi3\Tests\Expected\AnyOfMixedRequestBodyParameterType\Exception\BadResponseException($status, $body, $response);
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