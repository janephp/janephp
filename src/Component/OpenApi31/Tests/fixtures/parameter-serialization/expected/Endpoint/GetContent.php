<?php

namespace Jane\Component\OpenApi31\Tests\Expected\ParameterSerialization\Endpoint;

class GetContent extends \Jane\Component\OpenApi31\Tests\Expected\ParameterSerialization\Runtime\Client\BaseEndpoint implements \Jane\Component\OpenApi31\Tests\Expected\ParameterSerialization\Runtime\Client\Endpoint
{
    protected $filter;
    /**
     * @param array $filter
     * @param array{
     *    "q"?: array,
     * } $queryParameters
     * @param array{
     *    "X-Filter"?: array,
     * } $headerParameters
     * @param array{
     *    "pref"?: array,
     * } $cookieParameters
     */
    public function __construct(array $filter, array $queryParameters = [], array $headerParameters = [], array $cookieParameters = [])
    {
        $this->filter = $filter;
        $this->queryParameters = $queryParameters;
        $this->headerParameters = $headerParameters;
        $this->cookieParameters = $cookieParameters;
    }
    use \Jane\Component\OpenApi31\Tests\Expected\ParameterSerialization\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'GET';
    }
    public function getUri(): string
    {
        return str_replace(['{filter}'], [$this->encodePathStyledValue('filter', $this->filter)], '/content/{filter}');
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer): array
    {
        return [[], null];
    }
    protected function getQueryOptionsResolver(): \Symfony\Component\OptionsResolver\OptionsResolver
    {
        $optionsResolver = parent::getQueryOptionsResolver();
        $optionsResolver->setDefined(['q']);
        $optionsResolver->setRequired([]);
        $optionsResolver->setDefaults([]);
        $optionsResolver->addAllowedTypes('q', ['array']);
        return $optionsResolver;
    }
    protected function getHeadersOptionsResolver(): \Symfony\Component\OptionsResolver\OptionsResolver
    {
        $optionsResolver = parent::getHeadersOptionsResolver();
        $optionsResolver->setDefined(['X-Filter']);
        $optionsResolver->setRequired([]);
        $optionsResolver->setDefaults([]);
        $optionsResolver->addAllowedTypes('X-Filter', ['array']);
        return $optionsResolver;
    }
    protected function getCookiesOptionsResolver(): \Symfony\Component\OptionsResolver\OptionsResolver
    {
        $optionsResolver = parent::getCookiesOptionsResolver();
        $optionsResolver->setDefined(['pref']);
        $optionsResolver->setRequired([]);
        $optionsResolver->setDefaults([]);
        $optionsResolver->addAllowedTypes('pref', ['array']);
        return $optionsResolver;
    }
    protected function getHeaderStyles(): array
    {
        return ['X-Filter' => ['contentType' => 'application/json']];
    }
    protected function getCookieStyles(): array
    {
        return ['pref' => ['contentType' => 'application/json']];
    }
    protected function getQueryStyles(): array
    {
        return ['q' => ['contentType' => 'application/json']];
    }
    protected function getPathStyles(): array
    {
        return ['filter' => ['contentType' => 'application/json']];
    }
    /**
     * {@inheritdoc}
     *
     * @throws \Jane\Component\OpenApi31\Tests\Expected\ParameterSerialization\Exception\BadResponseException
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
        throw new \Jane\Component\OpenApi31\Tests\Expected\ParameterSerialization\Exception\BadResponseException($status, $body, $response);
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