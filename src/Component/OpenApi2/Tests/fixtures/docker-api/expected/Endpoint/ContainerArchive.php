<?php

namespace Docker\Api\Endpoint;

class ContainerArchive extends \Docker\Api\Runtime\Client\BaseEndpoint implements \Docker\Api\Runtime\Client\Endpoint
{
    protected $id;
    /**
     * Get an archive of a filesystem resource in a container
     *
     * Get a tar archive of a resource in the filesystem of container id.
     * @param string $id ID or name of the container
     * @param array{
     *    "path": string, //Resource in the container’s filesystem to archive.
     * } $queryParameters
     */
    public function __construct(string $id, array $queryParameters)
    {
        $this->id = $id;
        $this->queryParameters = $queryParameters;
    }
    use \Docker\Api\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'GET';
    }
    public function getUri(): string
    {
        return str_replace(['{id}'], [rawurlencode($this->id)], '/v1.41/containers/{id}/archive');
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer): array
    {
        return [[], null];
    }
    public function getExtraHeaders(): array
    {
        return ['Accept' => ['application/x-tar']];
    }
    protected function getQueryOptionsResolver(): \Symfony\Component\OptionsResolver\OptionsResolver
    {
        $optionsResolver = parent::getQueryOptionsResolver();
        $optionsResolver->setDefined(['path']);
        $optionsResolver->setRequired(['path']);
        $optionsResolver->setDefaults([]);
        $optionsResolver->addAllowedTypes('path', ['string']);
        return $optionsResolver;
    }
    /**
     * {@inheritdoc}
     *
     * @throws \Docker\Api\Exception\ContainerArchiveBadRequestException
     * @throws \Docker\Api\Exception\ContainerArchiveNotFoundException
     * @throws \Docker\Api\Exception\ContainerArchiveInternalServerErrorException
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
        if (400 === $status) {
            if ('' !== $body && stripos(strtolower((string) $contentType), 'json') !== false) {
                throw new \Docker\Api\Exception\ContainerArchiveBadRequestException($this->deserializeResponse($serializer, $body, 'Docker\Api\Model\ContainersIdArchiveGetResponse400', 'json'), $response);
            }
            throw new \Docker\Api\Exception\ContainerArchiveBadRequestException(null, $response);
        }
        if (404 === $status) {
            if ('' !== $body && stripos(strtolower((string) $contentType), 'json') !== false) {
                throw new \Docker\Api\Exception\ContainerArchiveNotFoundException($this->deserializeResponse($serializer, $body, 'Docker\Api\Model\ErrorResponse', 'json'), $response);
            }
            throw new \Docker\Api\Exception\ContainerArchiveNotFoundException(null, $response);
        }
        if (500 === $status) {
            if ('' !== $body && stripos(strtolower((string) $contentType), 'json') !== false) {
                throw new \Docker\Api\Exception\ContainerArchiveInternalServerErrorException($this->deserializeResponse($serializer, $body, 'Docker\Api\Model\ErrorResponse', 'json'), $response);
            }
            throw new \Docker\Api\Exception\ContainerArchiveInternalServerErrorException(null, $response);
        }
        throw new \Docker\Api\Exception\BadResponseException($status, $body, $response);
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