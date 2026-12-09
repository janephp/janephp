<?php

namespace Jane\Component\OpenApi3\Tests\Expected\MultipartNestedObject\Endpoint;

class PostFile extends \Jane\Component\OpenApi3\Tests\Expected\MultipartNestedObject\Runtime\Client\BaseEndpoint implements \Jane\Component\OpenApi3\Tests\Expected\MultipartNestedObject\Runtime\Client\Endpoint
{
    /**
     * @param null|\Jane\Component\OpenApi3\Tests\Expected\MultipartNestedObject\Model\FilePostBody $requestBody
     */
    public function __construct(?\Jane\Component\OpenApi3\Tests\Expected\MultipartNestedObject\Model\FilePostBody $requestBody = null)
    {
        $this->body = $requestBody;
    }
    use \Jane\Component\OpenApi3\Tests\Expected\MultipartNestedObject\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'POST';
    }
    public function getUri(): string
    {
        return '/File';
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer): array
    {
        if ($this->body instanceof \Jane\Component\OpenApi3\Tests\Expected\MultipartNestedObject\Model\FilePostBody) {
            return $this->getMultipartEncodedBody($serializer, ['fichier' => ['filename' => 'fichier']]);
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
     * @throws \Jane\Component\OpenApi3\Tests\Expected\MultipartNestedObject\Exception\BadResponseException
     *
     * @return string
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if ($contentType !== null && (200 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            try {
                $decodedBody = json_decode($body, false, 512, JSON_THROW_ON_ERROR);
                return $decodedBody;
            } catch (\JsonException $jsonException) {
                throw new \Jane\Component\JsonSchemaRuntime\Exception\MalformedJsonException('Malformed JSON response body.', 0, $jsonException);
            }
        }
        throw new \Jane\Component\OpenApi3\Tests\Expected\MultipartNestedObject\Exception\BadResponseException($status, $body, $response);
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