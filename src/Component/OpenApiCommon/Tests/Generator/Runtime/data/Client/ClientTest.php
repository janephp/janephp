<?php

namespace Jane\Component\OpenApiCommon\Tests\Generator\Runtime\data\Client;

use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpClient\MockHttpClient;
use Symfony\Component\HttpClient\Response\MockResponse;
use Symfony\Component\Serializer\Serializer;
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Contracts\HttpClient\HttpClientInterface;
use Symfony\Contracts\HttpClient\ResponseInterface;
use Symfony\Contracts\HttpClient\ResponseStreamInterface;

// The real, namespace-less runtime templates are exercised directly: they are
// the exact files copied into generated clients.
if (!interface_exists('Endpoint', false) || !class_exists('Client', false)) {
    $runtimeTemplateDir = __DIR__ . '/../../../../../Generator/Runtime/Client';

    if (!interface_exists('Endpoint', false)) {
        require_once $runtimeTemplateDir . '/Endpoint.php';
    }

    if (!class_exists('Client', false)) {
        require_once $runtimeTemplateDir . '/Client.php';
    }
}

final class ClientTest extends TestCase
{
    /**
     * stream() accepts a single response as well as a batch. A single
     * response must be streamed as itself, not iterated as an object.
     */
    public function testStreamingASingleResponseDrivesIt(): void
    {
        $httpClient = new MockHttpClient([new MockResponse('payload')]);
        $client = $this->client($httpClient);
        $response = $httpClient->request('GET', 'https://example.test/one');

        self::assertSame([$response], $this->streamedResponses($client->stream($response)));
    }

    public function testStreamingABatchDrivesEveryResponse(): void
    {
        $httpClient = new MockHttpClient([new MockResponse('one'), new MockResponse('two')]);
        $client = $this->client($httpClient);
        $first = $httpClient->request('GET', 'https://example.test/one');
        $second = $httpClient->request('GET', 'https://example.test/two');

        self::assertSame([$first, $second], $this->streamedResponses($client->stream([$first, $second])));
    }

    /**
     * The generated Client::create() ends in `new static($httpClient, $serializer)`:
     * a subclass changing the constructor signature would break it at runtime,
     * so the constructor is final (#1066, `unsafe-instantiation`).
     */
    public function testTheConstructorIsFinalSoThatCreateCanRelyOnItsSignature(): void
    {
        self::assertTrue((new \ReflectionMethod(\Client::class, '__construct'))->isFinal());
    }

    /**
     * A string body that names an existing local file is sent as the string
     * itself: its contents must never be read and sent to the server.
     */
    public function testAStringBodyNamingALocalFileIsSentAsIs(): void
    {
        $path = tempnam(sys_get_temp_dir(), 'jane-body-');
        self::assertIsString($path);
        file_put_contents($path, 'top-secret-file-contents');

        try {
            $sentBody = null;
            $httpClient = new MockHttpClient(static function (string $method, string $url, array $options) use (&$sentBody): MockResponse {
                $sentBody = $options['body'];

                return new MockResponse('{}');
            });

            $this->client($httpClient)->executeRawEndpoint($this->endpoint($path))->getStatusCode();

            self::assertSame($path, $sentBody);
        } finally {
            @unlink($path);
        }
    }

    public function testAZeroStringBodyIsSent(): void
    {
        self::assertSame('0', $this->sentOptions('0')['body'] ?? null);
    }

    public function testAZeroIntegerBodyIsSent(): void
    {
        self::assertSame('0', $this->sentOptions(0)['body'] ?? null);
    }

    public function testAResourceBodyIsPassedThrough(): void
    {
        $resource = fopen('php://memory', 'r+');
        self::assertIsResource($resource);
        fwrite($resource, 'streamed');
        rewind($resource);

        self::assertSame($resource, $this->sentOptions($resource)['body'] ?? null);
    }

    public function testANullBodySendsNoBody(): void
    {
        self::assertArrayNotHasKey('body', $this->sentOptions(null));
    }

    public function testAnEmptyStringBodySendsNoBody(): void
    {
        self::assertArrayNotHasKey('body', $this->sentOptions(''));
    }

    /**
     * The options the client hands to the HTTP client, before Symfony
     * HttpClient normalizes them.
     *
     * @return array<string, mixed>
     */
    private function sentOptions(mixed $body): array
    {
        $httpClient = new class() implements HttpClientInterface {
            /** @var array<string, mixed>|null */
            public ?array $options = null;
            private readonly MockHttpClient $mock;

            public function __construct()
            {
                $this->mock = new MockHttpClient(static fn (): MockResponse => new MockResponse('{}'));
            }

            public function request(string $method, string $url, array $options = []): ResponseInterface
            {
                $this->options = $options;

                return $this->mock->request($method, $url);
            }

            public function stream(ResponseInterface|iterable $responses, ?float $timeout = null): ResponseStreamInterface
            {
                return $this->mock->stream($responses, $timeout);
            }

            public function withOptions(array $options): static
            {
                return $this;
            }
        };

        $client = new class($httpClient, new Serializer()) extends \Client {
        };
        $client->executeRawEndpoint($this->endpoint($body));

        self::assertIsArray($httpClient->options);

        return $httpClient->options;
    }

    private function endpoint(mixed $body): \Endpoint
    {
        return new class($body) implements \Endpoint {
            public function __construct(private readonly mixed $body)
            {
            }

            public function getBody(SerializerInterface $serializer): array
            {
                return [[], $this->body];
            }

            public function getQueryString(): string
            {
                return '';
            }

            public function getUri(): string
            {
                return 'https://example.test/upload';
            }

            public function getMethod(): string
            {
                return 'POST';
            }

            public function getFetchMode(): string
            {
                return 'eager';
            }

            public function getTargetClass(): ?string
            {
                return null;
            }

            public function getHeaders(array $baseHeaders = []): array
            {
                return $baseHeaders;
            }

            public function getAuthenticationScopes(): array
            {
                return [];
            }

            public function parseResponse(ResponseInterface $response, SerializerInterface $serializer)
            {
                return null;
            }
        };
    }

    private function client(HttpClientInterface $httpClient): \Client
    {
        return new class($httpClient, new Serializer()) extends \Client {
        };
    }

    /**
     * The responses that reached their last chunk, in stream order.
     *
     * @return list<ResponseInterface>
     */
    private function streamedResponses(iterable $stream): array
    {
        $completed = [];

        foreach ($stream as $response => $chunk) {
            if ($chunk->isLast()) {
                $completed[] = $response;
            }
        }

        return $completed;
    }
}
