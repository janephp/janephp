<?php

namespace Jane\Component\OpenApi2\Tests\Expected\SwaggerParityRequests\Endpoint;

class PostMultipart extends \Jane\Component\OpenApi2\Tests\Expected\SwaggerParityRequests\Runtime\Client\BaseEndpoint implements \Jane\Component\OpenApi2\Tests\Expected\SwaggerParityRequests\Runtime\Client\Endpoint
{
    /**
     * @param array{
     *    "name": string,
     *    "age"?: int,
     *    "active"?: bool,
     *    "tags"?: array,
     *    "colors"?: array,
     *    "sizes"?: array,
     * } $formParameters
     */
    public function __construct(array $formParameters)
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
        return '/multipart';
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer): array
    {
        return $this->getMultipartBody();
    }
    public function getExtraHeaders(): array
    {
        return ['Accept' => ['application/json', 'application/xml']];
    }
    protected function getFormStyles(): array
    {
        return ['colors' => ['style' => 'form', 'explode' => true], 'sizes' => ['style' => 'pipeDelimited', 'explode' => false]];
    }
    protected function getFormOptionsResolver(): \Symfony\Component\OptionsResolver\OptionsResolver
    {
        $optionsResolver = parent::getFormOptionsResolver();
        $optionsResolver->setDefined(['name', 'age', 'active', 'tags', 'colors', 'sizes']);
        $optionsResolver->setRequired(['name']);
        $optionsResolver->setDefaults([]);
        $optionsResolver->addAllowedTypes('name', ['string']);
        $optionsResolver->addAllowedTypes('age', ['int']);
        $optionsResolver->addAllowedTypes('active', ['bool']);
        $optionsResolver->addAllowedTypes('tags', ['array']);
        $optionsResolver->addAllowedTypes('colors', ['array']);
        $optionsResolver->addAllowedTypes('sizes', ['array']);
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