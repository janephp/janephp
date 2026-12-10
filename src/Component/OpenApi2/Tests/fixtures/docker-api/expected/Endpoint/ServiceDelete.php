<?php

namespace Docker\Api\Endpoint;

class ServiceDelete extends \Docker\Api\Runtime\Client\BaseEndpoint implements \Docker\Api\Runtime\Client\Endpoint
{
    protected $id;
    /**
     * Delete a service
     * @param string $id ID or name of service.
     */
    public function __construct(string $id)
    {
        $this->id = $id;
    }
    use \Docker\Api\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'DELETE';
    }
    public function getUri(): string
    {
        return str_replace(['{id}'], [rawurlencode($this->id)], '/v1.41/services/{id}');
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
     * @throws \Docker\Api\Exception\ServiceDeleteNotFoundException
     * @throws \Docker\Api\Exception\ServiceDeleteInternalServerErrorException
     * @throws \Docker\Api\Exception\ServiceDeleteServiceUnavailableException
     * @throws \Docker\Api\Exception\BadResponseException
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
        if (404 === $status) {
            if ('' !== $body && stripos(strtolower((string) $contentType), 'application/json') !== false) {
                throw new \Docker\Api\Exception\ServiceDeleteNotFoundException($this->deserializeResponse($serializer, $body, 'Docker\Api\Model\ErrorResponse', 'json'), $response);
            }
            throw new \Docker\Api\Exception\ServiceDeleteNotFoundException(null, $response);
        }
        if (500 === $status) {
            if ('' !== $body && stripos(strtolower((string) $contentType), 'application/json') !== false) {
                throw new \Docker\Api\Exception\ServiceDeleteInternalServerErrorException($this->deserializeResponse($serializer, $body, 'Docker\Api\Model\ErrorResponse', 'json'), $response);
            }
            throw new \Docker\Api\Exception\ServiceDeleteInternalServerErrorException(null, $response);
        }
        if (503 === $status) {
            if ('' !== $body && stripos(strtolower((string) $contentType), 'application/json') !== false) {
                throw new \Docker\Api\Exception\ServiceDeleteServiceUnavailableException($this->deserializeResponse($serializer, $body, 'Docker\Api\Model\ErrorResponse', 'json'), $response);
            }
            throw new \Docker\Api\Exception\ServiceDeleteServiceUnavailableException(null, $response);
        }
        throw new \Docker\Api\Exception\BadResponseException($status, $body, $response);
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