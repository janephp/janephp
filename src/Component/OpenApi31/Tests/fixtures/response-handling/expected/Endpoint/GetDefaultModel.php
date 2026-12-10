<?php

namespace Jane\Component\OpenApi31\Tests\Expected\ResponseHandling\Endpoint;

class GetDefaultModel extends \Jane\Component\OpenApi31\Tests\Expected\ResponseHandling\Runtime\Client\BaseEndpoint implements \Jane\Component\OpenApi31\Tests\Expected\ResponseHandling\Runtime\Client\Endpoint
{
    use \Jane\Component\OpenApi31\Tests\Expected\ResponseHandling\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'GET';
    }
    public function getUri(): string
    {
        return '/default-model';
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
     * @throws \Jane\Component\OpenApi31\Tests\Expected\ResponseHandling\Exception\GetDefaultModelDefaultException
     * @throws \Jane\Component\OpenApi31\Tests\Expected\ResponseHandling\Exception\BadResponseException
     *
     * @return \Jane\Component\OpenApi31\Tests\Expected\ResponseHandling\Model\Pet|\Jane\Component\OpenApi31\Tests\Expected\ResponseHandling\Model\Error
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if ($contentType !== null && (200 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            return $this->deserializeResponse($serializer, $body, 'Jane\Component\OpenApi31\Tests\Expected\ResponseHandling\Model\Pet', 'json');
        }
        if ($status >= 200 && $status < 300) {
            if (stripos(strtolower((string) $contentType), 'application/json') !== false) {
                return $this->deserializeResponse($serializer, $body, 'Jane\Component\OpenApi31\Tests\Expected\ResponseHandling\Model\Error', 'json');
            }
        } else {
            if (stripos(strtolower((string) $contentType), 'application/json') !== false) {
                throw new \Jane\Component\OpenApi31\Tests\Expected\ResponseHandling\Exception\GetDefaultModelDefaultException($this->deserializeResponse($serializer, $body, 'Jane\Component\OpenApi31\Tests\Expected\ResponseHandling\Model\Error', 'json'), $response);
            }
            throw new \Jane\Component\OpenApi31\Tests\Expected\ResponseHandling\Exception\GetDefaultModelDefaultException(null, $response);
        }
        throw new \Jane\Component\OpenApi31\Tests\Expected\ResponseHandling\Exception\BadResponseException($status, $body, $response);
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
        return null;
    }
}