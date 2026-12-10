<?php

namespace PicturePark\API\Endpoint;

class TransferPartialImport extends \PicturePark\API\Runtime\Client\BaseEndpoint implements \PicturePark\API\Runtime\Client\Endpoint
{
    protected $id;
    /**
     * Import transfer partially
     *
     * This triggers the import of selected items in a Transfer, creating contents. All imported items will be enqueued for rendering.
     * Wait for completion on the Business process ID that is returned to wait for import completion.
     * Transfer will transition to state ImportDone if no files of the transfer remain for import.
     * Transfer will transition to state TransferReady if any files of the transfer remain for import.
     * @param string $id ID of transfer.
     * @param \PicturePark\API\Model\ImportTransferPartialRequest $requestBody
     */
    public function __construct(string $id, \PicturePark\API\Model\ImportTransferPartialRequest $requestBody)
    {
        $this->id = $id;
        $this->body = $requestBody;
    }
    use \PicturePark\API\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'POST';
    }
    public function getUri(): string
    {
        return str_replace(['{id}'], [rawurlencode($this->id)], '/v1/Transfers/{id}/partialImport');
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer): array
    {
        if ($this->body instanceof \PicturePark\API\Model\ImportTransferPartialRequest) {
            return [['Content-Type' => ['application/json']], \PicturePark\API\Runtime\Client\JsonPayload::encode($serializer, $this->body)];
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
     * @throws \PicturePark\API\Exception\TransferPartialImportBadRequestException
     * @throws \PicturePark\API\Exception\TransferPartialImportUnauthorizedException
     * @throws \PicturePark\API\Exception\TransferPartialImportNotFoundException
     * @throws \PicturePark\API\Exception\TransferPartialImportMethodNotAllowedException
     * @throws \PicturePark\API\Exception\TransferPartialImportConflictException
     * @throws \PicturePark\API\Exception\TransferPartialImportTooManyRequestsException
     * @throws \PicturePark\API\Exception\TransferPartialImportInternalServerErrorException
     * @throws \PicturePark\API\Exception\BadResponseException
     *
     * @return \PicturePark\API\Model\Transfer
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if ($contentType !== null && (200 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            return $this->deserializeResponse($serializer, $body, 'PicturePark\API\Model\Transfer', 'json');
        }
        if ($contentType !== null && (400 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \PicturePark\API\Exception\TransferPartialImportBadRequestException($this->deserializeResponse($serializer, $body, 'PicturePark\API\Model\PictureparkValidationException', 'json'), $response);
        }
        if (401 === $status) {
            throw new \PicturePark\API\Exception\TransferPartialImportUnauthorizedException($response);
        }
        if ($contentType !== null && (404 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \PicturePark\API\Exception\TransferPartialImportNotFoundException($this->deserializeResponse($serializer, $body, 'PicturePark\API\Model\PictureparkNotFoundException', 'json'), $response);
        }
        if (405 === $status) {
            throw new \PicturePark\API\Exception\TransferPartialImportMethodNotAllowedException($response);
        }
        if ($contentType !== null && (409 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \PicturePark\API\Exception\TransferPartialImportConflictException($this->deserializeResponse($serializer, $body, 'PicturePark\API\Model\PictureparkConflictException', 'json'), $response);
        }
        if (429 === $status) {
            throw new \PicturePark\API\Exception\TransferPartialImportTooManyRequestsException($response);
        }
        if ($contentType !== null && (500 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \PicturePark\API\Exception\TransferPartialImportInternalServerErrorException($this->deserializeResponse($serializer, $body, 'PicturePark\API\Model\PictureparkException', 'json'), $response);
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