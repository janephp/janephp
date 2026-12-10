<?php

namespace Docker\Api\Endpoint;

class PutContainerArchive extends \Docker\Api\Runtime\Client\BaseEndpoint implements \Docker\Api\Runtime\Client\Endpoint
{
    protected $id;
    /**
    * Extract an archive of files or folders to a directory in a container
    *
    * Upload a tar archive to be extracted to a path in the filesystem of container id.
    * @param string $id ID or name of the container
    * @param string|resource $inputStream The input stream must be a tar archive compressed with one of the
    following algorithms: `identity` (no compression), `gzip`, `bzip2`,
    or `xz`.
    * @param array{
    *    "path": string, //Path to a directory in the container to extract the archive’s contents into.
    *    "noOverwriteDirNonDir"?: string, //If `1`, `true`, or `True` then it will be an error if unpacking the
    *                                     //given content would cause an existing directory to be replaced with
    *                                     //a non-directory and vice versa.
    *    "copyUIDGID"?: string, //If `1`, `true`, then it will copy UID/GID maps to the dest file or
    *                           //dir
    * } $queryParameters
    */
    public function __construct(string $id, $inputStream, array $queryParameters)
    {
        $this->id = $id;
        $this->body = $inputStream;
        $this->queryParameters = $queryParameters;
    }
    use \Docker\Api\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'PUT';
    }
    public function getUri(): string
    {
        return str_replace(['{id}'], [rawurlencode($this->id)], '/v1.41/containers/{id}/archive');
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer): array
    {
        return $this->getRawBody('application/x-tar');
    }
    public function getExtraHeaders(): array
    {
        return ['Accept' => ['application/json', 'text/plain']];
    }
    protected function getQueryOptionsResolver(): \Symfony\Component\OptionsResolver\OptionsResolver
    {
        $optionsResolver = parent::getQueryOptionsResolver();
        $optionsResolver->setDefined(['path', 'noOverwriteDirNonDir', 'copyUIDGID']);
        $optionsResolver->setRequired(['path']);
        $optionsResolver->setDefaults([]);
        $optionsResolver->addAllowedTypes('path', ['string']);
        $optionsResolver->addAllowedTypes('noOverwriteDirNonDir', ['string']);
        $optionsResolver->addAllowedTypes('copyUIDGID', ['string']);
        return $optionsResolver;
    }
    /**
     * {@inheritdoc}
     *
     * @throws \Docker\Api\Exception\PutContainerArchiveBadRequestException
     * @throws \Docker\Api\Exception\PutContainerArchiveForbiddenException
     * @throws \Docker\Api\Exception\PutContainerArchiveNotFoundException
     * @throws \Docker\Api\Exception\PutContainerArchiveInternalServerErrorException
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
            if ('' !== $body && stripos(strtolower((string) $contentType), 'application/json') !== false) {
                throw new \Docker\Api\Exception\PutContainerArchiveBadRequestException($this->deserializeResponse($serializer, $body, 'Docker\Api\Model\ErrorResponse', 'json'), $response);
            }
            throw new \Docker\Api\Exception\PutContainerArchiveBadRequestException(null, $response);
        }
        if (403 === $status) {
            if ('' !== $body && stripos(strtolower((string) $contentType), 'application/json') !== false) {
                throw new \Docker\Api\Exception\PutContainerArchiveForbiddenException($this->deserializeResponse($serializer, $body, 'Docker\Api\Model\ErrorResponse', 'json'), $response);
            }
            throw new \Docker\Api\Exception\PutContainerArchiveForbiddenException(null, $response);
        }
        if (404 === $status) {
            if ('' !== $body && stripos(strtolower((string) $contentType), 'application/json') !== false) {
                throw new \Docker\Api\Exception\PutContainerArchiveNotFoundException($this->deserializeResponse($serializer, $body, 'Docker\Api\Model\ErrorResponse', 'json'), $response);
            }
            throw new \Docker\Api\Exception\PutContainerArchiveNotFoundException(null, $response);
        }
        if (500 === $status) {
            if ('' !== $body && stripos(strtolower((string) $contentType), 'application/json') !== false) {
                throw new \Docker\Api\Exception\PutContainerArchiveInternalServerErrorException($this->deserializeResponse($serializer, $body, 'Docker\Api\Model\ErrorResponse', 'json'), $response);
            }
            throw new \Docker\Api\Exception\PutContainerArchiveInternalServerErrorException(null, $response);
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