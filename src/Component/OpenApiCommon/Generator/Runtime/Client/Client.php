<?php

use Jane\Component\OpenApiRuntime\Client\FetchMode;
use Jane\Component\OpenApiRuntime\Client\GhostFactory;
use Jane\Component\OpenApiRuntime\Client\Plugin\AuthenticationRegistry;
use Symfony\Component\Serializer\SerializerAwareInterface;
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Contracts\HttpClient\HttpClientInterface;
use Symfony\Contracts\HttpClient\ResponseInterface;
use Symfony\Contracts\HttpClient\ResponseStreamInterface;

abstract class Client
{
    /**
     * Final: the generated Client::create() instantiates `new static(...)`
     * with exactly these two arguments, which is only safe when no subclass
     * can change the signature.
     */
    final public function __construct(
        protected readonly HttpClientInterface $httpClient,
        protected readonly SerializerInterface $serializer,
    ) {
    }

    /**
     * Execute the endpoint according to its fetch mode:
     *
     * - eager: blocking request + parse, returns the parsed value (historical
     *   behavior, also used by every mutating verb);
     * - preload: the request is registered immediately and travels via the
     *   first access of the returned proxy;
     * - lazy: nothing is sent until the proxy is first accessed, where the
     *   request is sent and parsed through the endpoint's own status-code
     *   mapping.
     *
     * The returned value is a lazy ghost proxy of the endpoint's target model
     * class: reading any property triggers the request + parse and copies the
     * parsed model's properties onto the proxy. Endpoints whose success
     * response is not a single generated model (JSON arrays and maps, scalar
     * bodies, multi-content-type responses...) are not ghostable: their mode
     * degrades to the eager behavior.
     */
    public function executeEndpoint(Endpoint $endpoint): mixed
    {
        return match ($endpoint->getFetchMode()) {
            FetchMode::Eager->value => $endpoint->parseResponse($this->processEndpoint($endpoint), $this->serializer),
            FetchMode::Preload->value, FetchMode::Lazy->value => $this->executeDeferredEndpoint($endpoint),
            default => $endpoint->parseResponse($this->processEndpoint($endpoint), $this->serializer),
        };
    }

    private function executeDeferredEndpoint(Endpoint $endpoint): mixed
    {
        $targetClass = $endpoint->getTargetClass();

        // An enum, an abstract class or a missing class cannot be ghosted, and
        // neither can anything before PHP 8.4: run eagerly.
        if (null === $targetClass || !GhostFactory::supports($targetClass)) {
            return $endpoint->parseResponse($this->processEndpoint($endpoint), $this->serializer);
        }

        // preload registers the request immediately (the transfer still
        // progresses at the first tick); for lazy this closure runs on first
        // access of the proxy only.
        $response = FetchMode::Preload->value === $endpoint->getFetchMode()
            ? $this->processEndpoint($endpoint)
            : null;

        $proxy = GhostFactory::create(
            $targetClass,
            fn (): mixed => $endpoint->parseResponse($response ?? $this->processEndpoint($endpoint), $this->serializer)
        );

        return $proxy;
    }

    public function executeRawEndpoint(Endpoint $endpoint): ResponseInterface
    {
        return $this->processEndpoint($endpoint);
    }

    /**
     * Drive a batch of in-flight responses concurrently: every request of the
     * client progresses on each tick of the returned stream.
     *
     * Ghost proxies are not streamable: build responses with
     * executeRawEndpoint() to batch them.
     *
     * @param iterable<ResponseInterface>|ResponseInterface $responses
     */
    public function stream(iterable|ResponseInterface $responses, ?float $timeout = null): ResponseStreamInterface
    {
        if ($responses instanceof ResponseInterface) {
            $responses = [$responses];
        }

        return $this->httpClient->stream($responses, $timeout);
    }

    private function processEndpoint(Endpoint $endpoint): ResponseInterface
    {
        // The `content` parameters holding models are encoded with the serializer of the client.
        if ($endpoint instanceof SerializerAwareInterface) {
            $endpoint->setSerializer($this->serializer);
        }

        [$bodyHeaders, $body] = $endpoint->getBody($this->serializer);
        $queryString = $endpoint->getQueryString();
        $uri = $endpoint->getUri();
        $this->assertNoDotSegments($uri);
        $uriGlue = !str_contains($uri, '?') ? '?' : '&';
        $uri = $queryString !== '' ? $uri . $uriGlue . $queryString : $uri;

        $headers = [];
        foreach ($endpoint->getHeaders($bodyHeaders) as $name => $value) {
            $headers[$name] = !is_bool($value) ? $value : ($value ? 'true' : 'false');
        }

        $options = ['headers' => $headers];

        // A string body is always sent as is, never read as a file path: pass a
        // file as a resource (fopen()) to stream its contents.
        if (null !== $body && '' !== $body && [] !== $body) {
            $options['body'] = is_int($body) || is_float($body) ? (string) $body : $body;
        }

        $authenticationScopes = $endpoint->getAuthenticationScopes();

        if ([] !== $authenticationScopes) {
            $options['extra'][AuthenticationRegistry::SCOPES_OPTION] = $authenticationScopes;
        }

        return $this->httpClient->request($endpoint->getMethod(), $uri, $options);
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
