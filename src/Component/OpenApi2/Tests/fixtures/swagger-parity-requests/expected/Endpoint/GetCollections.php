<?php

namespace Jane\Component\OpenApi2\Tests\Expected\SwaggerParityRequests\Endpoint;

class GetCollections extends \Jane\Component\OpenApi2\Tests\Expected\SwaggerParityRequests\Runtime\Client\BaseEndpoint implements \Jane\Component\OpenApi2\Tests\Expected\SwaggerParityRequests\Runtime\Client\Endpoint
{
    protected $ids;
    /**
     * @param array $ids
     * @param array{
     *    "csv"?: array,
     *    "ssv"?: array,
     *    "tsv"?: array,
     *    "pipes"?: array,
     *    "multi"?: array,
     *    "tags[]"?: array,
     *    "legacy"?: array,
     * } $queryParameters
     * @param array{
     *    "X-Ids"?: array,
     *    "X-Names"?: array,
     * } $headerParameters
     */
    public function __construct(array $ids, array $queryParameters = [], array $headerParameters = [])
    {
        $this->ids = $ids;
        $this->queryParameters = $queryParameters;
        $this->headerParameters = $headerParameters;
    }
    use \Jane\Component\OpenApi2\Tests\Expected\SwaggerParityRequests\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'GET';
    }
    public function getUri(): string
    {
        return str_replace(['{ids}'], [$this->encodePathStyledValue('ids', $this->ids)], '/collections/{ids}');
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer): array
    {
        return [[], null];
    }
    public function getExtraHeaders(): array
    {
        return ['Accept' => ['application/json', 'application/xml']];
    }
    protected function getQueryStyles(): array
    {
        return ['csv' => ['style' => 'form', 'explode' => false], 'ssv' => ['style' => 'spaceDelimited', 'explode' => false], 'tsv' => ['style' => 'tabDelimited', 'explode' => false], 'pipes' => ['style' => 'pipeDelimited', 'explode' => false], 'multi' => ['style' => 'form', 'explode' => true], 'tags' => ['style' => 'form', 'explode' => true, 'name' => 'tags[]']];
    }
    protected function getHeaderStyles(): array
    {
        return ['X-Ids' => ['style' => 'pipeDelimited', 'explode' => false], 'X-Names' => ['style' => 'form', 'explode' => false]];
    }
    protected function getPathStyles(): array
    {
        return ['ids' => ['style' => 'pipeDelimited', 'explode' => false]];
    }
    protected function getQueryOptionsResolver(): \Symfony\Component\OptionsResolver\OptionsResolver
    {
        $optionsResolver = parent::getQueryOptionsResolver();
        $optionsResolver->setDefined(['csv', 'ssv', 'tsv', 'pipes', 'multi', 'tags', 'legacy']);
        $optionsResolver->setRequired([]);
        $optionsResolver->setDefaults([]);
        $optionsResolver->addAllowedTypes('csv', ['array']);
        $optionsResolver->addAllowedTypes('ssv', ['array']);
        $optionsResolver->addAllowedTypes('tsv', ['array']);
        $optionsResolver->addAllowedTypes('pipes', ['array']);
        $optionsResolver->addAllowedTypes('multi', ['array']);
        $optionsResolver->addAllowedTypes('tags', ['array']);
        $optionsResolver->addAllowedTypes('legacy', ['array']);
        return $optionsResolver;
    }
    protected function getHeadersOptionsResolver(): \Symfony\Component\OptionsResolver\OptionsResolver
    {
        $optionsResolver = parent::getHeadersOptionsResolver();
        $optionsResolver->setDefined(['X-Ids', 'X-Names']);
        $optionsResolver->setRequired([]);
        $optionsResolver->setDefaults([]);
        $optionsResolver->addAllowedTypes('X-Ids', ['array']);
        $optionsResolver->addAllowedTypes('X-Names', ['array']);
        return $optionsResolver;
    }
    /**
     * {@inheritdoc}
     *
     * @throws \Jane\Component\OpenApi2\Tests\Expected\SwaggerParityRequests\Exception\BadResponseException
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
        throw new \Jane\Component\OpenApi2\Tests\Expected\SwaggerParityRequests\Exception\BadResponseException($status, $body, $response);
    }
    public function getAuthenticationScopes(): array
    {
        return [];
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