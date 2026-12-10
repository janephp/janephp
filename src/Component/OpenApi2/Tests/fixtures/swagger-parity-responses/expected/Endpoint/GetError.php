<?php

namespace Jane\Component\OpenApi2\Tests\Expected\SwaggerParityResponses\Endpoint;

class GetError extends \Jane\Component\OpenApi2\Tests\Expected\SwaggerParityResponses\Runtime\Client\BaseEndpoint implements \Jane\Component\OpenApi2\Tests\Expected\SwaggerParityResponses\Runtime\Client\Endpoint
{
    use \Jane\Component\OpenApi2\Tests\Expected\SwaggerParityResponses\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'GET';
    }
    public function getUri(): string
    {
        return '/error';
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer): array
    {
        return [[], null];
    }
    public function getExtraHeaders(): array
    {
        return ['Accept' => ['application/json', 'text/plain']];
    }
    /**
     * {@inheritdoc}
     *
     * @throws \Jane\Component\OpenApi2\Tests\Expected\SwaggerParityResponses\Exception\GetErrorBadRequestException
     * @throws \Jane\Component\OpenApi2\Tests\Expected\SwaggerParityResponses\Exception\BadResponseException
     *
     * @return \Jane\Component\OpenApi2\Tests\Expected\SwaggerParityResponses\Model\Pet
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if (200 === $status) {
            return $this->deserializeResponse($serializer, $body, 'Jane\Component\OpenApi2\Tests\Expected\SwaggerParityResponses\Model\Pet', 'json');
        }
        if (400 === $status) {
            if ('' !== $body && stripos(strtolower((string) $contentType), 'application/json') !== false) {
                throw new \Jane\Component\OpenApi2\Tests\Expected\SwaggerParityResponses\Exception\GetErrorBadRequestException($this->deserializeResponse($serializer, $body, 'Jane\Component\OpenApi2\Tests\Expected\SwaggerParityResponses\Model\Error', 'json'), $response);
            }
            throw new \Jane\Component\OpenApi2\Tests\Expected\SwaggerParityResponses\Exception\GetErrorBadRequestException(null, $response);
        }
        throw new \Jane\Component\OpenApi2\Tests\Expected\SwaggerParityResponses\Exception\BadResponseException($status, $body, $response);
    }
    public function getAuthenticationScopes(): array
    {
        return [];
    }
    public function getFetchMode(): string
    {
        return \Jane\Component\OpenApiRuntime\Client\FetchMode::Lazy->value;
    }
    public function getTargetClass(): ?string
    {
        return \Jane\Component\OpenApi2\Tests\Expected\SwaggerParityResponses\Model\Pet::class;
    }
}