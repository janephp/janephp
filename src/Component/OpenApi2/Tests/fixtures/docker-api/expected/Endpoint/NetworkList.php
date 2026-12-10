<?php

namespace Docker\Api\Endpoint;

class NetworkList extends \Docker\Api\Runtime\Client\BaseEndpoint implements \Docker\Api\Runtime\Client\Endpoint
{
    /**
     * List networks
     *
     * Returns a list of networks. For details on the format, see the
     * [network inspect endpoint](#operation/NetworkInspect).
     *
     * Note that it uses a different, smaller representation of a network than
     * inspecting a single network. For example, the list of containers attached
     * to the network is not propagated in API versions 1.28 and up.
     *
     * @param array{
     *    "filters"?: string, //JSON encoded value of the filters (a `map[string][]string`) to process
     *                        //on the networks list.
     *                        //
     *                        //Available filters:
     *                        //
     *                        //- `dangling=<boolean>` When set to `true` (or `1`), returns all
     *                        //   networks that are not in use by a container. When set to `false`
     *                        //   (or `0`), only networks that are in use by one or more
     *                        //   containers are returned.
     *                        //- `driver=<driver-name>` Matches a network's driver.
     *                        //- `id=<network-id>` Matches all or part of a network ID.
     *                        //- `label=<key>` or `label=<key>=<value>` of a network label.
     *                        //- `name=<network-name>` Matches all or part of a network name.
     *                        //- `scope=["swarm"|"global"|"local"]` Filters networks by scope (`swarm`, `global`, or `local`).
     *                        //- `type=["custom"|"builtin"]` Filters networks by type. The `custom` keyword returns all user-defined networks.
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
        return '/v1.41/networks';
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
     * @throws \Docker\Api\Exception\NetworkListInternalServerErrorException
     * @throws \Docker\Api\Exception\BadResponseException
     *
     * @return \Docker\Api\Model\Network[]
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if (200 === $status) {
            return $this->deserializeListResponse($serializer, $body, 'Docker\Api\Model\Network[]', 'json');
        }
        if (500 === $status) {
            throw new \Docker\Api\Exception\NetworkListInternalServerErrorException($this->deserializeResponse($serializer, $body, 'Docker\Api\Model\ErrorResponse', 'json'), $response);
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