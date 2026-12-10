<?php

namespace Docker\Api\Endpoint;

class ServiceUpdate extends \Docker\Api\Runtime\Client\BaseEndpoint implements \Docker\Api\Runtime\Client\Endpoint
{
    protected $id;
    /**
     * Update a service
     * @param string $id ID or name of service.
     * @param \Docker\Api\Model\ServicesIdUpdatePostBody $body
     * @param array{
     *    "version": int, //The version number of the service object being updated. This is
     *                    //required to avoid conflicting writes.
     *                    //This version number should be the value as currently set on the
     *                    //service *before* the update. You can find the current version by
     *                    //calling `GET /services/{id}`
     *    "registryAuthFrom"?: string, //If the `X-Registry-Auth` header is not specified, this parameter
     *                                 //indicates where to find registry authorization credentials.
     *    "rollback"?: string, //Set to this parameter to `previous` to cause a server-side rollback
     *                         //to the previous service spec. The supplied spec will be ignored in
     *                         //this case.
     * } $queryParameters
     * @param array{
     *    "X-Registry-Auth"?: string, //A base64url-encoded auth configuration for pulling from private
     *                                //registries.
     *                                //
     *                                //Refer to the [authentication section](#section/Authentication) for
     *                                //details.
     * } $headerParameters
     */
    public function __construct(string $id, \Docker\Api\Model\ServicesIdUpdatePostBody $body, array $queryParameters, array $headerParameters = [])
    {
        $this->id = $id;
        $this->body = $body;
        $this->queryParameters = $queryParameters;
        $this->headerParameters = $headerParameters;
    }
    use \Docker\Api\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'POST';
    }
    public function getUri(): string
    {
        return str_replace(['{id}'], [rawurlencode($this->id)], '/v1.41/services/{id}/update');
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer): array
    {
        return $this->getSerializedObjectBody($serializer);
    }
    public function getExtraHeaders(): array
    {
        return ['Accept' => ['application/json']];
    }
    protected function getQueryOptionsResolver(): \Symfony\Component\OptionsResolver\OptionsResolver
    {
        $optionsResolver = parent::getQueryOptionsResolver();
        $optionsResolver->setDefined(['version', 'registryAuthFrom', 'rollback']);
        $optionsResolver->setRequired(['version']);
        $optionsResolver->setDefaults(['registryAuthFrom' => 'spec']);
        $optionsResolver->addAllowedTypes('version', ['int']);
        $optionsResolver->addAllowedTypes('registryAuthFrom', ['string']);
        $optionsResolver->addAllowedTypes('rollback', ['string']);
        return $optionsResolver;
    }
    protected function getHeadersOptionsResolver(): \Symfony\Component\OptionsResolver\OptionsResolver
    {
        $optionsResolver = parent::getHeadersOptionsResolver();
        $optionsResolver->setDefined(['X-Registry-Auth']);
        $optionsResolver->setRequired([]);
        $optionsResolver->setDefaults([]);
        $optionsResolver->addAllowedTypes('X-Registry-Auth', ['string']);
        return $optionsResolver;
    }
    /**
     * {@inheritdoc}
     *
     * @throws \Docker\Api\Exception\ServiceUpdateBadRequestException
     * @throws \Docker\Api\Exception\ServiceUpdateNotFoundException
     * @throws \Docker\Api\Exception\ServiceUpdateInternalServerErrorException
     * @throws \Docker\Api\Exception\ServiceUpdateServiceUnavailableException
     * @throws \Docker\Api\Exception\BadResponseException
     *
     * @return \Docker\Api\Model\ServiceUpdateResponse
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if (200 === $status) {
            return $this->deserializeResponse($serializer, $body, 'Docker\Api\Model\ServiceUpdateResponse', 'json');
        }
        if (400 === $status) {
            throw new \Docker\Api\Exception\ServiceUpdateBadRequestException($this->deserializeResponse($serializer, $body, 'Docker\Api\Model\ErrorResponse', 'json'), $response);
        }
        if (404 === $status) {
            throw new \Docker\Api\Exception\ServiceUpdateNotFoundException($this->deserializeResponse($serializer, $body, 'Docker\Api\Model\ErrorResponse', 'json'), $response);
        }
        if (500 === $status) {
            throw new \Docker\Api\Exception\ServiceUpdateInternalServerErrorException($this->deserializeResponse($serializer, $body, 'Docker\Api\Model\ErrorResponse', 'json'), $response);
        }
        if (503 === $status) {
            throw new \Docker\Api\Exception\ServiceUpdateServiceUnavailableException($this->deserializeResponse($serializer, $body, 'Docker\Api\Model\ErrorResponse', 'json'), $response);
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