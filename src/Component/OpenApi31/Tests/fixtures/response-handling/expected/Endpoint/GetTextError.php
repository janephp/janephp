<?php

namespace Jane\Component\OpenApi31\Tests\Expected\ResponseHandling\Endpoint;

class GetTextError extends \Jane\Component\OpenApi31\Tests\Expected\ResponseHandling\Runtime\Client\BaseEndpoint implements \Jane\Component\OpenApi31\Tests\Expected\ResponseHandling\Runtime\Client\Endpoint
{
    protected $accept;
    /**
     * @param array $accept Accept content header application/json|text/plain|application/xml
     */
    public function __construct(array $accept = [])
    {
        $this->accept = $accept;
    }
    use \Jane\Component\OpenApi31\Tests\Expected\ResponseHandling\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'GET';
    }
    public function getUri(): string
    {
        return '/text-error';
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer): array
    {
        return [[], null];
    }
    public function getExtraHeaders(): array
    {
        if (empty($this->accept)) {
            return ['Accept' => 'application/json, text/plain, application/xml'];
        }
        return $this->accept;
    }
    /**
     * {@inheritdoc}
     *
     * @throws \Jane\Component\OpenApi31\Tests\Expected\ResponseHandling\Exception\GetTextErrorBadRequestException
     * @throws \Jane\Component\OpenApi31\Tests\Expected\ResponseHandling\Exception\GetTextErrorUnprocessableEntityException
     * @throws \Jane\Component\OpenApi31\Tests\Expected\ResponseHandling\Exception\BadResponseException
     *
     * @return \Jane\Component\OpenApi31\Tests\Expected\ResponseHandling\Model\Pet
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if ($contentType !== null && (200 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            return $this->deserializeResponse($serializer, $body, 'Jane\Component\OpenApi31\Tests\Expected\ResponseHandling\Model\Pet', 'json');
        }
        if ($contentType !== null && (400 === $status && stripos(strtolower($contentType), 'text/plain') !== false)) {
            throw new \Jane\Component\OpenApi31\Tests\Expected\ResponseHandling\Exception\GetTextErrorBadRequestException($body, $response);
        }
        if (422 === $status) {
            if (stripos(strtolower((string) $contentType), 'application/json') !== false) {
                throw new \Jane\Component\OpenApi31\Tests\Expected\ResponseHandling\Exception\GetTextErrorUnprocessableEntityException($this->deserializeResponse($serializer, $body, 'Jane\Component\OpenApi31\Tests\Expected\ResponseHandling\Model\Error', 'json'), $response);
            }
            if (stripos(strtolower((string) $contentType), 'application/xml') !== false) {
                throw new \Jane\Component\OpenApi31\Tests\Expected\ResponseHandling\Exception\GetTextErrorUnprocessableEntityException(null, $response);
            }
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