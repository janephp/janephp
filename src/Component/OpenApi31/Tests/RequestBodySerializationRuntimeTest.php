<?php

namespace Jane\Component\OpenApi31\Tests;

use Jane\Component\OpenApiCommon\Tests\GeneratedFixtureClientTrait;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\StreamInterface;
use Symfony\Component\HttpClient\MockHttpClient;
use Symfony\Component\HttpClient\Response\MockResponse;
use Symfony\Component\Serializer\Encoder\XmlEncoder;
use Symfony\Component\Serializer\Normalizer\ArrayDenormalizer;
use Symfony\Component\Serializer\Serializer;

/**
 * Request bodies are sent the way the OpenAPI 3.1 specification describes them: media types matched
 * without their parameters and case, XML, form `encoding`, multipart parts, lists, `text/plain` and
 * media type ranges, nullable, date and `oneOf` bodies, PSR-7 streams and the content type chosen by the caller.
 */
class RequestBodySerializationRuntimeTest extends TestCase
{
    use GeneratedFixtureClientTrait;

    protected const NAMESPACE = 'Jane\Component\OpenApi31\Tests\RequestBodySerializationRuntime';
    protected const FIXTURE = __DIR__ . '/fixtures/request-body-serialization';

    /** @var list<array{headers: array<string, string>, body: string}> */
    private array $requests = [];

    public static function setUpBeforeClass(): void
    {
        self::generateFixtureClient(static::FIXTURE, static::NAMESPACE);
    }

    public static function tearDownAfterClass(): void
    {
        self::removeGeneratedFixtureClients();
    }

    public function testMediaTypesMatchWithoutParametersAndCase(): void
    {
        $client = $this->createClient();
        $client->postCharset($this->pet());
        $client->postUppercase($this->pet());

        self::assertSame('application/json; charset=utf-8', $this->requests[0]['headers']['content-type']);
        self::assertSame('{"name":"Rex","tags":["a","b"]}', $this->requests[0]['body']);
        self::assertSame('{"name":"Rex","tags":["a","b"]}', $this->requests[1]['body']);
    }

    public function testXmlBodyIsEncodedWithTheXmlEncoder(): void
    {
        $httpClient = $this->createHttpClient();
        $serializer = new Serializer([new ArrayDenormalizer(), new (static::NAMESPACE . '\Normalizer\JaneObjectNormalizer')()], [new XmlEncoder()]);
        (new (static::NAMESPACE . '\Client')($httpClient, $serializer))->postXml($this->pet());

        self::assertSame('application/xml', $this->requests[0]['headers']['content-type']);
        self::assertStringContainsString('<name>Rex</name>', $this->requests[0]['body']);
    }

    public function testXmlBodyIsNeverSentUnencoded(): void
    {
        $this->expectException(\LogicException::class);
        $this->expectExceptionMessage('XmlEncoder');

        $this->createClient()->postXml($this->pet());
    }

    public function testFormBodyFollowsTheEncodingOfItsProperties(): void
    {
        $body = new (static::NAMESPACE . '\Model\FormPostBody')();
        $body->exploded = ['a', 'b'];
        $body->piped = [1, 2];
        $filter = new (static::NAMESPACE . '\Model\FormPostBodyFilter')();
        $filter->color = 'red';
        $body->filter = $filter;
        $meta = new (static::NAMESPACE . '\Model\FormPostBodyMeta')();
        $meta->a = 1;
        $body->meta = $meta;
        $body->plain = ['x', 'y'];

        $this->createClient()->postForm($body);

        self::assertSame('application/x-www-form-urlencoded', $this->requests[0]['headers']['content-type']);
        self::assertSame('exploded=a&exploded=b&piped=1|2&filter%5Bcolor%5D=red&meta=%7B%22a%22%3A1%7D&plain%5B0%5D=x&plain%5B1%5D=y', $this->requests[0]['body']);
    }

    public function testMultipartPartsFollowTheSpecification(): void
    {
        $file = fopen('php://temp', 'r+');
        fwrite($file, 'first-file');
        rewind($file);

        $body = new (static::NAMESPACE . '\Model\MultipartPostBody')();
        $body->price = 1.5;
        $body->active = false;
        $body->tags = ['a', 'b'];
        $body->files = [$file, 'second-file'];
        $meta = new (static::NAMESPACE . '\Model\MultipartPostBodyMeta')();
        $meta->a = 'x';
        $body->meta = $meta;
        $body->avatar = 'png-bytes';

        $this->createClient()->postMultipart($body);

        $parts = $this->multipartParts();
        self::assertSame([
            ['name' => 'price', 'headers' => [], 'content' => '1.5'],
            ['name' => 'active', 'headers' => [], 'content' => 'false'],
            ['name' => 'tags', 'headers' => [], 'content' => 'a'],
            ['name' => 'tags', 'headers' => [], 'content' => 'b'],
            ['name' => 'files', 'headers' => ['content-type' => 'application/octet-stream'], 'content' => 'first-file'],
            ['name' => 'files', 'headers' => ['content-type' => 'application/octet-stream'], 'content' => 'second-file'],
            ['name' => 'meta', 'headers' => ['content-type' => 'application/json'], 'content' => '{"a":"x"}'],
            ['name' => 'avatar', 'headers' => ['x-rate-limit' => '10', 'content-type' => 'image/png'], 'content' => 'png-bytes'],
        ], $parts);
    }

