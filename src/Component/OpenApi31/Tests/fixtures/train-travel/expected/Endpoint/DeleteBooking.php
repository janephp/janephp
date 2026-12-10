<?php

namespace Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Endpoint;

class DeleteBooking extends \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Runtime\Client\BaseEndpoint implements \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Runtime\Client\Endpoint
{
    protected $bookingId;
    protected $accept;
    /**
     * Delete a booking
     *
     * Deletes a booking, cancelling the hold on the trip.
     * @param string $bookingId The ID of the booking to retrieve.
     * @param array $accept Accept content header application/problem+json|application/problem+xml
     */
    public function __construct(string $bookingId, array $accept = [])
    {
        $this->bookingId = $bookingId;
        $this->accept = $accept;
    }
    use \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'DELETE';
    }
    public function getUri(): string
    {
        return str_replace(['{bookingId}'], [rawurlencode($this->bookingId)], '/bookings/{bookingId}');
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer): array
    {
        return [[], null];
    }
    public function getExtraHeaders(): array
    {
        if (empty($this->accept)) {
            return ['Accept' => 'application/problem+json, application/problem+xml'];
        }
        return $this->accept;
    }
    /**
     * {@inheritdoc}
     *
     * @throws \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Exception\DeleteBookingBadRequestException
     * @throws \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Exception\DeleteBookingUnauthorizedException
     * @throws \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Exception\DeleteBookingForbiddenException
     * @throws \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Exception\DeleteBookingNotFoundException
     * @throws \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Exception\DeleteBookingTooManyRequestsException
     * @throws \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Exception\DeleteBookingInternalServerErrorException
     * @throws \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Exception\BadResponseException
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
        if (400 === $status) {
            if (stripos(strtolower((string) $contentType), 'application/problem+json') !== false) {
                throw new \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Exception\DeleteBookingBadRequestException($this->deserializeResponse($serializer, $body, 'Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Model\Problem', 'json'), $response);
            }
            if (stripos(strtolower((string) $contentType), 'application/problem+xml') !== false) {
                throw new \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Exception\DeleteBookingBadRequestException(null, $response);
            }
        }
        if (401 === $status) {
            if (stripos(strtolower((string) $contentType), 'application/problem+json') !== false) {
                throw new \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Exception\DeleteBookingUnauthorizedException($this->deserializeResponse($serializer, $body, 'Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Model\Problem', 'json'), $response);
            }
            if (stripos(strtolower((string) $contentType), 'application/problem+xml') !== false) {
                throw new \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Exception\DeleteBookingUnauthorizedException(null, $response);
            }
        }
        if (403 === $status) {
            if (stripos(strtolower((string) $contentType), 'application/problem+json') !== false) {
                throw new \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Exception\DeleteBookingForbiddenException($this->deserializeResponse($serializer, $body, 'Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Model\Problem', 'json'), $response);
            }
            if (stripos(strtolower((string) $contentType), 'application/problem+xml') !== false) {
                throw new \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Exception\DeleteBookingForbiddenException(null, $response);
            }
        }
        if (404 === $status) {
            if (stripos(strtolower((string) $contentType), 'application/problem+json') !== false) {
                throw new \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Exception\DeleteBookingNotFoundException($this->deserializeResponse($serializer, $body, 'Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Model\Problem', 'json'), $response);
            }
            if (stripos(strtolower((string) $contentType), 'application/problem+xml') !== false) {
                throw new \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Exception\DeleteBookingNotFoundException(null, $response);
            }
        }
        if (429 === $status) {
            if (stripos(strtolower((string) $contentType), 'application/problem+json') !== false) {
                throw new \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Exception\DeleteBookingTooManyRequestsException($this->deserializeResponse($serializer, $body, 'Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Model\Problem', 'json'), $response);
            }
            if (stripos(strtolower((string) $contentType), 'application/problem+xml') !== false) {
                throw new \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Exception\DeleteBookingTooManyRequestsException(null, $response);
            }
        }
        if (500 === $status) {
            if (stripos(strtolower((string) $contentType), 'application/problem+json') !== false) {
                throw new \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Exception\DeleteBookingInternalServerErrorException($this->deserializeResponse($serializer, $body, 'Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Model\Problem', 'json'), $response);
            }
            if (stripos(strtolower((string) $contentType), 'application/problem+xml') !== false) {
                throw new \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Exception\DeleteBookingInternalServerErrorException(null, $response);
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