<?php

namespace Jane\Component\OpenApi31\Tests\Expected\ScalarGalaxy\Endpoint;

class UpdatePlanet extends \Jane\Component\OpenApi31\Tests\Expected\ScalarGalaxy\Runtime\Client\BaseEndpoint implements \Jane\Component\OpenApi31\Tests\Expected\ScalarGalaxy\Runtime\Client\Endpoint
{
    protected $planetId;
    protected $accept;
    /**
     * Update a planet
     *
     * Sometimes you make mistakes, that's fine. No worries, you can update all planets.
     * @param int $planetId The ID of the planet to get
     * @param null|\Jane\Component\OpenApi31\Tests\Expected\ScalarGalaxy\Model\Planet $requestBody
     * @param array $accept Accept content header application/json|application/xml
     * @param string|null $contentType Content-Type of the request body application/json|application/xml, null for the first one the body matches
     */
    public function __construct(int $planetId, ?\Jane\Component\OpenApi31\Tests\Expected\ScalarGalaxy\Model\Planet $requestBody = null, array $accept = [], ?string $contentType = null)
    {
        $this->planetId = $planetId;
        $this->body = $requestBody;
        $this->accept = $accept;
        $this->requestContentType = $this->chooseRequestContentType($contentType, ['application/json', 'application/xml']);
    }
    use \Jane\Component\OpenApi31\Tests\Expected\ScalarGalaxy\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'PUT';
    }
    public function getUri(): string
    {
        return str_replace(['{planetId}'], [rawurlencode((string) $this->planetId)], '/planets/{planetId}');
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer): array
    {
        if ((null === $this->requestContentType || 'application/json' === $this->requestContentType) && $this->body instanceof \Jane\Component\OpenApi31\Tests\Expected\ScalarGalaxy\Model\Planet) {
            return [['Content-Type' => ['application/json']], \Jane\Component\OpenApi31\Tests\Expected\ScalarGalaxy\Runtime\Client\JsonPayload::encode($serializer, $this->body)];
        }
        if ((null === $this->requestContentType || 'application/xml' === $this->requestContentType) && $this->body instanceof \Jane\Component\OpenApi31\Tests\Expected\ScalarGalaxy\Model\Planet) {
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
            return ['Accept' => 'application/json, application/xml'];
        }
        return $this->accept;
    }
    /**
     * {@inheritdoc}
     *
     * @throws \Jane\Component\OpenApi31\Tests\Expected\ScalarGalaxy\Exception\UpdatePlanetBadRequestException
     * @throws \Jane\Component\OpenApi31\Tests\Expected\ScalarGalaxy\Exception\UpdatePlanetForbiddenException
     * @throws \Jane\Component\OpenApi31\Tests\Expected\ScalarGalaxy\Exception\UpdatePlanetNotFoundException
     * @throws \Jane\Component\OpenApi31\Tests\Expected\ScalarGalaxy\Exception\BadResponseException
     *
     * @return \Jane\Component\OpenApi31\Tests\Expected\ScalarGalaxy\Model\Planet|string
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if (200 === $status) {
            if (stripos(strtolower((string) $contentType), 'application/json') !== false) {
                return $this->deserializeResponse($serializer, $body, 'Jane\Component\OpenApi31\Tests\Expected\ScalarGalaxy\Model\Planet', 'json');
            }
            if (stripos(strtolower((string) $contentType), 'application/xml') !== false) {
                return $body;
            }
        }
        if (400 === $status) {
            if (stripos(strtolower((string) $contentType), 'application/json') !== false) {
                throw new \Jane\Component\OpenApi31\Tests\Expected\ScalarGalaxy\Exception\UpdatePlanetBadRequestException($this->deserializeResponse($serializer, $body, 'Jane\Component\OpenApi31\Tests\Expected\ScalarGalaxy\Model\BadRequestError', 'json'), $response);
            }
            if (stripos(strtolower((string) $contentType), 'application/xml') !== false) {
                throw new \Jane\Component\OpenApi31\Tests\Expected\ScalarGalaxy\Exception\UpdatePlanetBadRequestException(null, $response);
            }
        }
        if (403 === $status) {
            if (stripos(strtolower((string) $contentType), 'application/json') !== false) {
                throw new \Jane\Component\OpenApi31\Tests\Expected\ScalarGalaxy\Exception\UpdatePlanetForbiddenException($this->deserializeResponse($serializer, $body, 'Jane\Component\OpenApi31\Tests\Expected\ScalarGalaxy\Model\ForbiddenError', 'json'), $response);
            }
            if (stripos(strtolower((string) $contentType), 'application/xml') !== false) {
                throw new \Jane\Component\OpenApi31\Tests\Expected\ScalarGalaxy\Exception\UpdatePlanetForbiddenException(null, $response);
            }
        }
        if (404 === $status) {
            if (stripos(strtolower((string) $contentType), 'application/json') !== false) {
                throw new \Jane\Component\OpenApi31\Tests\Expected\ScalarGalaxy\Exception\UpdatePlanetNotFoundException($this->deserializeResponse($serializer, $body, 'Jane\Component\OpenApi31\Tests\Expected\ScalarGalaxy\Model\NotFoundError', 'json'), $response);
            }
            if (stripos(strtolower((string) $contentType), 'application/xml') !== false) {
                throw new \Jane\Component\OpenApi31\Tests\Expected\ScalarGalaxy\Exception\UpdatePlanetNotFoundException(null, $response);
            }
        }
        throw new \Jane\Component\OpenApi31\Tests\Expected\ScalarGalaxy\Exception\BadResponseException($status, $body, $response);
    }
    public function getAuthenticationScopes(): array
    {
        return [['bearerAuth'], ['basicAuth'], ['apiKeyQuery'], ['apiKeyHeader'], ['apiKeyCookie'], ['oAuth2'], ['openIdConnect']];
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