<?php

namespace Jane\OpenApi2\Tests\Expected\WhitelistedPaths\Endpoint;

class CreateProject extends \Jane\OpenApi2\Tests\Expected\WhitelistedPaths\Runtime\Client\BaseEndpoint implements \Jane\OpenApi2\Tests\Expected\WhitelistedPaths\Runtime\Client\Endpoint
{
    /**
     * Create a project
     *
     * Creates a new project object. Returns a project object and a 201 Created response code if the call succeeded.
     * @param \Jane\OpenApi2\Tests\Expected\WhitelistedPaths\Model\ProjectsPostBody $payload json payload
     */
    public function __construct(\Jane\OpenApi2\Tests\Expected\WhitelistedPaths\Model\ProjectsPostBody $payload)
    {
        $this->body = $payload;
    }
    use \Jane\OpenApi2\Tests\Expected\WhitelistedPaths\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'POST';
    }
    public function getUri(): string
    {
        return '/projects';
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer): array
    {
        return $this->getSerializedObjectBody($serializer);
    }
    /**
     * {@inheritdoc}
     *
     * @throws \Jane\OpenApi2\Tests\Expected\WhitelistedPaths\Exception\CreateProjectDefaultException
     *
     * @return \Jane\OpenApi2\Tests\Expected\WhitelistedPaths\Model\Project|\Jane\OpenApi2\Tests\Expected\WhitelistedPaths\Model\Error
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if (201 === $status) {
            return $this->deserializeResponse($serializer, $body, 'Jane\OpenApi2\Tests\Expected\WhitelistedPaths\Model\Project', 'json');
        }
        if ($status >= 200 && $status < 300) {
            return $this->deserializeResponse($serializer, $body, 'Jane\OpenApi2\Tests\Expected\WhitelistedPaths\Model\Error', 'json');
        } else {
            if ('' !== $body && stripos(strtolower((string) $contentType), 'json') !== false) {
                throw new \Jane\OpenApi2\Tests\Expected\WhitelistedPaths\Exception\CreateProjectDefaultException($this->deserializeResponse($serializer, $body, 'Jane\OpenApi2\Tests\Expected\WhitelistedPaths\Model\Error', 'json'), $response);
            }
            throw new \Jane\OpenApi2\Tests\Expected\WhitelistedPaths\Exception\CreateProjectDefaultException(null, $response);
        }
    }
    public function getAuthenticationScopes(): array
    {
        return [['BearerAuth', 'AccountAuth']];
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