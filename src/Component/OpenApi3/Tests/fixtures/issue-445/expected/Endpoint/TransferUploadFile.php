<?php

namespace PicturePark\API\Endpoint;

class TransferUploadFile extends \PicturePark\API\Runtime\Client\BaseEndpoint implements \PicturePark\API\Runtime\Client\Endpoint
{
    protected $transferId;
    protected $requestId;
    /**
     * Upload file
     *
     * Uploads the specified chunk data.
     * Use `Content-Type: application/octet-stream` for uploading chunked data.
     * The chunk data should be contained in the body of your request.
     * To upload a file, split it into chunks of reasonable size (accepted range is 1MB-100MB). The last chunk may be smaller than 1MB.
     * @param string $transferId ID of transfer.
     * @param string $requestId Identifier of file.
     * @param null|string|resource $requestBody
     * @param array{
     *    "ChunkNumber": int, //Information about chunk.
     *    "CurrentChunkSize": int, //Information about chunk.
     *    "TotalSize": int, //Information about chunk.
     *    "TotalChunks": int, //Information about chunk.
     * } $queryParameters
     */
    public function __construct(string $transferId, string $requestId, $requestBody, array $queryParameters)
    {
        $this->transferId = $transferId;
        $this->requestId = $requestId;
        $this->body = $requestBody;
        $this->queryParameters = $queryParameters;
    }
    use \PicturePark\API\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'POST';
    }
    public function getUri(): string
    {
        return str_replace(['{transferId}', '{requestId}'], [rawurlencode($this->transferId), rawurlencode($this->requestId)], '/v1/Transfers/{transferId}/files/{requestId}/upload');
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer): array
    {
        if (is_string($this->body) or is_resource($this->body)) {
            return $this->getRawBody('application/octet-stream', $serializer);
        }
        return [[], null];
    }
    public function getExtraHeaders(): array
    {
        return ['Accept' => ['application/json']];
    }
    protected function getQueryOptionsResolver(): \Symfony\Component\OptionsResolver\OptionsResolver
    {
        $optionsResolver = parent::getQueryOptionsResolver();
        $optionsResolver->setDefined(['ChunkNumber', 'CurrentChunkSize', 'TotalSize', 'TotalChunks']);
        $optionsResolver->setRequired(['ChunkNumber', 'CurrentChunkSize', 'TotalSize', 'TotalChunks']);
        $optionsResolver->setDefaults([]);
        $optionsResolver->addAllowedTypes('ChunkNumber', ['int']);
        $optionsResolver->addAllowedTypes('CurrentChunkSize', ['int']);
        $optionsResolver->addAllowedTypes('TotalSize', ['int']);
        $optionsResolver->addAllowedTypes('TotalChunks', ['int']);
        return $optionsResolver;
    }
    /**
     * {@inheritdoc}
     *
     * @throws \PicturePark\API\Exception\TransferUploadFileBadRequestException
     * @throws \PicturePark\API\Exception\TransferUploadFileUnauthorizedException
     * @throws \PicturePark\API\Exception\TransferUploadFileNotFoundException
     * @throws \PicturePark\API\Exception\TransferUploadFileMethodNotAllowedException
     * @throws \PicturePark\API\Exception\TransferUploadFileConflictException
     * @throws \PicturePark\API\Exception\TransferUploadFileTooManyRequestsException
     * @throws \PicturePark\API\Exception\TransferUploadFileInternalServerErrorException
     * @throws \PicturePark\API\Exception\BadResponseException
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
        if ($contentType !== null && (400 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \PicturePark\API\Exception\TransferUploadFileBadRequestException($this->deserializeResponse($serializer, $body, 'PicturePark\API\Model\PictureparkValidationException', 'json'), $response);
        }
        if (401 === $status) {
            throw new \PicturePark\API\Exception\TransferUploadFileUnauthorizedException($response);
        }
        if ($contentType !== null && (404 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \PicturePark\API\Exception\TransferUploadFileNotFoundException($this->deserializeResponse($serializer, $body, 'PicturePark\API\Model\PictureparkNotFoundException', 'json'), $response);
        }
        if (405 === $status) {
            throw new \PicturePark\API\Exception\TransferUploadFileMethodNotAllowedException($response);
        }
        if ($contentType !== null && (409 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \PicturePark\API\Exception\TransferUploadFileConflictException($this->deserializeResponse($serializer, $body, 'PicturePark\API\Model\PictureparkConflictException', 'json'), $response);
        }
        if (429 === $status) {
            throw new \PicturePark\API\Exception\TransferUploadFileTooManyRequestsException($response);
        }
        if ($contentType !== null && (500 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \PicturePark\API\Exception\TransferUploadFileInternalServerErrorException($this->deserializeResponse($serializer, $body, 'PicturePark\API\Model\PictureparkException', 'json'), $response);
        }
        throw new \PicturePark\API\Exception\BadResponseException($status, $body, $response);
    }
    public function getAuthenticationScopes(): array
    {
        return [['Bearer']];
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