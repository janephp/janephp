<?php

namespace Docker\Api\Endpoint;

class ContainerList extends \Docker\Api\Runtime\Client\BaseEndpoint implements \Docker\Api\Runtime\Client\Endpoint
{
    /**
     * List containers
     *
     * Returns a list of containers. For details on the format, see the
     * [inspect endpoint](#operation/ContainerInspect).
     *
     * Note that it uses a different, smaller representation of a container
     * than inspecting a single container. For example, the list of linked
     * containers is not propagated .
     *
     * @param array{
     *    "all"?: bool, //Return all containers. By default, only running containers are shown.
     *    "limit"?: int, //Return this number of most recently created containers, including
     *                   //non-running ones.
     *    "size"?: bool, //Return the size of container as fields `SizeRw` and `SizeRootFs`.
     *    "filters"?: string, //Filters to process on the container list, encoded as JSON (a
     *                        //`map[string][]string`). For example, `{"status": ["paused"]}` will
     *                        //only return paused containers.
     *                        //
     *                        //Available filters:
     *                        //
     *                        //- `ancestor`=(`<image-name>[:<tag>]`, `<image id>`, or `<image@digest>`)
     *                        //- `before`=(`<container id>` or `<container name>`)
     *                        //- `expose`=(`<port>[/<proto>]`|`<startport-endport>/[<proto>]`)
     *                        //- `exited=<int>` containers with exit code of `<int>`
     *                        //- `health`=(`starting`|`healthy`|`unhealthy`|`none`)
     *                        //- `id=<ID>` a container's ID
     *                        //- `isolation=`(`default`|`process`|`hyperv`) (Windows daemon only)
     *                        //- `is-task=`(`true`|`false`)
     *                        //- `label=key` or `label="key=value"` of a container label
     *                        //- `name=<name>` a container's name
     *                        //- `network`=(`<network id>` or `<network name>`)
     *                        //- `publish`=(`<port>[/<proto>]`|`<startport-endport>/[<proto>]`)
     *                        //- `since`=(`<container id>` or `<container name>`)
     *                        //- `status=`(`created`|`restarting`|`running`|`removing`|`paused`|`exited`|`dead`)
     *                        //- `volume`=(`<volume name>` or `<mount point destination>`)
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
        return '/v1.41/containers/json';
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
        $optionsResolver->setDefined(['all', 'limit', 'size', 'filters']);
        $optionsResolver->setRequired([]);
        $optionsResolver->setDefaults(['all' => false, 'size' => false]);
        $optionsResolver->addAllowedTypes('all', ['bool']);
        $optionsResolver->addAllowedTypes('limit', ['int']);
        $optionsResolver->addAllowedTypes('size', ['bool']);
        $optionsResolver->addAllowedTypes('filters', ['string']);
        return $optionsResolver;
    }
    /**
     * {@inheritdoc}
     *
     * @throws \Docker\Api\Exception\ContainerListBadRequestException
     * @throws \Docker\Api\Exception\ContainerListInternalServerErrorException
     * @throws \Docker\Api\Exception\BadResponseException
     *
     * @return \Docker\Api\Model\ContainerSummary[]
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if (200 === $status) {
            return $this->deserializeListResponse($serializer, $body, 'Docker\Api\Model\ContainerSummary[]', 'json');
        }
        if (400 === $status) {
            throw new \Docker\Api\Exception\ContainerListBadRequestException($this->deserializeResponse($serializer, $body, 'Docker\Api\Model\ErrorResponse', 'json'), $response);
        }
        if (500 === $status) {
            throw new \Docker\Api\Exception\ContainerListInternalServerErrorException($this->deserializeResponse($serializer, $body, 'Docker\Api\Model\ErrorResponse', 'json'), $response);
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