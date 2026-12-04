<?php

namespace Jane\Component\OpenApi31\Tests\Expected\LazyRuntime\Endpoint;

class PutStatus extends \Jane\Component\OpenApi31\Tests\Expected\LazyRuntime\Runtime\Client\BaseEndpoint implements \Jane\Component\OpenApi31\Tests\Expected\LazyRuntime\Runtime\Client\Endpoint
{
    /**
     * @param \Jane\Component\OpenApi31\Tests\Expected\LazyRuntime\Model\Status $requestBody
     */
    public function __construct(\Jane\Component\OpenApi31\Tests\Expected\LazyRuntime\Model\Status $requestBody)
    {
        $this->body = $requestBody;
    }
    use \Jane\Component\OpenApi31\Tests\Expected\LazyRuntime\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'PUT';
    }
    public function getUri(): string
    {
        return '/status';
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer): array
    {
        if ($this->body instanceof \Jane\Component\OpenApi31\Tests\Expected\LazyRuntime\Model\Status) {
            return [['Content-Type' => ['application/json']], \Jane\Component\OpenApi31\Tests\Expected\LazyRuntime\Runtime\Client\JsonPayload::encode($serializer, $this->body)];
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
     * @throws \Jane\Component\OpenApi31\Tests\Expected\LazyRuntime\Exception\BadResponseException
     *
     * @return \Jane\Component\OpenApi31\Tests\Expected\LazyRuntime\Model\Status
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if ($contentType !== null && (200 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            try {
                $decodedBody = json_decode($body, false, 512, JSON_THROW_ON_ERROR);
                return \Jane\Component\OpenApi31\Tests\Expected\LazyRuntime\Model\Status::from($decodedBody);
            } catch (\JsonException $jsonException) {
                throw new \Jane\Component\JsonSchemaRuntime\Exception\MalformedJsonException('Malformed JSON response body.', 0, $jsonException);
            }
        }
        throw new \Jane\Component\OpenApi31\Tests\Expected\LazyRuntime\Exception\BadResponseException($status, $body, $response);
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