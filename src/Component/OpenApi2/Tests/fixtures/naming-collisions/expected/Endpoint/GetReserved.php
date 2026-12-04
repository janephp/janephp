<?php

namespace Jane\Component\OpenApi2\Tests\Expected\NamingCollisions\Endpoint;

class GetReserved extends \Jane\Component\OpenApi2\Tests\Expected\NamingCollisions\Runtime\Client\BaseEndpoint implements \Jane\Component\OpenApi2\Tests\Expected\NamingCollisions\Runtime\Client\Endpoint
{
    protected $queryParameters2;
    protected $formParameters2;
    protected $headerParameters2;
    protected $body2;
    /**
     * @param string $queryParameters2
     * @param string $formParameters
     * @param string $headerParameters2
     * @param string $body
     * @param array{
     *    "limit"?: int,
     * } $queryParameters
     * @param array{
     *    "X-Trace"?: string,
     * } $headerParameters
     */
    public function __construct(string $queryParameters2, string $formParameters, string $headerParameters2, string $body, array $queryParameters = [], array $headerParameters = [])
    {
        $this->queryParameters2 = $queryParameters2;
        $this->formParameters2 = $formParameters;
        $this->headerParameters2 = $headerParameters2;
        $this->body2 = $body;
        $this->queryParameters = $queryParameters;
        $this->headerParameters = $headerParameters;
    }
    use \Jane\Component\OpenApi2\Tests\Expected\NamingCollisions\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'GET';
    }
    public function getUri(): string
    {
        return str_replace(['{queryParameters}', '{formParameters}', '{headerParameters}', '{body}'], [rawurlencode($this->queryParameters2), rawurlencode($this->formParameters2), rawurlencode($this->headerParameters2), rawurlencode($this->body2)], '/reserved/{queryParameters}/{formParameters}/{headerParameters}/{body}');
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer): array
    {
        return [[], null];
    }
    public function getExtraHeaders(): array
    {
        return ['Accept' => ['application/json']];
    }
    protected function getQueryOptionsResolver(): \Symfony\Component\OptionsResolver\OptionsResolver
    {
        $optionsResolver = parent::getQueryOptionsResolver();
        $optionsResolver->setDefined(['limit']);
        $optionsResolver->setRequired([]);
        $optionsResolver->setDefaults([]);
        $optionsResolver->addAllowedTypes('limit', ['int']);
        return $optionsResolver;
    }
    protected function getHeadersOptionsResolver(): \Symfony\Component\OptionsResolver\OptionsResolver
    {
        $optionsResolver = parent::getHeadersOptionsResolver();
        $optionsResolver->setDefined(['X-Trace']);
        $optionsResolver->setRequired([]);
        $optionsResolver->setDefaults([]);
        $optionsResolver->addAllowedTypes('X-Trace', ['string']);
        return $optionsResolver;
    }
    /**
     * {@inheritdoc}
     *
     * @throws \Jane\Component\OpenApi2\Tests\Expected\NamingCollisions\Exception\BadResponseException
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
        throw new \Jane\Component\OpenApi2\Tests\Expected\NamingCollisions\Exception\BadResponseException($status, $body, $response);
    }
    public function getAuthenticationScopes(): array
    {
        return [['api-key'], ['api_key']];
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