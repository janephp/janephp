<?php

namespace Docker\Api\Endpoint;

class SystemAuth extends \Docker\Api\Runtime\Client\BaseEndpoint implements \Docker\Api\Runtime\Client\Endpoint
{
    /**
     * Check auth configuration
     *
     * Validate credentials for a registry and, if available, get an identity
     * token for accessing the registry without password.
     *
     * @param \Docker\Api\Model\AuthConfig|null $authConfig Authentication to check
     */
    public function __construct(?\Docker\Api\Model\AuthConfig $authConfig = null)
    {
        $this->body = $authConfig;
    }
    use \Docker\Api\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'POST';
    }
    public function getUri(): string
    {
        return '/v1.41/auth';
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer): array
    {
        return $this->getSerializedObjectBody($serializer);
    }
    public function getExtraHeaders(): array
    {
        return ['Accept' => ['application/json']];
    }
    /**
     * {@inheritdoc}
     *
     * @throws \Docker\Api\Exception\SystemAuthInternalServerErrorException
     * @throws \Docker\Api\Exception\BadResponseException
     *
     * @return \Docker\Api\Model\AuthPostResponse200|null
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if (200 === $status) {
            return $this->deserializeResponse($serializer, $body, 'Docker\Api\Model\AuthPostResponse200', 'json');
        }
        if (204 === $status) {
            return null;
        }
        if (500 === $status) {
            throw new \Docker\Api\Exception\SystemAuthInternalServerErrorException($this->deserializeResponse($serializer, $body, 'Docker\Api\Model\ErrorResponse', 'json'), $response);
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