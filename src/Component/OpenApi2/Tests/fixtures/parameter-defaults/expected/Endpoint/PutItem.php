<?php

namespace Jane\Component\OpenApi2\Tests\Expected\ParameterDefaults\Endpoint;

class PutItem extends \Jane\Component\OpenApi2\Tests\Expected\ParameterDefaults\Runtime\Client\BaseEndpoint implements \Jane\Component\OpenApi2\Tests\Expected\ParameterDefaults\Runtime\Client\Endpoint
{
    protected $id;
    /**
     * @param string $id
     * @param \Jane\Component\OpenApi2\Tests\Expected\ParameterDefaults\Model\Item|null $item
     * @param array{
     *    "limit"?: int,
     *    "sort"?: string,
     * } $queryParameters
     * @param array{
     *    "X-Api-Version"?: string,
     * } $headerParameters
     */
    public function __construct(string $id, ?\Jane\Component\OpenApi2\Tests\Expected\ParameterDefaults\Model\Item $item = null, array $queryParameters = [], array $headerParameters = [])
    {
        $this->id = $id;
        $this->body = $item;
        $this->queryParameters = $queryParameters;
        $this->headerParameters = $headerParameters;
    }
    use \Jane\Component\OpenApi2\Tests\Expected\ParameterDefaults\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'PUT';
    }
    public function getUri(): string
    {
        return str_replace(['{id}'], [rawurlencode($this->id)], '/items/{id}');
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
     * @throws \Jane\Component\OpenApi2\Tests\Expected\ParameterDefaults\Exception\BadResponseException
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
        throw new \Jane\Component\OpenApi2\Tests\Expected\ParameterDefaults\Exception\BadResponseException($status, $body, $response);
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