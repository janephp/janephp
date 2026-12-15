<?php

namespace Jane\Component\OpenApi3\Tests\ExpectedMultiPartBoolean\Runtime\Client;

use Jane\Component\OpenApiRuntime\Client\Plugin\AuthenticationRegistry;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestFactoryInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\StreamFactoryInterface;
use Psr\Http\Message\StreamInterface;
use Symfony\Component\Serializer\SerializerInterface;
abstract class Client
{
    public const FETCH_RESPONSE = 'response';
    public const FETCH_OBJECT = 'object';
    protected ClientInterface $httpClient;
    protected RequestFactoryInterface $requestFactory;
    protected SerializerInterface $serializer;
    protected StreamFactoryInterface $streamFactory;
    public function __construct(ClientInterface $httpClient, RequestFactoryInterface $requestFactory, SerializerInterface $serializer, StreamFactoryInterface $streamFactory)
    {
        $this->httpClient = $httpClient;
        $this->requestFactory = $requestFactory;
        $this->serializer = $serializer;
        $this->streamFactory = $streamFactory;
    }
    public function executeEndpoint(Endpoint $endpoint, string $fetch = self::FETCH_OBJECT)
    {
        if (self::FETCH_RESPONSE === $fetch) {
            trigger_deprecation('jane-php/open-api-common', '7.3', 'Using %s::%s method with $fetch parameter equals to response is deprecated, use %s::%s instead.', __CLASS__, __METHOD__, __CLASS__, 'executeRawEndpoint');
            return $this->executeRawEndpoint($endpoint);
        }
        return $endpoint->parseResponse($this->processEndpoint($endpoint), $this->serializer, $fetch);
    }
    public function executeRawEndpoint(Endpoint $endpoint): ResponseInterface
    {
        return $this->processEndpoint($endpoint);
    }
    private function processEndpoint(Endpoint $endpoint): ResponseInterface
    {
        [$bodyHeaders, $body] = $endpoint->getBody($this->serializer, $this->streamFactory);
        $queryString = $endpoint->getQueryString();
        $uri = $endpoint->getUri();
        $this->assertNoDotSegments($uri);
        $uriGlue = !str_contains($uri, '?') ? '?' : '&';
        $uri = $queryString !== '' ? $uri . $uriGlue . $queryString : $uri;
        $request = $this->requestFactory->createRequest($endpoint->getMethod(), $uri);
        // A string body is always sent as is, never read as a file path: pass a
        // file as a resource (fopen()) to stream its contents.
        if (null !== $body && '' !== $body && [] !== $body) {
            if ($body instanceof StreamInterface) {
                $request = $request->withBody($body);
            } elseif (is_resource($body)) {
                $request = $request->withBody($this->streamFactory->createStreamFromResource($body));
            } else {
                $request = $request->withBody($this->streamFactory->createStream((string) $body));
            }
        }
        foreach ($endpoint->getHeaders($bodyHeaders) as $name => $value) {
            $request = $request->withHeader($name, !is_bool($value) ? $value : ($value ? 'true' : 'false'));
        }
        if (count($endpoint->getAuthenticationScopes()) > 0) {
            $scopes = [];
            foreach ($endpoint->getAuthenticationScopes() as $scope) {
                $scopes[] = $scope;
            }
            $request = $request->withHeader(AuthenticationRegistry::SCOPES_HEADER, $scopes);
        }
        return $this->httpClient->sendRequest($request);
    }
    /**
     * Rejects a URI with a `.` or `..` path segment, as a path parameter
     * value of `.` or `..` produces: the HTTP client resolves such segments
     * (RFC 3986 section 5.2.4), even percent-encoded as `%2E`, which would send
     * the request, and its credentials, outside the base path of the server.
     */
    private function assertNoDotSegments(string $uri): void
    {
        $path = substr($uri, 0, strcspn($uri, '?#'));
        foreach (explode('/', $path) as $segment) {
            $segment = str_ireplace('%2e', '.', $segment);
            if ('.' === $segment || '..' === $segment) {
                throw new \InvalidArgumentException(sprintf('The URI "%s" contains a "." or ".." path segment, which would be resolved by the HTTP client: path parameter values cannot be "." or "..".', $uri));
            }
        }
    }
}