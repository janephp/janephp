<?php

namespace Docker\Api\Endpoint;

class PluginUpgrade extends \Docker\Api\Runtime\Client\BaseEndpoint implements \Docker\Api\Runtime\Client\Endpoint
{
    protected $name;
    /**
     * Upgrade a plugin
     * @param string $name The name of the plugin. The `:latest` tag is optional, and is the
     * default if omitted.
     * 
     * @param \Docker\Api\Model\PluginPrivilege[]|null $body
     * @param array{
     *    "remote": string, //Remote reference to upgrade to.
     *                      //
     *                      //The `:latest` tag is optional, and is used as the default if omitted.
     * } $queryParameters
     * @param array{
     *    "X-Registry-Auth"?: string, //A base64url-encoded auth configuration to use when pulling a plugin
     *                                //from a registry.
     *                                //
     *                                //Refer to the [authentication section](#section/Authentication) for
     *                                //details.
     * } $headerParameters
     */
    public function __construct(string $name, ?array $body, array $queryParameters, array $headerParameters = [])
    {
        $this->name = $name;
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
        return str_replace(['{name}'], [rawurlencode($this->name)], '/v1.41/plugins/{name}/upgrade');
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer): array
    {
        return $this->getSerializedBody($serializer);
    }
    public function getExtraHeaders(): array
    {
        return ['Accept' => ['application/json', 'text/plain']];
    }
    protected function getQueryOptionsResolver(): \Symfony\Component\OptionsResolver\OptionsResolver
    {
        $optionsResolver = parent::getQueryOptionsResolver();
        $optionsResolver->setDefined(['remote']);
        $optionsResolver->setRequired(['remote']);
        $optionsResolver->setDefaults([]);
        $optionsResolver->addAllowedTypes('remote', ['string']);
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
     * @throws \Docker\Api\Exception\PluginUpgradeNotFoundException
     * @throws \Docker\Api\Exception\PluginUpgradeInternalServerErrorException
     * @throws \Docker\Api\Exception\BadResponseException
     *
     * @return null
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if (204 === $status) {
            return null;
        }
        if (404 === $status) {
            if ('' !== $body && stripos(strtolower((string) $contentType), 'application/json') !== false) {
                throw new \Docker\Api\Exception\PluginUpgradeNotFoundException($this->deserializeResponse($serializer, $body, 'Docker\Api\Model\ErrorResponse', 'json'), $response);
            }
            throw new \Docker\Api\Exception\PluginUpgradeNotFoundException(null, $response);
        }
        if (500 === $status) {
            if ('' !== $body && stripos(strtolower((string) $contentType), 'application/json') !== false) {
                throw new \Docker\Api\Exception\PluginUpgradeInternalServerErrorException($this->deserializeResponse($serializer, $body, 'Docker\Api\Model\ErrorResponse', 'json'), $response);
            }
            throw new \Docker\Api\Exception\PluginUpgradeInternalServerErrorException(null, $response);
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