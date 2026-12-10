<?php

namespace PicturePark\API\Endpoint;

class DocumentHistoryGetVersion extends \PicturePark\API\Runtime\Client\BaseEndpoint implements \PicturePark\API\Runtime\Client\Endpoint
{
    protected $documentType;
    protected $documentId;
    protected $documentVersion;
    /**
     * Get version
     *
     * Gets a specific version of a document.
     * @param string $documentType The type of the document (e.g. Content).
     * @param string $documentId The ID of the document (e.g. contentId).
     * @param int $documentVersion The version of the document.
     */
    public function __construct(string $documentType, string $documentId, int $documentVersion)
    {
        $this->documentType = $documentType;
        $this->documentId = $documentId;
        $this->documentVersion = $documentVersion;
    }
    use \PicturePark\API\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'GET';
    }
    public function getUri(): string
    {
        return str_replace(['{documentType}', '{documentId}', '{documentVersion}'], [rawurlencode($this->documentType), rawurlencode($this->documentId), rawurlencode((string) $this->documentVersion)], '/v1/history/{documentType}/{documentId}/{documentVersion}');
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
     * @throws \PicturePark\API\Exception\DocumentHistoryGetVersionBadRequestException
     * @throws \PicturePark\API\Exception\DocumentHistoryGetVersionUnauthorizedException
     * @throws \PicturePark\API\Exception\DocumentHistoryGetVersionNotFoundException
     * @throws \PicturePark\API\Exception\DocumentHistoryGetVersionMethodNotAllowedException
     * @throws \PicturePark\API\Exception\DocumentHistoryGetVersionConflictException
     * @throws \PicturePark\API\Exception\DocumentHistoryGetVersionTooManyRequestsException
     * @throws \PicturePark\API\Exception\DocumentHistoryGetVersionInternalServerErrorException
     * @throws \PicturePark\API\Exception\BadResponseException
     *
     * @return \PicturePark\API\Model\DocumentHistory
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if ($contentType !== null && (200 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            return $this->deserializeResponse($serializer, $body, 'PicturePark\API\Model\DocumentHistory', 'json');
        }
        if ($contentType !== null && (400 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \PicturePark\API\Exception\DocumentHistoryGetVersionBadRequestException($this->deserializeResponse($serializer, $body, 'PicturePark\API\Model\PictureparkValidationException', 'json'), $response);
        }
        if (401 === $status) {
            throw new \PicturePark\API\Exception\DocumentHistoryGetVersionUnauthorizedException($response);
        }
        if ($contentType !== null && (404 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \PicturePark\API\Exception\DocumentHistoryGetVersionNotFoundException($this->deserializeResponse($serializer, $body, 'PicturePark\API\Model\PictureparkNotFoundException', 'json'), $response);
        }
        if (405 === $status) {
            throw new \PicturePark\API\Exception\DocumentHistoryGetVersionMethodNotAllowedException($response);
        }
        if ($contentType !== null && (409 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \PicturePark\API\Exception\DocumentHistoryGetVersionConflictException($this->deserializeResponse($serializer, $body, 'PicturePark\API\Model\PictureparkConflictException', 'json'), $response);
        }
        if (429 === $status) {
            throw new \PicturePark\API\Exception\DocumentHistoryGetVersionTooManyRequestsException($response);
        }
        if ($contentType !== null && (500 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \PicturePark\API\Exception\DocumentHistoryGetVersionInternalServerErrorException($this->deserializeResponse($serializer, $body, 'PicturePark\API\Model\PictureparkException', 'json'), $response);
        }
        throw new \PicturePark\API\Exception\BadResponseException($status, $body, $response);
    }
    public function getAuthenticationScopes(): array
    {
        return [['Bearer']];
    }
    public function getFetchMode(): string
    {
        return \Jane\Component\OpenApiRuntime\Client\FetchMode::Lazy->value;
    }
    public function getTargetClass(): ?string
    {
        return \PicturePark\API\Model\DocumentHistory::class;
    }
}