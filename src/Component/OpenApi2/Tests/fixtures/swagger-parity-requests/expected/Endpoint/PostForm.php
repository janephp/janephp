<?php

namespace Jane\Component\OpenApi2\Tests\Expected\SwaggerParityRequests\Endpoint;

class PostForm extends \Jane\Component\OpenApi2\Tests\Expected\SwaggerParityRequests\Runtime\Client\BaseEndpoint implements \Jane\Component\OpenApi2\Tests\Expected\SwaggerParityRequests\Runtime\Client\Endpoint
{
    /**
     * @param array{
     *    "csv"?: array,
     *    "multi"?: array,
     *    "legacy"?: array,
     * } $formParameters
     */
    public function __construct(array $formParameters = [])
    {
        $this->formParameters = $formParameters;
    }
    use \Jane\Component\OpenApi2\Tests\Expected\SwaggerParityRequests\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'POST';
    }
    public function getUri(): string
    {
        return '/form';
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer): array
    {
        return $this->getFormBody();
    }
    public function getExtraHeaders(): array
    {
        return ['Accept' => ['application/json', 'application/xml']];
    }
    protected function getFormStyles(): array
    {
        return ['csv' => ['style' => 'form', 'explode' => false], 'multi' => ['style' => 'form', 'explode' => true]];
    }
    protected function getFormOptionsResolver(): \Symfony\Component\OptionsResolver\OptionsResolver
    {
        $optionsResolver = parent::getFormOptionsResolver();
        $optionsResolver->setDefined(['csv', 'multi', 'legacy']);
        $optionsResolver->setRequired([]);
        $optionsResolver->setDefaults([]);
        $optionsResolver->addAllowedTypes('csv', ['array']);
        $optionsResolver->addAllowedTypes('multi', ['array']);
        $optionsResolver->addAllowedTypes('legacy', ['array']);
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
        return \Jane\Component\OpenApiRuntime\Client\FetchMode::Eager->value;
    }
    public function getTargetClass(): ?string
    {
        return null;
    }
}