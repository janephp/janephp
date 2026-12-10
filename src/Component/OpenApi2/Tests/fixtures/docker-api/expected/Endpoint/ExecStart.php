<?php

namespace Docker\Api\Endpoint;

class ExecStart extends \Docker\Api\Runtime\Client\BaseEndpoint implements \Docker\Api\Runtime\Client\Endpoint
{
    protected $id;
    /**
     * Start an exec instance
     *
     * Starts a previously set up exec instance. If detach is true, this endpoint
     * returns immediately after starting the command. Otherwise, it sets up an
     * interactive session with the command.
     *
     * @param string $id Exec instance ID
     * @param \Docker\Api\Model\ExecIdStartPostBody|null $execStartConfig
     */
    public function __construct(string $id, ?\Docker\Api\Model\ExecIdStartPostBody $execStartConfig = null)
    {
        $this->id = $id;
        $this->body = $execStartConfig;
    }
    use \Docker\Api\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'POST';
    }
    public function getUri(): string
    {
        return str_replace(['{id}'], [rawurlencode($this->id)], '/v1.41/exec/{id}/start');
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer): array
    {
        return $this->getSerializedObjectBody($serializer);
    }
    public function getExtraHeaders(): array
    {
        return ['Accept' => ['application/vnd.docker.raw-stream']];
    }
    /**
     * {@inheritdoc}
     *
     * @throws \Docker\Api\Exception\ExecStartNotFoundException
     * @throws \Docker\Api\Exception\ExecStartConflictException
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
        if (404 === $status) {
            if ('' !== $body && stripos(strtolower((string) $contentType), 'json') !== false) {
                throw new \Docker\Api\Exception\ExecStartNotFoundException($this->deserializeResponse($serializer, $body, 'Docker\Api\Model\ErrorResponse', 'json'), $response);
            }
            throw new \Docker\Api\Exception\ExecStartNotFoundException(null, $response);
        }
        if (409 === $status) {
            if ('' !== $body && stripos(strtolower((string) $contentType), 'json') !== false) {
                throw new \Docker\Api\Exception\ExecStartConflictException($this->deserializeResponse($serializer, $body, 'Docker\Api\Model\ErrorResponse', 'json'), $response);
            }
            throw new \Docker\Api\Exception\ExecStartConflictException(null, $response);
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