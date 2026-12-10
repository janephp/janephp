<?php

namespace Docker\Api\Endpoint;

class NetworkCreate extends \Docker\Api\Runtime\Client\BaseEndpoint implements \Docker\Api\Runtime\Client\Endpoint
{
    /**
     * Create a network
     * @param \Docker\Api\Model\NetworksCreatePostBody $networkConfig Network configuration
     */
    public function __construct(\Docker\Api\Model\NetworksCreatePostBody $networkConfig)
    {
        $this->body = $networkConfig;
    }
    use \Docker\Api\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'POST';
    }
    public function getUri(): string
    {
        return '/v1.41/networks/create';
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
     * @throws \Docker\Api\Exception\NetworkCreateForbiddenException
     * @throws \Docker\Api\Exception\NetworkCreateNotFoundException
     * @throws \Docker\Api\Exception\NetworkCreateInternalServerErrorException
     * @throws \Docker\Api\Exception\BadResponseException
     *
     * @return \Docker\Api\Model\NetworksCreatePostResponse201
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if (201 === $status) {
            return $this->deserializeResponse($serializer, $body, 'Docker\Api\Model\NetworksCreatePostResponse201', 'json');
        }
        if (403 === $status) {
            throw new \Docker\Api\Exception\NetworkCreateForbiddenException($this->deserializeResponse($serializer, $body, 'Docker\Api\Model\ErrorResponse', 'json'), $response);
        }
        if (404 === $status) {
            throw new \Docker\Api\Exception\NetworkCreateNotFoundException($this->deserializeResponse($serializer, $body, 'Docker\Api\Model\ErrorResponse', 'json'), $response);
        }
        if (500 === $status) {
            throw new \Docker\Api\Exception\NetworkCreateInternalServerErrorException($this->deserializeResponse($serializer, $body, 'Docker\Api\Model\ErrorResponse', 'json'), $response);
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