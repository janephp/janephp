<?php

namespace Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Endpoint;

class CreateBooking extends \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Runtime\Client\BaseEndpoint implements \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Runtime\Client\Endpoint
{
    protected $accept;
    /**
     * Create a booking
     *
     * A booking is a temporary hold on a trip. It is not confirmed until the payment is processed.
     * @param \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Model\Booking $requestBody
     * @param array $accept Accept content header application/json|application/xml|application/problem+json|application/problem+xml
     * @param string|null $contentType Content-Type of the request body application/json|application/xml, null for the first one the body matches
     */
    public function __construct(\Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Model\Booking $requestBody, array $accept = [], ?string $contentType = null)
    {
        $this->body = $requestBody;
        $this->accept = $accept;
        $this->requestContentType = $this->chooseRequestContentType($contentType, ['application/json', 'application/xml']);
    }
    use \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'POST';
    }
    public function getUri(): string
    {
        return '/bookings';
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer): array
    {
        if ((null === $this->requestContentType || 'application/json' === $this->requestContentType) && $this->body instanceof \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Model\Booking) {
            return [['Content-Type' => ['application/json']], \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Runtime\Client\JsonPayload::encode($serializer, $this->body)];
        }
        if ((null === $this->requestContentType || 'application/xml' === $this->requestContentType) && $this->body instanceof \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Model\Booking) {
            return $this->getEncodedBody($serializer, 'xml', 'application/xml');
        }
        if (null !== $this->requestContentType && null !== $this->body) {
            throw new \InvalidArgumentException(\sprintf('The request body does not match the schema of its "%s" content type.', $this->requestContentType));
        }
        return [[], null];
    }
    public function getExtraHeaders(): array
    {
        if (empty($this->accept)) {
            return ['Accept' => 'application/json, application/xml, application/problem+json, application/problem+xml'];
        }
        return $this->accept;
    }
    /**
     * {@inheritdoc}
     *
     * @throws \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Exception\CreateBookingBadRequestException
     * @throws \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Exception\CreateBookingUnauthorizedException
     * @throws \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Exception\CreateBookingNotFoundException
     * @throws \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Exception\CreateBookingConflictException
     * @throws \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Exception\CreateBookingTooManyRequestsException
     * @throws \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Exception\CreateBookingInternalServerErrorException
     * @throws \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Exception\BadResponseException
     *
     * @return \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Model\BookingsPostJsonResponse201|string
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if (201 === $status) {
            if (stripos(strtolower((string) $contentType), 'application/json') !== false) {
                return $this->deserializeResponse($serializer, $body, 'Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Model\BookingsPostJsonResponse201', 'json');
            }
            if (stripos(strtolower((string) $contentType), 'application/xml') !== false) {
                return $body;
            }
        }
        if (400 === $status) {
            if (stripos(strtolower((string) $contentType), 'application/problem+json') !== false) {
                throw new \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Exception\CreateBookingBadRequestException($this->deserializeResponse($serializer, $body, 'Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Model\Problem', 'json'), $response);
            }
            if (stripos(strtolower((string) $contentType), 'application/problem+xml') !== false) {
                throw new \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Exception\CreateBookingBadRequestException(null, $response);
            }
        }
        if (401 === $status) {
            if (stripos(strtolower((string) $contentType), 'application/problem+json') !== false) {
                throw new \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Exception\CreateBookingUnauthorizedException($this->deserializeResponse($serializer, $body, 'Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Model\Problem', 'json'), $response);
            }
            if (stripos(strtolower((string) $contentType), 'application/problem+xml') !== false) {
                throw new \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Exception\CreateBookingUnauthorizedException(null, $response);
            }
        }
        if (404 === $status) {
            if (stripos(strtolower((string) $contentType), 'application/problem+json') !== false) {
                throw new \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Exception\CreateBookingNotFoundException($this->deserializeResponse($serializer, $body, 'Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Model\Problem', 'json'), $response);
            }
            if (stripos(strtolower((string) $contentType), 'application/problem+xml') !== false) {
                throw new \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Exception\CreateBookingNotFoundException(null, $response);
            }
        }
        if (409 === $status) {
            if (stripos(strtolower((string) $contentType), 'application/problem+json') !== false) {
                throw new \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Exception\CreateBookingConflictException($this->deserializeResponse($serializer, $body, 'Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Model\Problem', 'json'), $response);
            }
            if (stripos(strtolower((string) $contentType), 'application/problem+xml') !== false) {
                throw new \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Exception\CreateBookingConflictException(null, $response);
            }
        }
        if (429 === $status) {
            if (stripos(strtolower((string) $contentType), 'application/problem+json') !== false) {
                throw new \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Exception\CreateBookingTooManyRequestsException($this->deserializeResponse($serializer, $body, 'Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Model\Problem', 'json'), $response);
            }
            if (stripos(strtolower((string) $contentType), 'application/problem+xml') !== false) {
                throw new \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Exception\CreateBookingTooManyRequestsException(null, $response);
            }
        }
        if (500 === $status) {
            if (stripos(strtolower((string) $contentType), 'application/problem+json') !== false) {
                throw new \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Exception\CreateBookingInternalServerErrorException($this->deserializeResponse($serializer, $body, 'Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Model\Problem', 'json'), $response);
            }
            if (stripos(strtolower((string) $contentType), 'application/problem+xml') !== false) {
                throw new \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Exception\CreateBookingInternalServerErrorException(null, $response);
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
        return \Jane\Component\OpenApiRuntime\Client\FetchMode::Eager->value;
    }
    public function getTargetClass(): ?string
    {
        return null;
    }
}