    public function testEmptyAndSparseListsAreSentAsJsonArrays(): void
    {
        $client = $this->createClient();
        $client->postModelList([]);
        $client->postModelList([1 => $this->pet()]);
        $client->postScalarList([1 => 'a', 3 => 'b']);

        self::assertSame('[]', $this->requests[0]['body']);
        self::assertSame('[{"name":"Rex","tags":["a","b"]}]', $this->requests[1]['body']);
        self::assertSame('["a","b"]', $this->requests[2]['body']);
    }

    public function testTextBodyIsAStringOrJson(): void
    {
        $client = $this->createClient();
        $client->postText(5);
        $client->postText(['a' => 1]);

        self::assertSame('text/plain', $this->requests[0]['headers']['content-type']);
        self::assertSame('5', $this->requests[0]['body']);
        self::assertSame('text/plain', $this->requests[1]['headers']['content-type']);
        self::assertSame('{"a":1}', $this->requests[1]['body']);
    }

    public function testMediaTypeRangesAreSentWithAConcreteType(): void
    {
        $client = $this->createClient();
        $client->postAny('raw');
        $client->postAny(['a' => 1]);
        $client->postAny(5);
        $client->postApplicationAny('raw');
        $client->postJsonRange($this->pet());

        self::assertSame('application/octet-stream', $this->requests[0]['headers']['content-type']);
        self::assertSame('raw', $this->requests[0]['body']);
        self::assertSame('application/json', $this->requests[1]['headers']['content-type']);
        self::assertSame('{"a":1}', $this->requests[1]['body']);
        self::assertSame('text/plain', $this->requests[2]['headers']['content-type']);
        self::assertSame('application/octet-stream', $this->requests[3]['headers']['content-type']);
        self::assertSame('application/json', $this->requests[4]['headers']['content-type']);
        self::assertSame('{"name":"Rex","tags":["a","b"]}', $this->requests[4]['body']);
    }

    public function testRequiredNullableBodySendsJsonNull(): void
    {
        $method = new \ReflectionMethod(static::NAMESPACE . '\Client', 'postNullable');
        self::assertSame('?string', (string) $method->getParameters()[0]->getType());

        $client = $this->createClient();
        $client->postNullable(null);
        $client->postNullable('x');

        self::assertSame('application/json', $this->requests[0]['headers']['content-type']);
        self::assertSame('null', $this->requests[0]['body']);
        self::assertSame('"x"', $this->requests[1]['body']);
    }

    public function testContentMediaTypeBodyIsSentRaw(): void
    {
        $method = new \ReflectionMethod(static::NAMESPACE . '\Client', 'postContentMediaType');
        self::assertStringContainsString('@param string|resource|\Psr\Http\Message\StreamInterface $requestBody', (string) $method->getDocComment());

        $this->createClient()->postContentMediaType('png-bytes');

        self::assertSame('image/png', $this->requests[0]['headers']['content-type']);
        self::assertSame('png-bytes', $this->requests[0]['body']);
    }

    public function testTypeListBodyAcceptsEachType(): void
    {
        $method = new \ReflectionMethod(static::NAMESPACE . '\Client', 'postUnion');
        self::assertStringContainsString('@param string|int $requestBody', (string) $method->getDocComment());

        $client = $this->createClient();
        $client->postUnion('a');
        $client->postUnion(2);

        self::assertSame('a', $this->requests[0]['body']);
        self::assertSame('2', $this->requests[1]['body']);
    }

    public function testDateBodyIsFormatted(): void
    {
        $this->createClient()->postDate(new \DateTimeImmutable('2024-01-02T03:04:05+00:00'));

        self::assertSame('"2024-01-02T03:04:05+00:00"', $this->requests[0]['body']);
    }

    public function testOneOfBodyAcceptsEachModel(): void
    {
        $method = new \ReflectionMethod(static::NAMESPACE . '\Client', 'postOneOf');
        self::assertStringContainsString('Model\Cat|\\' . static::NAMESPACE . '\Model\Dog|array $requestBody', (string) $method->getDocComment());

        $cat = new (static::NAMESPACE . '\Model\Cat')();
        $cat->meow = 'm';
        $dog = new (static::NAMESPACE . '\Model\Dog')();
        $dog->bark = 'b';

        $client = $this->createClient();
        $client->postOneOf($cat);
        $client->postOneOf($dog);
        $client->postOneOf(['bark' => 'c']);

        self::assertSame('{"meow":"m"}', $this->requests[0]['body']);
        self::assertSame('{"bark":"b"}', $this->requests[1]['body']);
        self::assertSame('{"bark":"c"}', $this->requests[2]['body']);
    }

