<?php

namespace PicturePark\API\Endpoint;

class ContentDownload extends \PicturePark\API\Runtime\Client\BaseEndpoint implements \PicturePark\API\Runtime\Client\Endpoint
{
    protected $contentId;
    protected $outputFormatId;
    protected $accept;
    /**
     * Download content
     *
     * Download a single content in a specific output format. To resize images on download specify target width &amp; height. To download only a portion of the file, specify the range parameter.
     * @param string $contentId The content ID.
     * @param string $outputFormatId The output format ID.
     * @param array{
     *    "width"?: int, //Optional width in pixels to resize image.
     *    "height"?: int, //Optional height in pixels to resize image.
     * } $queryParameters
     * @param array{
     *    "range"?: string, //The range of bytes to download (http range header): bytes={from}-{to} (e.g. bytes=0-100000).
     * } $headerParameters
     * @param array $accept Accept content header application/json|application/octet-stream
     */
    public function __construct(string $contentId, string $outputFormatId, array $queryParameters = [], array $headerParameters = [], array $accept = [])
    {
        $this->contentId = $contentId;
        $this->outputFormatId = $outputFormatId;
        $this->queryParameters = $queryParameters;
        $this->headerParameters = $headerParameters;
        $this->accept = $accept;
    }
    use \PicturePark\API\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'GET';
    }
    public function getUri(): string
    {
        return str_replace(['{contentId}', '{outputFormatId}'], [rawurlencode($this->contentId), rawurlencode($this->outputFormatId)], '/v1/Contents/downloads/{contentId}/{outputFormatId}');
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer): array
    {
        return [[], null];
    }
    public function getExtraHeaders(): array
    {
        if (empty($this->accept)) {
            return ['Accept' => 'application/json, application/octet-stream'];
        }
        return $this->accept;
    }
    protected function getQueryOptionsResolver(): \Symfony\Component\OptionsResolver\OptionsResolver
    {
        $optionsResolver = parent::getQueryOptionsResolver();
        $optionsResolver->setDefined(['width', 'height']);
        $optionsResolver->setRequired([]);
        $optionsResolver->setDefaults([]);
        $optionsResolver->addAllowedTypes('width', ['int', 'null']);
        $optionsResolver->addAllowedTypes('height', ['int', 'null']);
        return $optionsResolver;
    }
    protected function getHeadersOptionsResolver(): \Symfony\Component\OptionsResolver\OptionsResolver
    {
        $optionsResolver = parent::getHeadersOptionsResolver();
        $optionsResolver->setDefined(['range']);
        $optionsResolver->setRequired([]);
        $optionsResolver->setDefaults([]);
        $optionsResolver->addAllowedTypes('range', ['string', 'null']);
        return $optionsResolver;
    }
    /**
     * {@inheritdoc}
     *
     * @throws \PicturePark\API\Exception\ContentDownloadBadRequestException
     * @throws \PicturePark\API\Exception\ContentDownloadUnauthorizedException
     * @throws \PicturePark\API\Exception\ContentDownloadNotFoundException
     * @throws \PicturePark\API\Exception\ContentDownloadMethodNotAllowedException
     * @throws \PicturePark\API\Exception\ContentDownloadConflictException
     * @throws \PicturePark\API\Exception\ContentDownloadTooManyRequestsException
     * @throws \PicturePark\API\Exception\ContentDownloadInternalServerErrorException
     * @throws \PicturePark\API\Exception\ContentDownloadPreconditionFailedException
     * @throws \PicturePark\API\Exception\BadResponseException
     *
     * @return string
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if ($contentType !== null && (400 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \PicturePark\API\Exception\ContentDownloadBadRequestException($this->deserializeResponse($serializer, $body, 'PicturePark\API\Model\PictureparkValidationException', 'json'), $response);
        }
        if (401 === $status) {
            throw new \PicturePark\API\Exception\ContentDownloadUnauthorizedException($response);
        }
        if ($contentType !== null && (404 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \PicturePark\API\Exception\ContentDownloadNotFoundException($this->deserializeResponse($serializer, $body, 'PicturePark\API\Model\PictureparkNotFoundException', 'json'), $response);
        }
        if (405 === $status) {
            throw new \PicturePark\API\Exception\ContentDownloadMethodNotAllowedException($response);
        }
        if ($contentType !== null && (409 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \PicturePark\API\Exception\ContentDownloadConflictException($this->deserializeResponse($serializer, $body, 'PicturePark\API\Model\PictureparkConflictException', 'json'), $response);
        }
        if (429 === $status) {
            throw new \PicturePark\API\Exception\ContentDownloadTooManyRequestsException($response);
        }
        if ($contentType !== null && (500 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \PicturePark\API\Exception\ContentDownloadInternalServerErrorException($this->deserializeResponse($serializer, $body, 'PicturePark\API\Model\PictureparkException', 'json'), $response);
        }
        if ($contentType !== null && (200 === $status && stripos(strtolower($contentType), 'application/octet-stream') !== false)) {
            return $body;
        }
        if ($contentType !== null && (206 === $status && stripos(strtolower($contentType), 'application/octet-stream') !== false)) {
            return $body;
        }
        if (412 === $status) {
            throw new \PicturePark\API\Exception\ContentDownloadPreconditionFailedException($response);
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
        return null;
    }
}