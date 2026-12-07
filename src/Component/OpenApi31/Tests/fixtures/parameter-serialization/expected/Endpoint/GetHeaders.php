<?php

namespace Jane\Component\OpenApi31\Tests\Expected\ParameterSerialization\Endpoint;

class GetHeaders extends \Jane\Component\OpenApi31\Tests\Expected\ParameterSerialization\Runtime\Client\BaseEndpoint implements \Jane\Component\OpenApi31\Tests\Expected\ParameterSerialization\Runtime\Client\Endpoint
{
    /**
     * @param array{
     *    "X-List"?: array,
     *    "X-Object"?: array,
     *    "X-Exploded"?: array,
     * } $headerParameters
     */
    public function __construct(array $headerParameters = [])
    {
        $this->headerParameters = $headerParameters;
    }
    use \Jane\Component\OpenApi31\Tests\Expected\ParameterSerialization\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'GET';
    }
    public function getUri(): string
    {
        return '/headers';
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer): array
    {
        return [[], null];
    }
    protected function getHeadersOptionsResolver(): \Symfony\Component\OptionsResolver\OptionsResolver
    {
        $optionsResolver = parent::getHeadersOptionsResolver();
        $optionsResolver->setDefined(['X-List', 'X-Object', 'X-Exploded']);
        $optionsResolver->setRequired([]);
        $optionsResolver->setDefaults([]);
        $optionsResolver->addAllowedTypes('X-List', ['array']);
        $optionsResolver->addAllowedTypes('X-Object', ['array']);
        $optionsResolver->addAllowedTypes('X-Exploded', ['array']);
        return $optionsResolver;
    }
    protected function getHeaderStyles(): array
    {
        return ['X-List' => ['style' => 'simple', 'explode' => false], 'X-Object' => ['style' => 'simple', 'explode' => false], 'X-Exploded' => ['style' => 'simple', 'explode' => true]];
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