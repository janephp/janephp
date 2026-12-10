<?php

namespace Jane\OpenApi2\Tests\Expected\WhitelistedPathsArrayNotation\Endpoint;

class ListProjects extends \Jane\OpenApi2\Tests\Expected\WhitelistedPathsArrayNotation\Runtime\Client\BaseEndpoint implements \Jane\OpenApi2\Tests\Expected\WhitelistedPathsArrayNotation\Runtime\Client\Endpoint
{
    /**
     * List all projects
     *
     * Returns a list of your projects. The projects are returned sorted by creation date, with the most recently created projects appearing first.
     *
     * The response contains an object with a projects property that contains an array of up to per_page projects. Each entry in the array is a separate project object. If no more projects are available, the resulting array will be empty. Several additional pagination properties are included in the response to simplify paginating your projects.
     * @param array{
     *    "is_active"?: bool, //Pass true to only return active projects and false to return inactive projects.
     *    "client_id"?: int, //Only return projects belonging to the client with the given ID.
     *    "updated_since"?: string, //Only return projects that have been updated since the given date and time.
     *    "page"?: int, //The page number to use in pagination. For instance, if you make a list request and receive 100 records, your subsequent call can include page=2 to retrieve the next page of the list. (Default: 1)
     *    "per_page"?: int, //The number of records to return per page. Can range between 1 and 100.  (Default: 100)
     * } $queryParameters
     */
    public function __construct(array $queryParameters = [])
    {
        $this->queryParameters = $queryParameters;
    }
    use \Jane\OpenApi2\Tests\Expected\WhitelistedPathsArrayNotation\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'GET';
    }
    public function getUri(): string
    {
        return '/projects';
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer): array
    {
        return [[], null];
    }
    protected function getQueryOptionsResolver(): \Symfony\Component\OptionsResolver\OptionsResolver
    {
        $optionsResolver = parent::getQueryOptionsResolver();
        $optionsResolver->setDefined(['is_active', 'client_id', 'updated_since', 'page', 'per_page']);
        $optionsResolver->setRequired([]);
        $optionsResolver->setDefaults([]);
        $optionsResolver->addAllowedTypes('is_active', ['bool']);
        $optionsResolver->addAllowedTypes('client_id', ['int']);
        $optionsResolver->addAllowedTypes('updated_since', ['string']);
        $optionsResolver->addAllowedTypes('page', ['int']);
        $optionsResolver->addAllowedTypes('per_page', ['int']);
        return $optionsResolver;
    }
    /**
     * {@inheritdoc}
     *
     * @throws \Jane\OpenApi2\Tests\Expected\WhitelistedPathsArrayNotation\Exception\ListProjectsDefaultException
     *
     * @return \Jane\OpenApi2\Tests\Expected\WhitelistedPathsArrayNotation\Model\Projects|\Jane\OpenApi2\Tests\Expected\WhitelistedPathsArrayNotation\Model\Error
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if (200 === $status) {
            return $this->deserializeResponse($serializer, $body, 'Jane\OpenApi2\Tests\Expected\WhitelistedPathsArrayNotation\Model\Projects', 'json');
        }
        if ($status >= 200 && $status < 300) {
            return $this->deserializeResponse($serializer, $body, 'Jane\OpenApi2\Tests\Expected\WhitelistedPathsArrayNotation\Model\Error', 'json');
        } else {
            if ('' !== $body && stripos(strtolower((string) $contentType), 'json') !== false) {
                throw new \Jane\OpenApi2\Tests\Expected\WhitelistedPathsArrayNotation\Exception\ListProjectsDefaultException($this->deserializeResponse($serializer, $body, 'Jane\OpenApi2\Tests\Expected\WhitelistedPathsArrayNotation\Model\Error', 'json'), $response);
            }
            throw new \Jane\OpenApi2\Tests\Expected\WhitelistedPathsArrayNotation\Exception\ListProjectsDefaultException(null, $response);
        }
    }
    public function getAuthenticationScopes(): array
    {
        return [['BearerAuth', 'AccountAuth']];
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