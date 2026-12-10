<?php

namespace Docker\Api\Endpoint;

class VolumeList extends \Docker\Api\Runtime\Client\BaseEndpoint implements \Docker\Api\Runtime\Client\Endpoint
{
    /**
     * List volumes
     * @param array{
     *    "filters"?: string, //JSON encoded value of the filters (a `map[string][]string`) to
     *                        //process on the volumes list. Available filters:
     *                        //
     *                        //- `dangling=<boolean>` When set to `true` (or `1`), returns all
     *                        //   volumes that are not in use by a container. When set to `false`
     *                        //   (or `0`), only volumes that are in use by one or more
     *                        //   containers are returned.
     *                        //- `driver=<volume-driver-name>` Matches volumes based on their driver.
     *                        //- `label=<key>` or `label=<key>:<value>` Matches volumes based on
     *                        //   the presence of a `label` alone or a `label` and a value.
     *                        //- `name=<volume-name>` Matches all or part of a volume name.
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
        return '/v1.41/volumes';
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
     * @throws \Docker\Api\Exception\VolumeListInternalServerErrorException
     * @throws \Docker\Api\Exception\BadResponseException
     *
     * @return \Docker\Api\Model\VolumesGetResponse200
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if (200 === $status) {
            return $this->deserializeResponse($serializer, $body, 'Docker\Api\Model\VolumesGetResponse200', 'json');
        }
        if (500 === $status) {
            throw new \Docker\Api\Exception\VolumeListInternalServerErrorException($this->deserializeResponse($serializer, $body, 'Docker\Api\Model\ErrorResponse', 'json'), $response);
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
        return \Docker\Api\Model\VolumesGetResponse200::class;
    }
}