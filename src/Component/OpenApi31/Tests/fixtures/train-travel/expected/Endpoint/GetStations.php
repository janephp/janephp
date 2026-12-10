<?php

namespace Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Endpoint;

class GetStations extends \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Runtime\Client\BaseEndpoint implements \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Runtime\Client\Endpoint
{
    protected $accept;
    /**
     * Get a list of train stations
     *
     * Returns a paginated and searchable list of all train stations.
     * @param array{
     *    "page"?: int, //The page number to return
     *    "limit"?: int, //The number of items to return per page
     *    "coordinates"?: string, //The latitude and longitude of the user's location, to narrow down the search results to sites within a proximity of this location.
     *    "search"?: string, //A search term to filter the list of stations by name or address.
     *    "country"?: string, //Filter stations by country code
     * } $queryParameters
     * @param array $accept Accept content header application/json|application/xml|application/problem+json|application/problem+xml
     */
    public function __construct(array $queryParameters = [], array $accept = [])
    {
        $this->queryParameters = $queryParameters;
        $this->accept = $accept;
    }
    use \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'GET';
    }
    public function getUri(): string
    {
        return '/stations';
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer): array
    {
        return [[], null];
    }
    public function getExtraHeaders(): array
    {
        if (empty($this->accept)) {
            return ['Accept' => 'application/json, application/xml, application/problem+json, application/problem+xml'];
        }
        return $this->accept;
    }
    protected function getQueryOptionsResolver(): \Symfony\Component\OptionsResolver\OptionsResolver
    {
        $optionsResolver = parent::getQueryOptionsResolver();
        $optionsResolver->setDefined(['page', 'limit', 'coordinates', 'search', 'country']);
        $optionsResolver->setRequired([]);
        $optionsResolver->setDefaults(['page' => 1, 'limit' => 10]);
        $optionsResolver->addAllowedTypes('page', ['int']);
        $optionsResolver->addAllowedTypes('limit', ['int']);
        $optionsResolver->addAllowedTypes('coordinates', ['string']);
        $optionsResolver->addAllowedTypes('search', ['string']);
        $optionsResolver->addAllowedTypes('country', ['string']);
        return $optionsResolver;
    }
    /**
     * {@inheritdoc}
     *
     * @throws \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Exception\GetStationsBadRequestException
     * @throws \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Exception\GetStationsUnauthorizedException
     * @throws \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Exception\GetStationsForbiddenException
     * @throws \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Exception\GetStationsTooManyRequestsException
     * @throws \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Exception\GetStationsInternalServerErrorException
     * @throws \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Exception\BadResponseException
     *
     * @return \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Model\StationsGetJsonResponse200|string
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if (200 === $status) {
            if (stripos(strtolower((string) $contentType), 'application/json') !== false) {
                return $this->deserializeResponse($serializer, $body, 'Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Model\StationsGetJsonResponse200', 'json');
            }
            if (stripos(strtolower((string) $contentType), 'application/xml') !== false) {
                return $body;
            }
        }
        if (400 === $status) {
            if (stripos(strtolower((string) $contentType), 'application/problem+json') !== false) {
                throw new \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Exception\GetStationsBadRequestException($this->deserializeResponse($serializer, $body, 'Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Model\Problem', 'json'), $response);
            }
            if (stripos(strtolower((string) $contentType), 'application/problem+xml') !== false) {
                throw new \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Exception\GetStationsBadRequestException(null, $response);
            }
        }
        if (401 === $status) {
            if (stripos(strtolower((string) $contentType), 'application/problem+json') !== false) {
                throw new \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Exception\GetStationsUnauthorizedException($this->deserializeResponse($serializer, $body, 'Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Model\Problem', 'json'), $response);
            }
            if (stripos(strtolower((string) $contentType), 'application/problem+xml') !== false) {
                throw new \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Exception\GetStationsUnauthorizedException(null, $response);
            }
        }
        if (403 === $status) {
            if (stripos(strtolower((string) $contentType), 'application/problem+json') !== false) {
                throw new \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Exception\GetStationsForbiddenException($this->deserializeResponse($serializer, $body, 'Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Model\Problem', 'json'), $response);
            }
            if (stripos(strtolower((string) $contentType), 'application/problem+xml') !== false) {
                throw new \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Exception\GetStationsForbiddenException(null, $response);
            }
        }
        if (429 === $status) {
            if (stripos(strtolower((string) $contentType), 'application/problem+json') !== false) {
                throw new \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Exception\GetStationsTooManyRequestsException($this->deserializeResponse($serializer, $body, 'Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Model\Problem', 'json'), $response);
            }
            if (stripos(strtolower((string) $contentType), 'application/problem+xml') !== false) {
                throw new \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Exception\GetStationsTooManyRequestsException(null, $response);
            }
        }
        if (500 === $status) {
            if (stripos(strtolower((string) $contentType), 'application/problem+json') !== false) {
                throw new \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Exception\GetStationsInternalServerErrorException($this->deserializeResponse($serializer, $body, 'Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Model\Problem', 'json'), $response);
            }
            if (stripos(strtolower((string) $contentType), 'application/problem+xml') !== false) {
                throw new \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Exception\GetStationsInternalServerErrorException(null, $response);
            }
        }
        throw new \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Exception\BadResponseException($status, $body, $response);
    }
    public function getAuthenticationScopes(): array
    {
        return [['OAuth2']];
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