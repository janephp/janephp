<?php

namespace Jane\Component\OpenApi3\Tests\ExpectedIssue793\Endpoint;

class UploadFile extends \Jane\Component\OpenApi3\Tests\ExpectedIssue793\Runtime\Client\BaseEndpoint implements \Jane\Component\OpenApi3\Tests\ExpectedIssue793\Runtime\Client\Endpoint
{
    /**
     * Upload file
     * @param null|\Jane\Component\OpenApi3\Tests\ExpectedIssue793\Model\FilePostBody $requestBody
     */
    public function __construct(?\Jane\Component\OpenApi3\Tests\ExpectedIssue793\Model\FilePostBody $requestBody = null)
    {
        $this->body = $requestBody;
    }
    use \Jane\Component\OpenApi3\Tests\ExpectedIssue793\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'POST';
    }
    public function getUri(): string
    {
        return '/file';
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer): array
    {
        if ($this->body instanceof \Jane\Component\OpenApi3\Tests\ExpectedIssue793\Model\FilePostBody) {
            return $this->getMultipartEncodedBody($serializer, ['file' => ['filename' => 'file'], 'fileNullable' => ['filename' => 'fileNullable']]);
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
     * @throws \Jane\Component\OpenApi3\Tests\ExpectedIssue793\Exception\BadResponseException
     *
     * @return \Jane\Component\OpenApi3\Tests\ExpectedIssue793\Model\FilePostResponse200
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if ($contentType !== null && (200 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            return $this->deserializeResponse($serializer, $body, 'Jane\Component\OpenApi3\Tests\ExpectedIssue793\Model\FilePostResponse200', 'json');
        }
        throw new \Jane\Component\OpenApi3\Tests\ExpectedIssue793\Exception\BadResponseException($status, $body, $response);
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