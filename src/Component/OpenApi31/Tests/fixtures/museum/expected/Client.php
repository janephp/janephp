<?php

namespace Jane\Component\OpenApi31\Tests\Expected\Museum;

class Client extends \Jane\Component\OpenApi31\Tests\Expected\Museum\Runtime\Client\Client
{
    /**
     * Get museum hours
     *
     * Get upcoming museum operating hours.
     * @param array{
     *    "startDate"?: string, //Starting date to retrieve future operating hours from. Defaults to today's date.
     *    "page"?: int, //Page number to retrieve.
     *    "limit"?: int, //Number of days per page.
     * } $queryParameters
     * @param array $accept Accept content header application/json|application/problem+json
     * @throws \Jane\Component\OpenApi31\Tests\Expected\Museum\Exception\GetMuseumHoursBadRequestException
     * @throws \Jane\Component\OpenApi31\Tests\Expected\Museum\Exception\GetMuseumHoursNotFoundException
     * @throws \Jane\Component\OpenApi31\Tests\Expected\Museum\Exception\BadResponseException
     *
     * @return \Jane\Component\OpenApi31\Tests\Expected\Museum\Model\MuseumDailyHours[]
     */
    public function getMuseumHours(array $queryParameters = [], array $accept = [])
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi31\Tests\Expected\Museum\Endpoint\GetMuseumHours($queryParameters, $accept));
    }
    /**
     * List special events
     *
     * Return a list of upcoming special events at the museum.
     * @param array{
     *    "startDate"?: string, //Starting date to retrieve future operating hours from. Defaults to today's date.
     *    "endDate"?: string, //End of a date range to retrieve special events for. Defaults to 7 days after `startDate`.
     *    "page"?: int, //Page number to retrieve.
     *    "limit"?: int, //Number of days per page.
     * } $queryParameters
     * @param array $accept Accept content header application/json|application/problem+json
     * @throws \Jane\Component\OpenApi31\Tests\Expected\Museum\Exception\ListSpecialEventsBadRequestException
     * @throws \Jane\Component\OpenApi31\Tests\Expected\Museum\Exception\ListSpecialEventsNotFoundException
     * @throws \Jane\Component\OpenApi31\Tests\Expected\Museum\Exception\BadResponseException
     *
     * @return \Jane\Component\OpenApi31\Tests\Expected\Museum\Model\SpecialEvent[]
     */
    public function listSpecialEvents(array $queryParameters = [], array $accept = [])
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi31\Tests\Expected\Museum\Endpoint\ListSpecialEvents($queryParameters, $accept));
    }
    /**
     * Create special events
     *
     * Creates a new special event for the museum.
     * @param \Jane\Component\OpenApi31\Tests\Expected\Museum\Model\SpecialEvent $requestBody
     * @param array $accept Accept content header application/json|application/problem+json
     * @throws \Jane\Component\OpenApi31\Tests\Expected\Museum\Exception\CreateSpecialEventBadRequestException
     * @throws \Jane\Component\OpenApi31\Tests\Expected\Museum\Exception\CreateSpecialEventNotFoundException
     * @throws \Jane\Component\OpenApi31\Tests\Expected\Museum\Exception\BadResponseException
     *
     * @return \Jane\Component\OpenApi31\Tests\Expected\Museum\Model\SpecialEvent
     */
    public function createSpecialEvent(\Jane\Component\OpenApi31\Tests\Expected\Museum\Model\SpecialEvent $requestBody, array $accept = [])
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi31\Tests\Expected\Museum\Endpoint\CreateSpecialEvent($requestBody, $accept));
    }
    /**
     * Delete special event
     *
     * Delete a special event from the collection. Allows museum to cancel planned events.
     * @param string $eventId Identifier for a special event.
     * @throws \Jane\Component\OpenApi31\Tests\Expected\Museum\Exception\DeleteSpecialEventBadRequestException
     * @throws \Jane\Component\OpenApi31\Tests\Expected\Museum\Exception\DeleteSpecialEventUnauthorizedException
     * @throws \Jane\Component\OpenApi31\Tests\Expected\Museum\Exception\DeleteSpecialEventNotFoundException
     * @throws \Jane\Component\OpenApi31\Tests\Expected\Museum\Exception\BadResponseException
     *
     * @return null
     */
    public function deleteSpecialEvent(string $eventId)
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi31\Tests\Expected\Museum\Endpoint\DeleteSpecialEvent($eventId));
    }
    /**
     * Get special event
     *
     * Get details about a special event.
     * @param string $eventId Identifier for a special event.
     * @param array $accept Accept content header application/json|application/problem+json
     * @throws \Jane\Component\OpenApi31\Tests\Expected\Museum\Exception\GetSpecialEventBadRequestException
     * @throws \Jane\Component\OpenApi31\Tests\Expected\Museum\Exception\GetSpecialEventNotFoundException
     * @throws \Jane\Component\OpenApi31\Tests\Expected\Museum\Exception\BadResponseException
     *
     * @return \Jane\Component\OpenApi31\Tests\Expected\Museum\Model\SpecialEvent
     */
    public function getSpecialEvent(string $eventId, array $accept = [])
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi31\Tests\Expected\Museum\Endpoint\GetSpecialEvent($eventId, $accept));
    }
    /**
     * Update special event
     *
     * Update the details of a special event.
     * @param string $eventId Identifier for a special event.
     * @param \Jane\Component\OpenApi31\Tests\Expected\Museum\Model\SpecialEventFields $requestBody
     * @param array $accept Accept content header application/json|application/problem+json
     * @throws \Jane\Component\OpenApi31\Tests\Expected\Museum\Exception\UpdateSpecialEventBadRequestException
     * @throws \Jane\Component\OpenApi31\Tests\Expected\Museum\Exception\UpdateSpecialEventNotFoundException
     * @throws \Jane\Component\OpenApi31\Tests\Expected\Museum\Exception\BadResponseException
     *
     * @return \Jane\Component\OpenApi31\Tests\Expected\Museum\Model\SpecialEvent
     */
    public function updateSpecialEvent(string $eventId, \Jane\Component\OpenApi31\Tests\Expected\Museum\Model\SpecialEventFields $requestBody, array $accept = [])
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi31\Tests\Expected\Museum\Endpoint\UpdateSpecialEvent($eventId, $requestBody, $accept));
    }
    /**
     * Buy museum tickets
     *
     * Purchase museum tickets for general entry or special events.
     * @param \Jane\Component\OpenApi31\Tests\Expected\Museum\Model\BuyMuseumTickets $requestBody
     * @param array $accept Accept content header application/json|application/problem+json
     * @throws \Jane\Component\OpenApi31\Tests\Expected\Museum\Exception\BuyMuseumTicketsBadRequestException
     * @throws \Jane\Component\OpenApi31\Tests\Expected\Museum\Exception\BuyMuseumTicketsNotFoundException
     * @throws \Jane\Component\OpenApi31\Tests\Expected\Museum\Exception\BadResponseException
     *
     * @return \Jane\Component\OpenApi31\Tests\Expected\Museum\Model\MuseumTicketsConfirmation
     */
    public function buyMuseumTickets(\Jane\Component\OpenApi31\Tests\Expected\Museum\Model\BuyMuseumTickets $requestBody, array $accept = [])
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi31\Tests\Expected\Museum\Endpoint\BuyMuseumTickets($requestBody, $accept));
    }
    /**
     * Get ticket QR code
     *
     * Return an image of your ticket with scannable QR code. Used for event entry.
     * @param string $ticketId Identifier for a ticket to a museum event. Used to generate ticket image.
     * @param array $accept Accept content header image/png|application/problem+json
     * @throws \Jane\Component\OpenApi31\Tests\Expected\Museum\Exception\GetTicketCodeBadRequestException
     * @throws \Jane\Component\OpenApi31\Tests\Expected\Museum\Exception\GetTicketCodeNotFoundException
     * @throws \Jane\Component\OpenApi31\Tests\Expected\Museum\Exception\BadResponseException
     *
     * @return string
     */
    public function getTicketCode(string $ticketId, array $accept = [])
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi31\Tests\Expected\Museum\Endpoint\GetTicketCode($ticketId, $accept));
    }
    /**
     * New special event added
     *
     * Publish details of a new or updated event.
     * @param null|\Jane\Component\OpenApi31\Tests\Expected\Museum\Model\SpecialEvent $requestBody
     * @throws \Jane\Component\OpenApi31\Tests\Expected\Museum\Exception\BadResponseException
     *
     * @return null
     */
    public function publishNewEvent(?\Jane\Component\OpenApi31\Tests\Expected\Museum\Model\SpecialEvent $requestBody = null)
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi31\Tests\Expected\Museum\Endpoint\PublishNewEvent($requestBody));
    }
    /**
     * @param list<callable(\Symfony\Contracts\HttpClient\HttpClientInterface): \Symfony\Contracts\HttpClient\HttpClientInterface> $additionalPlugins HttpClientInterface decorator factories, applied left-to-right after the server URL decorator
     * @param list<\Symfony\Component\Serializer\Normalizer\NormalizerInterface|\Symfony\Component\Serializer\Normalizer\DenormalizerInterface> $additionalNormalizers
     */
    public static function create(?\Symfony\Contracts\HttpClient\HttpClientInterface $httpClient = null, array $additionalPlugins = [], array $additionalNormalizers = [], bool $applyServerPlugins = true)
    {
        $plugins = [];
        if (null === $httpClient) {
            $httpClient = \Symfony\Component\HttpClient\HttpClient::create();
        }
        if ($applyServerPlugins) {
            $plugins[] = new \Jane\Component\OpenApiRuntime\Client\Plugin\ServerUrlHttpClient('https://redocly.com/_mock/docs/openapi/museum-api');
        }
        if (count($additionalPlugins) > 0) {
            $plugins = array_merge($plugins, $additionalPlugins);
        }
        foreach ($plugins as $plugin) {
            $httpClient = $plugin($httpClient);
        }
        $normalizers = [new \Symfony\Component\Serializer\Normalizer\ArrayDenormalizer(), new \Jane\Component\OpenApi31\Tests\Expected\Museum\Normalizer\JaneObjectNormalizer(), new \Symfony\Component\Serializer\Normalizer\BackedEnumNormalizer(), new \Jane\Component\JsonSchemaRuntime\Normalizer\StdClassNormalizer()];
        if (count($additionalNormalizers) > 0) {
            $normalizers = array_merge($normalizers, $additionalNormalizers);
        }
        $serializer = new \Symfony\Component\Serializer\Serializer($normalizers, [new \Symfony\Component\Serializer\Encoder\JsonEncoder(new \Symfony\Component\Serializer\Encoder\JsonEncode(), new \Symfony\Component\Serializer\Encoder\JsonDecode(['json_decode_associative' => true])), new \Jane\Component\OpenApi31\Tests\Expected\Museum\Runtime\Client\FormEncoder()]);
        return new static($httpClient, $serializer);
    }
}