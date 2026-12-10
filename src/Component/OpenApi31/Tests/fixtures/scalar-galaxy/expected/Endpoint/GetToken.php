<?php

namespace Jane\Component\OpenApi31\Tests\Expected\ScalarGalaxy\Endpoint;

class GetToken extends \Jane\Component\OpenApi31\Tests\Expected\ScalarGalaxy\Runtime\Client\BaseEndpoint implements \Jane\Component\OpenApi31\Tests\Expected\ScalarGalaxy\Runtime\Client\Endpoint
{
    protected $accept;
    /**
     * Get a token
     *
     * Yeah, this is the boring security stuff. Just get your super secret token and move on.
     * @param null|\Jane\Component\OpenApi31\Tests\Expected\ScalarGalaxy\Model\Credentials $requestBody
     * @param array $accept Accept content header application/json|application/xml
     * @param string|null $contentType Content-Type of the request body application/json|application/xml, null for the first one the body matches
     */
    public function __construct(?\Jane\Component\OpenApi31\Tests\Expected\ScalarGalaxy\Model\Credentials $requestBody = null, array $accept = [], ?string $contentType = null)
    {
        $this->body = $requestBody;
        $this->accept = $accept;
        $this->requestContentType = $this->chooseRequestContentType($contentType, ['application/json', 'application/xml']);
    }
    use \Jane\Component\OpenApi31\Tests\Expected\ScalarGalaxy\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'POST';
    }
    public function getUri(): string
    {
        return '/auth/token';
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer): array
    {
        if ((null === $this->requestContentType || 'application/json' === $this->requestContentType) && $this->body instanceof \Jane\Component\OpenApi31\Tests\Expected\ScalarGalaxy\Model\Credentials) {
            return [['Content-Type' => ['application/json']], \Jane\Component\OpenApi31\Tests\Expected\ScalarGalaxy\Runtime\Client\JsonPayload::encode($serializer, $this->body)];
        }
        if ((null === $this->requestContentType || 'application/xml' === $this->requestContentType) && $this->body instanceof \Jane\Component\OpenApi31\Tests\Expected\ScalarGalaxy\Model\Credentials) {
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
     * @throws \Jane\Component\OpenApi31\Tests\Expected\ScalarGalaxy\Exception\GetTokenBadRequestException
     * @throws \Jane\Component\OpenApi31\Tests\Expected\ScalarGalaxy\Exception\GetTokenUnauthorizedException
     * @throws \Jane\Component\OpenApi31\Tests\Expected\ScalarGalaxy\Exception\GetTokenForbiddenException
     * @throws \Jane\Component\OpenApi31\Tests\Expected\ScalarGalaxy\Exception\GetTokenTooManyRequestsException
     * @throws \Jane\Component\OpenApi31\Tests\Expected\ScalarGalaxy\Exception\BadResponseException
     *
     * @return \Jane\Component\OpenApi31\Tests\Expected\ScalarGalaxy\Model\Token|string
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if (201 === $status) {
            if (stripos(strtolower((string) $contentType), 'application/json') !== false) {
                return $this->deserializeResponse($serializer, $body, 'Jane\Component\OpenApi31\Tests\Expected\ScalarGalaxy\Model\Token', 'json');
            }
            if (stripos(strtolower((string) $contentType), 'application/xml') !== false) {
                return $body;
            }
        }
        if (400 === $status) {
            if (stripos(strtolower((string) $contentType), 'application/json') !== false) {
                throw new \Jane\Component\OpenApi31\Tests\Expected\ScalarGalaxy\Exception\GetTokenBadRequestException($this->deserializeResponse($serializer, $body, 'Jane\Component\OpenApi31\Tests\Expected\ScalarGalaxy\Model\BadRequestError', 'json'), $response);
            }
            if (stripos(strtolower((string) $contentType), 'application/xml') !== false) {
                throw new \Jane\Component\OpenApi31\Tests\Expected\ScalarGalaxy\Exception\GetTokenBadRequestException(null, $response);
            }
        }
        if (401 === $status) {
            if (stripos(strtolower((string) $contentType), 'application/json') !== false) {
                throw new \Jane\Component\OpenApi31\Tests\Expected\ScalarGalaxy\Exception\GetTokenUnauthorizedException($this->deserializeResponse($serializer, $body, 'Jane\Component\OpenApi31\Tests\Expected\ScalarGalaxy\Model\UnauthorizedError', 'json'), $response);
            }
            if (stripos(strtolower((string) $contentType), 'application/xml') !== false) {
                throw new \Jane\Component\OpenApi31\Tests\Expected\ScalarGalaxy\Exception\GetTokenUnauthorizedException(null, $response);
            }
        }
        if (403 === $status) {
            if (stripos(strtolower((string) $contentType), 'application/json') !== false) {
                throw new \Jane\Component\OpenApi31\Tests\Expected\ScalarGalaxy\Exception\GetTokenForbiddenException($this->deserializeResponse($serializer, $body, 'Jane\Component\OpenApi31\Tests\Expected\ScalarGalaxy\Model\ForbiddenError', 'json'), $response);
            }
            if (stripos(strtolower((string) $contentType), 'application/xml') !== false) {
                throw new \Jane\Component\OpenApi31\Tests\Expected\ScalarGalaxy\Exception\GetTokenForbiddenException(null, $response);
            }
        }
        if (429 === $status) {
            if (stripos(strtolower((string) $contentType), 'application/json') !== false) {
                throw new \Jane\Component\OpenApi31\Tests\Expected\ScalarGalaxy\Exception\GetTokenTooManyRequestsException($this->deserializeResponse($serializer, $body, 'Jane\Component\OpenApi31\Tests\Expected\ScalarGalaxy\Model\TooManyRequestsError', 'json'), $response);
            }
            if (stripos(strtolower((string) $contentType), 'application/xml') !== false) {
                throw new \Jane\Component\OpenApi31\Tests\Expected\ScalarGalaxy\Exception\GetTokenTooManyRequestsException(null, $response);
            }
        }
        throw new \Jane\Component\OpenApi31\Tests\Expected\ScalarGalaxy\Exception\BadResponseException($status, $body, $response);
    }
    public function getAuthenticationScopes(): array
    {
        return [[]];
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