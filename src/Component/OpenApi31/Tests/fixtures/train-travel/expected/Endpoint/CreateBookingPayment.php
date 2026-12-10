<?php

namespace Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Endpoint;

class CreateBookingPayment extends \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Runtime\Client\BaseEndpoint implements \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Runtime\Client\Endpoint
{
    protected $bookingId;
    protected $accept;
    /**
     * Pay for a Booking
     *
     * A payment is an attempt to pay for the booking, which will confirm the booking for the user and enable them to get their tickets.
     * @param string $bookingId The ID of the booking to pay for.
     * @param \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Model\BookingPayment $requestBody
     * @param array $accept Accept content header application/json|application/problem+json|application/problem+xml
     */
    public function __construct(string $bookingId, \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Model\BookingPayment $requestBody, array $accept = [])
    {
        $this->bookingId = $bookingId;
        $this->body = $requestBody;
        $this->accept = $accept;
    }
    use \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'POST';
    }
    public function getUri(): string
    {
        return str_replace(['{bookingId}'], [rawurlencode($this->bookingId)], '/bookings/{bookingId}/payment');
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer): array
    {
        if ($this->body instanceof \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Model\BookingPayment) {
            return [['Content-Type' => ['application/json']], \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Runtime\Client\JsonPayload::encode($serializer, $this->body)];
        }
        return [[], null];
    }
    public function getExtraHeaders(): array
    {
        if (empty($this->accept)) {
            return ['Accept' => 'application/json, application/problem+json, application/problem+xml'];
        }
        return $this->accept;
    }
    /**
     * {@inheritdoc}
     *
     * @throws \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Exception\CreateBookingPaymentBadRequestException
     * @throws \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Exception\CreateBookingPaymentUnauthorizedException
     * @throws \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Exception\CreateBookingPaymentForbiddenException
     * @throws \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Exception\CreateBookingPaymentTooManyRequestsException
     * @throws \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Exception\CreateBookingPaymentInternalServerErrorException
     * @throws \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Exception\BadResponseException
     *
     * @return \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Model\BookingsBookingIdPaymentPostResponse200
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if ($contentType !== null && (200 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            return $this->deserializeResponse($serializer, $body, 'Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Model\BookingsBookingIdPaymentPostResponse200', 'json');
        }
        if (400 === $status) {
            if (stripos(strtolower((string) $contentType), 'application/problem+json') !== false) {
                throw new \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Exception\CreateBookingPaymentBadRequestException($this->deserializeResponse($serializer, $body, 'Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Model\Problem', 'json'), $response);
            }
            if (stripos(strtolower((string) $contentType), 'application/problem+xml') !== false) {
                throw new \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Exception\CreateBookingPaymentBadRequestException(null, $response);
            }
        }
        if (401 === $status) {
            if (stripos(strtolower((string) $contentType), 'application/problem+json') !== false) {
                throw new \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Exception\CreateBookingPaymentUnauthorizedException($this->deserializeResponse($serializer, $body, 'Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Model\Problem', 'json'), $response);
            }
            if (stripos(strtolower((string) $contentType), 'application/problem+xml') !== false) {
                throw new \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Exception\CreateBookingPaymentUnauthorizedException(null, $response);
            }
        }
        if (403 === $status) {
            if (stripos(strtolower((string) $contentType), 'application/problem+json') !== false) {
                throw new \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Exception\CreateBookingPaymentForbiddenException($this->deserializeResponse($serializer, $body, 'Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Model\Problem', 'json'), $response);
            }
            if (stripos(strtolower((string) $contentType), 'application/problem+xml') !== false) {
                throw new \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Exception\CreateBookingPaymentForbiddenException(null, $response);
            }
        }
        if (429 === $status) {
            if (stripos(strtolower((string) $contentType), 'application/problem+json') !== false) {
                throw new \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Exception\CreateBookingPaymentTooManyRequestsException($this->deserializeResponse($serializer, $body, 'Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Model\Problem', 'json'), $response);
            }
            if (stripos(strtolower((string) $contentType), 'application/problem+xml') !== false) {
                throw new \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Exception\CreateBookingPaymentTooManyRequestsException(null, $response);
            }
        }
        if (500 === $status) {
            if (stripos(strtolower((string) $contentType), 'application/problem+json') !== false) {
                throw new \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Exception\CreateBookingPaymentInternalServerErrorException($this->deserializeResponse($serializer, $body, 'Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Model\Problem', 'json'), $response);
            }
            if (stripos(strtolower((string) $contentType), 'application/problem+xml') !== false) {
                throw new \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Exception\CreateBookingPaymentInternalServerErrorException(null, $response);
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