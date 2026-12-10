<?php

namespace Jane\Component\OpenApi31\Tests\ExpectedIssue1036\Endpoint;

class UploadDocument extends \Jane\Component\OpenApi31\Tests\ExpectedIssue1036\Runtime\Client\BaseEndpoint implements \Jane\Component\OpenApi31\Tests\ExpectedIssue1036\Runtime\Client\Endpoint
{
    /**
     * Upload a document
     * @param \Jane\Component\OpenApi31\Tests\ExpectedIssue1036\Model\DocumentUpload $requestBody
     */
    public function __construct(\Jane\Component\OpenApi31\Tests\ExpectedIssue1036\Model\DocumentUpload $requestBody)
    {
        $this->body = $requestBody;
    }
    use \Jane\Component\OpenApi31\Tests\ExpectedIssue1036\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'POST';
    }
    public function getUri(): string
    {
        return '/documents';
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer): array
    {
        if ($this->body instanceof \Jane\Component\OpenApi31\Tests\ExpectedIssue1036\Model\DocumentUpload) {
            return $this->getMultipartEncodedBody($serializer, ['file' => ['filename' => 'file', 'headers' => ['Content-Type' => 'application/pdf']], 'preview' => ['filename' => 'preview']]);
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
     * @throws \Jane\Component\OpenApi31\Tests\ExpectedIssue1036\Exception\BadResponseException
     *
     * @return \Jane\Component\OpenApi31\Tests\ExpectedIssue1036\Model\Document
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if ($contentType !== null && (201 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            return $this->deserializeResponse($serializer, $body, 'Jane\Component\OpenApi31\Tests\ExpectedIssue1036\Model\Document', 'json');
        }
        throw new \Jane\Component\OpenApi31\Tests\ExpectedIssue1036\Exception\BadResponseException($status, $body, $response);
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