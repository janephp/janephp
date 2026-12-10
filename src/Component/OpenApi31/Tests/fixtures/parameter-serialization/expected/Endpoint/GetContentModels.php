<?php

namespace Jane\Component\OpenApi31\Tests\Expected\ParameterSerialization\Endpoint;

class GetContentModels extends \Jane\Component\OpenApi31\Tests\Expected\ParameterSerialization\Runtime\Client\BaseEndpoint implements \Jane\Component\OpenApi31\Tests\Expected\ParameterSerialization\Runtime\Client\Endpoint
{
    protected $filter;
    /**
     * @param \Jane\Component\OpenApi31\Tests\Expected\ParameterSerialization\Model\Filter $filter
     * @param array{
     *    "f"?: \Jane\Component\OpenApi31\Tests\Expected\ParameterSerialization\Model\Filter,
     *    "fs"?: \Jane\Component\OpenApi31\Tests\Expected\ParameterSerialization\Model\Filter[],
     * } $queryParameters
     * @param array{
     *    "X-Filter-Model"?: \Jane\Component\OpenApi31\Tests\Expected\ParameterSerialization\Model\Filter,
     *    "X-Problem"?: \Jane\Component\OpenApi31\Tests\Expected\ParameterSerialization\Model\Filter,
     * } $headerParameters
     * @param array{
     *    "saved"?: \Jane\Component\OpenApi31\Tests\Expected\ParameterSerialization\Model\Filter,
     * } $cookieParameters
     */
    public function __construct(\Jane\Component\OpenApi31\Tests\Expected\ParameterSerialization\Model\Filter $filter, array $queryParameters = [], array $headerParameters = [], array $cookieParameters = [])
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
        return str_replace(['{filter}'], [$this->encodePathStyledValue('filter', $this->filter)], '/content-models/{filter}');
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer): array
    {
        return [[], null];
    }
    protected function getQueryOptionsResolver(): \Symfony\Component\OptionsResolver\OptionsResolver
    {
        $optionsResolver = parent::getQueryOptionsResolver();
        $optionsResolver->setDefined(['f', 'fs']);
        $optionsResolver->setRequired([]);
        $optionsResolver->setDefaults([]);
        $optionsResolver->addAllowedTypes('f', ['Jane\Component\OpenApi31\Tests\Expected\ParameterSerialization\Model\Filter']);
        $optionsResolver->addAllowedTypes('fs', ['Jane\Component\OpenApi31\Tests\Expected\ParameterSerialization\Model\Filter[]']);
        return $optionsResolver;
    }
    protected function getHeadersOptionsResolver(): \Symfony\Component\OptionsResolver\OptionsResolver
    {
        $optionsResolver = parent::getHeadersOptionsResolver();
        $optionsResolver->setDefined(['X-Filter-Model', 'X-Problem']);
        $optionsResolver->setRequired([]);
        $optionsResolver->setDefaults([]);
        $optionsResolver->addAllowedTypes('X-Filter-Model', ['Jane\Component\OpenApi31\Tests\Expected\ParameterSerialization\Model\Filter']);
        $optionsResolver->addAllowedTypes('X-Problem', ['Jane\Component\OpenApi31\Tests\Expected\ParameterSerialization\Model\Filter']);
        return $optionsResolver;
    }
    protected function getCookiesOptionsResolver(): \Symfony\Component\OptionsResolver\OptionsResolver
    {
        $optionsResolver = parent::getCookiesOptionsResolver();
        $optionsResolver->setDefined(['saved']);
        $optionsResolver->setRequired([]);
        $optionsResolver->setDefaults([]);
        $optionsResolver->addAllowedTypes('saved', ['Jane\Component\OpenApi31\Tests\Expected\ParameterSerialization\Model\Filter']);
        return $optionsResolver;
    }
    protected function getHeaderStyles(): array
    {
        return ['X-Filter-Model' => ['contentType' => 'application/vnd.filter+json'], 'X-Problem' => ['contentType' => 'text/plain']];
    }
    protected function getCookieStyles(): array
    {
        return ['saved' => ['contentType' => 'application/json']];
    }
    protected function getQueryStyles(): array
    {
        return ['f' => ['contentType' => 'application/json'], 'fs' => ['contentType' => 'application/json']];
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