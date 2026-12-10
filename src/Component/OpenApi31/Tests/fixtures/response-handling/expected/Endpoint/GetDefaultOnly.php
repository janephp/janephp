<?php

namespace Jane\Component\OpenApi31\Tests\Expected\ResponseHandling\Endpoint;

class GetDefaultOnly extends \Jane\Component\OpenApi31\Tests\Expected\ResponseHandling\Runtime\Client\BaseEndpoint implements \Jane\Component\OpenApi31\Tests\Expected\ResponseHandling\Runtime\Client\Endpoint
{
    use \Jane\Component\OpenApi31\Tests\Expected\ResponseHandling\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'GET';
    }
    public function getUri(): string
    {
        return '/default-only';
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
     * @throws \Jane\Component\OpenApi31\Tests\Expected\ResponseHandling\Exception\GetDefaultOnlyDefaultException
     * @throws \Jane\Component\OpenApi31\Tests\Expected\ResponseHandling\Exception\BadResponseException
     *
     * @return \Jane\Component\OpenApi31\Tests\Expected\ResponseHandling\Model\Pet
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if ($status >= 200 && $status < 300) {
            if (stripos(strtolower((string) $contentType), 'application/json') !== false) {
                return $this->deserializeResponse($serializer, $body, 'Jane\Component\OpenApi31\Tests\Expected\ResponseHandling\Model\Pet', 'json');
            }
        } else {
            if (stripos(strtolower((string) $contentType), 'application/json') !== false) {
                throw new \Jane\Component\OpenApi31\Tests\Expected\ResponseHandling\Exception\GetDefaultOnlyDefaultException($this->deserializeResponse($serializer, $body, 'Jane\Component\OpenApi31\Tests\Expected\ResponseHandling\Model\Pet', 'json'), $response);
            }
            throw new \Jane\Component\OpenApi31\Tests\Expected\ResponseHandling\Exception\GetDefaultOnlyDefaultException(null, $response);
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
        return \Jane\Component\OpenApi31\Tests\Expected\ResponseHandling\Model\Pet::class;
    }
}