    public function testStreamBodyIsSent(): void
    {
        $this->createClient()->postBinary($this->stream('streamed'));

        self::assertSame('application/octet-stream', $this->requests[0]['headers']['content-type']);
        self::assertSame('streamed', $this->requests[0]['body']);
    }

    public function testCallerChoosesTheContentType(): void
    {
        $client = $this->createClient();
        $client->postChoice($this->pet());
        $client->postChoice($this->pet(), 'Application/X-WWW-Form-Urlencoded; charset=utf-8');

        self::assertSame('application/json', $this->requests[0]['headers']['content-type']);
        self::assertSame('application/x-www-form-urlencoded', $this->requests[1]['headers']['content-type']);
        self::assertSame('name=Rex&tags%5B0%5D=a&tags%5B1%5D=b', $this->requests[1]['body']);

        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('"text/plain"');
        $client->postChoice($this->pet(), 'text/plain');
    }

    private function pet(): object
    {
        $pet = new (static::NAMESPACE . '\Model\Pet')();
        $pet->name = 'Rex';
        $pet->tags = ['a', 'b'];

        return $pet;
    }

    private function stream(string $contents): StreamInterface
    {
        $resource = fopen('php://temp', 'r+');
        fwrite($resource, $contents);
        rewind($resource);

        return new class($resource) implements StreamInterface {
            /** @param resource|null $resource */
            public function __construct(private $resource)
            {
            }

            public function __toString(): string
            {
                return $this->getContents();
            }

            public function close(): void
            {
            }

            public function detach()
            {
                $resource = $this->resource;
                $this->resource = null;

                return $resource;
            }

            public function getSize(): ?int
            {
                return null;
            }

            public function tell(): int
            {
                return 0;
            }

            public function eof(): bool
            {
                return feof($this->resource);
            }

            public function isSeekable(): bool
            {
                return true;
            }

            public function seek(int $offset, int $whence = \SEEK_SET): void
            {
                fseek($this->resource, $offset, $whence);
            }

            public function rewind(): void
            {
                rewind($this->resource);
            }

            public function isWritable(): bool
            {
                return false;
            }

            public function write(string $string): int
            {
                return 0;
            }

            public function isReadable(): bool
            {
                return true;
            }

            public function read(int $length): string
            {
                return (string) fread($this->resource, $length);
            }

            public function getContents(): string
            {
                return (string) stream_get_contents($this->resource);
            }

            public function getMetadata(?string $key = null)
            {
                $metadata = stream_get_meta_data($this->resource);

                return null === $key ? $metadata : ($metadata[$key] ?? null);
            }
        };
    }

    /**
     * @return list<array{name: string, headers: array<string, string>, content: string}>
     */
    private function multipartParts(): array
    {
        preg_match('/boundary="([^"]+)"/', $this->requests[0]['headers']['content-type'], $matches);
        $parts = [];
        foreach (\array_slice(explode('--' . $matches[1], $this->requests[0]['body']), 1, -1) as $rawPart) {
            [$rawHeaders, $content] = explode("\r\n\r\n", substr($rawPart, 2), 2);
            $headers = [];
            $name = null;
            foreach (explode("\r\n", $rawHeaders) as $line) {
                [$header, $value] = explode(':', $line, 2);
                if ('content-disposition' === strtolower($header)) {
                    preg_match('/name="([^"]+)"/', $value, $nameMatches);
                    $name = $nameMatches[1];

                    continue;
                }

                $headers[strtolower($header)] = trim($value);
            }

            $parts[] = ['name' => $name, 'headers' => $headers, 'content' => substr($content, 0, -2)];
        }

        return $parts;
    }

    private function createClient(): object
    {
        return (static::NAMESPACE . '\Client')::create($this->createHttpClient());
    }

    private function createHttpClient(): MockHttpClient
    {
        return new MockHttpClient(function (string $method, string $url, array $options): MockResponse {
            $headers = [];
            foreach ($options['headers'] ?? [] as $header) {
                [$name, $value] = explode(':', $header, 2);
                $headers[strtolower($name)] = trim($value);
            }

            $body = $options['body'] ?? '';
            if (\is_resource($body)) {
                $body = (string) stream_get_contents($body);
            } elseif ($body instanceof \Closure) {
                $contents = '';
                while ('' !== $chunk = $body(16372)) {
                    $contents .= $chunk;
                }
                $body = $contents;
            }

            $this->requests[] = ['headers' => $headers, 'body' => $body];

            return new MockResponse('', ['http_code' => 204]);
        }, 'https://api.example.com');
    }
}
