<?php

namespace Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Endpoint;

class GetBookings extends \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Runtime\Client\BaseEndpoint implements \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Runtime\Client\Endpoint
{
    protected $accept;
    /**
     * List existing bookings
     *
     * Returns a list of all trip bookings by the authenticated user.
     * @param array{
     *    "page"?: int, //The page number to return
     *    "limit"?: int, //The number of items to return per page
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
        return '/bookings';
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
        $optionsResolver->setDefined(['page', 'limit']);
        $optionsResolver->setRequired([]);
        $optionsResolver->setDefaults(['page' => 1, 'limit' => 10]);
        $optionsResolver->addAllowedTypes('page', ['int']);
        $optionsResolver->addAllowedTypes('limit', ['int']);
        return $optionsResolver;
    }
    /**
     * {@inheritdoc}
     *
     * @throws \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Exception\GetBookingsBadRequestException
     * @throws \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Exception\GetBookingsUnauthorizedException
     * @throws \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Exception\GetBookingsForbiddenException
     * @throws \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Exception\GetBookingsTooManyRequestsException
     * @throws \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Exception\GetBookingsInternalServerErrorException
     * @throws \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Exception\BadResponseException
     *
     * @return \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Model\BookingsGetJsonResponse200|string
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if (200 === $status) {
            if (stripos(strtolower((string) $contentType), 'application/json') !== false) {
                return $this->deserializeResponse($serializer, $body, 'Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Model\BookingsGetJsonResponse200', 'json');
            }
            if (stripos(strtolower((string) $contentType), 'application/xml') !== false) {
                return $body;
            }
        }
        if (400 === $status) {
            if (stripos(strtolower((string) $contentType), 'application/problem+json') !== false) {
                throw new \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Exception\GetBookingsBadRequestException($this->deserializeResponse($serializer, $body, 'Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Model\Problem', 'json'), $response);
            }
            if (stripos(strtolower((string) $contentType), 'application/problem+xml') !== false) {
                throw new \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Exception\GetBookingsBadRequestException(null, $response);
            }
        }
        if (401 === $status) {
            if (stripos(strtolower((string) $contentType), 'application/problem+json') !== false) {
                throw new \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Exception\GetBookingsUnauthorizedException($this->deserializeResponse($serializer, $body, 'Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Model\Problem', 'json'), $response);
            }
            if (stripos(strtolower((string) $contentType), 'application/problem+xml') !== false) {
                throw new \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Exception\GetBookingsUnauthorizedException(null, $response);
            }
        }
        if (403 === $status) {
            if (stripos(strtolower((string) $contentType), 'application/problem+json') !== false) {
                throw new \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Exception\GetBookingsForbiddenException($this->deserializeResponse($serializer, $body, 'Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Model\Problem', 'json'), $response);
            }
            if (stripos(strtolower((string) $contentType), 'application/problem+xml') !== false) {
                throw new \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Exception\GetBookingsForbiddenException(null, $response);
            }
        }
        if (429 === $status) {
            if (stripos(strtolower((string) $contentType), 'application/problem+json') !== false) {
                throw new \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Exception\GetBookingsTooManyRequestsException($this->deserializeResponse($serializer, $body, 'Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Model\Problem', 'json'), $response);
            }
            if (stripos(strtolower((string) $contentType), 'application/problem+xml') !== false) {
                throw new \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Exception\GetBookingsTooManyRequestsException(null, $response);
            }
        }
        if (500 === $status) {
            if (stripos(strtolower((string) $contentType), 'application/problem+json') !== false) {
                throw new \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Exception\GetBookingsInternalServerErrorException($this->deserializeResponse($serializer, $body, 'Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Model\Problem', 'json'), $response);
            }
            if (stripos(strtolower((string) $contentType), 'application/problem+xml') !== false) {
                throw new \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Exception\GetBookingsInternalServerErrorException(null, $response);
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