<?php

namespace Jane\Component\OpenApi31\Tests\Expected\ParameterSerialization\Endpoint;

class GetCookies extends \Jane\Component\OpenApi31\Tests\Expected\ParameterSerialization\Runtime\Client\BaseEndpoint implements \Jane\Component\OpenApi31\Tests\Expected\ParameterSerialization\Runtime\Client\Endpoint
{
    /**
     * @param array{
     *    "session": string,
     *    "ids"?: array,
     *    "prefs"?: array,
     *    "unset"?: string,
     * } $cookieParameters
     */
    public function __construct(array $cookieParameters)
    {
        $this->cookieParameters = $cookieParameters;
    }
    use \Jane\Component\OpenApi31\Tests\Expected\ParameterSerialization\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'GET';
    }
    public function getUri(): string
    {
        return '/cookies';
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer): array
    {
        return [[], null];
    }
    protected function getCookiesOptionsResolver(): \Symfony\Component\OptionsResolver\OptionsResolver
    {
        $optionsResolver = parent::getCookiesOptionsResolver();
        $optionsResolver->setDefined(['session', 'ids', 'prefs', 'unset']);
        $optionsResolver->setRequired(['session']);
        $optionsResolver->setDefaults([]);
        $optionsResolver->addAllowedTypes('session', ['string']);
        $optionsResolver->addAllowedTypes('ids', ['array']);
        $optionsResolver->addAllowedTypes('prefs', ['array']);
        $optionsResolver->addAllowedTypes('unset', ['string']);
        return $optionsResolver;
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