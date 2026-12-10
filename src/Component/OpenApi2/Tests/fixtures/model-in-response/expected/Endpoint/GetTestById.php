<?php

namespace Jane\Component\OpenApi2\Tests\Expected\ModelInResponse\Endpoint;

class GetTestById extends \Jane\Component\OpenApi2\Tests\Expected\ModelInResponse\Runtime\Client\BaseEndpoint implements \Jane\Component\OpenApi2\Tests\Expected\ModelInResponse\Runtime\Client\Endpoint
{
    protected $id;
    /**
     * @param int $id id
     */
    public function __construct(int $id)
    {
        $this->id = $id;
    }
    use \Jane\Component\OpenApi2\Tests\Expected\ModelInResponse\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'GET';
    }
    public function getUri(): string
    {
        return str_replace(['{id}'], [rawurlencode((string) $this->id)], '/test/{id}');
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer): array
    {
        return [[], null];
    }
    /**
     * {@inheritdoc}
     *
     * @throws \Jane\Component\OpenApi2\Tests\Expected\ModelInResponse\Exception\GetTestByIdBadRequestException
     * @throws \Jane\Component\OpenApi2\Tests\Expected\ModelInResponse\Exception\GetTestByIdNotFoundException
     * @throws \Jane\Component\OpenApi2\Tests\Expected\ModelInResponse\Exception\BadResponseException
     *
     * @return \Jane\Component\OpenApi2\Tests\Expected\ModelInResponse\Model\TestIdGetResponse200
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if (200 === $status) {
            return $this->deserializeResponse($serializer, $body, 'Jane\Component\OpenApi2\Tests\Expected\ModelInResponse\Model\TestIdGetResponse200', 'json');
        }
        if (400 === $status) {
            throw new \Jane\Component\OpenApi2\Tests\Expected\ModelInResponse\Exception\GetTestByIdBadRequestException($this->deserializeResponse($serializer, $body, 'Jane\Component\OpenApi2\Tests\Expected\ModelInResponse\Model\Error', 'json'), $response);
        }
        if (404 === $status) {
            throw new \Jane\Component\OpenApi2\Tests\Expected\ModelInResponse\Exception\GetTestByIdNotFoundException($this->deserializeResponse($serializer, $body, 'Jane\Component\OpenApi2\Tests\Expected\ModelInResponse\Model\Error', 'json'), $response);
        }
        throw new \Jane\Component\OpenApi2\Tests\Expected\ModelInResponse\Exception\BadResponseException($status, $body, $response);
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
        return \Jane\Component\OpenApi2\Tests\Expected\ModelInResponse\Model\TestIdGetResponse200::class;
    }
}