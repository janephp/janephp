<?php

namespace Jane\Component\OpenApi31\Tests\Expected\ParameterDefaults\Endpoint;

class PutItem extends \Jane\Component\OpenApi31\Tests\Expected\ParameterDefaults\Runtime\Client\BaseEndpoint implements \Jane\Component\OpenApi31\Tests\Expected\ParameterDefaults\Runtime\Client\Endpoint
{
    protected $version;
    protected $id;
    /**
     * @param string $id
     * @param string|null $version
     * @param null|\Jane\Component\OpenApi31\Tests\Expected\ParameterDefaults\Model\Item $requestBody
     * @param array{
     *    "limit"?: int,
     *    "sort"?: string,
     * } $queryParameters
     * @param array{
     *    "X-Api-Version"?: string,
     * } $headerParameters
     */
    public function __construct(string $id, ?string $version = null, ?\Jane\Component\OpenApi31\Tests\Expected\ParameterDefaults\Model\Item $requestBody = null, array $queryParameters = [], array $headerParameters = [])
    {
        $this->version = $version;
        $this->id = $id;
        $this->body = $requestBody;
        $this->queryParameters = $queryParameters;
        $this->headerParameters = $headerParameters;
    }
    use \Jane\Component\OpenApi31\Tests\Expected\ParameterDefaults\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'PUT';
    }
    public function getUri(): string
    {
        return str_replace(['{version}', '{id}'], [rawurlencode($this->version), rawurlencode($this->id)], '/items/{version}/{id}');
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer): array
    {
        if ($this->body instanceof \Jane\Component\OpenApi31\Tests\Expected\ParameterDefaults\Model\Item) {
            return [['Content-Type' => ['application/json']], \Jane\Component\OpenApi31\Tests\Expected\ParameterDefaults\Runtime\Client\JsonPayload::encode($serializer, $this->body)];
        }
        return [[], null];
    }
    protected function getQueryOptionsResolver(): \Symfony\Component\OptionsResolver\OptionsResolver
    {
        $optionsResolver = parent::getQueryOptionsResolver();
        $optionsResolver->setDefined(['limit', 'sort']);
        $optionsResolver->setRequired([]);
        $optionsResolver->setDefaults(['limit' => 20, 'sort' => 'asc']);
        $optionsResolver->addAllowedTypes('limit', ['int']);
        $optionsResolver->addAllowedTypes('sort', ['string']);
        return $optionsResolver;
    }
    protected function getHeadersOptionsResolver(): \Symfony\Component\OptionsResolver\OptionsResolver
    {
        $optionsResolver = parent::getHeadersOptionsResolver();
        $optionsResolver->setDefined(['X-Api-Version']);
        $optionsResolver->setRequired([]);
        $optionsResolver->setDefaults(['X-Api-Version' => 'v1']);
        $optionsResolver->addAllowedTypes('X-Api-Version', ['string']);
        return $optionsResolver;
    }
    /**
     * {@inheritdoc}
     *
     * @throws \Jane\Component\OpenApi31\Tests\Expected\ParameterDefaults\Exception\BadResponseException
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
        throw new \Jane\Component\OpenApi31\Tests\Expected\ParameterDefaults\Exception\BadResponseException($status, $body, $response);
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