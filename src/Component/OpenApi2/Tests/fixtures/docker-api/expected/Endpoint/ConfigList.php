<?php

namespace Docker\Api\Endpoint;

class ConfigList extends \Docker\Api\Runtime\Client\BaseEndpoint implements \Docker\Api\Runtime\Client\Endpoint
{
    /**
     * List configs
     * @param array{
     *    "filters"?: string, //A JSON encoded value of the filters (a `map[string][]string`) to
     *                        //process on the configs list.
     *                        //
     *                        //Available filters:
     *                        //
     *                        //- `id=<config id>`
     *                        //- `label=<key> or label=<key>=value`
     *                        //- `name=<config name>`
     *                        //- `names=<config name>`
     * } $queryParameters
     */
    public function __construct(array $queryParameters = [])
    {
        $this->queryParameters = $queryParameters;
    }
    use \Docker\Api\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'GET';
    }
    public function getUri(): string
    {
        return '/v1.41/configs';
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
        $optionsResolver->setDefined(['filters']);
        $optionsResolver->setRequired([]);
        $optionsResolver->setDefaults([]);
        $optionsResolver->addAllowedTypes('filters', ['string']);
        return $optionsResolver;
    }
    /**
     * {@inheritdoc}
     *
     * @throws \Docker\Api\Exception\ConfigListInternalServerErrorException
     * @throws \Docker\Api\Exception\ConfigListServiceUnavailableException
     * @throws \Docker\Api\Exception\BadResponseException
     *
     * @return \Docker\Api\Model\Config[]
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if (200 === $status) {
            return $this->deserializeListResponse($serializer, $body, 'Docker\Api\Model\Config[]', 'json');
        }
        if (500 === $status) {
            throw new \Docker\Api\Exception\ConfigListInternalServerErrorException($this->deserializeResponse($serializer, $body, 'Docker\Api\Model\ErrorResponse', 'json'), $response);
        }
        if (503 === $status) {
            throw new \Docker\Api\Exception\ConfigListServiceUnavailableException($this->deserializeResponse($serializer, $body, 'Docker\Api\Model\ErrorResponse', 'json'), $response);
        }
        throw new \Docker\Api\Exception\BadResponseException($status, $body, $response);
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