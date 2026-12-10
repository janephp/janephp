<?php

namespace Jane\Component\OpenApi2\Tests;

use Jane\Component\OpenApiCommon\Tests\GeneratedFixtureClientTrait;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpClient\MockHttpClient;
use Symfony\Component\HttpClient\Response\MockResponse;
use Symfony\Component\Uid\UuidV4;

/**
 * OpenAPI 2 clients behave like the OpenAPI 3 ones: `consumes` and `produces`, `collectionFormat`,
 * raw and error responses, optional bodies and the server URL.
 */
class SwaggerParityRuntimeTest extends TestCase
{
    use GeneratedFixtureClientTrait;

    private const REQUESTS = 'Jane\Component\OpenApi2\Tests\SwaggerParityRuntime\Requests';
    private const RESPONSES = 'Jane\Component\OpenApi2\Tests\SwaggerParityRuntime\Responses';
    private const BASE_PATH = 'Jane\Component\OpenApi2\Tests\SwaggerParityRuntime\BasePath';
    private const SCHEMES = 'Jane\Component\OpenApi2\Tests\SwaggerParityRuntime\Schemes';
    private const HOST_SCHEME = 'Jane\Component\OpenApi2\Tests\SwaggerParityRuntime\HostScheme';
    private const FORMAT_MAPPING = 'Jane\Component\OpenApi2\Tests\SwaggerParityRuntime\FormatMapping';

    /** @var list<array{method: string, url: string, headers: array<string, string>, body: string}> */
    private array $requests = [];

    public static function setUpBeforeClass(): void
    {
        self::generateFixtureClient(__DIR__ . '/fixtures/swagger-parity-requests', self::REQUESTS);
        self::generateFixtureClient(__DIR__ . '/fixtures/swagger-parity-responses', self::RESPONSES);
        self::generateFixtureClient(__DIR__ . '/fixtures/swagger-parity-server-base-path', self::BASE_PATH);
        self::generateFixtureClient(__DIR__ . '/fixtures/swagger-parity-server-schemes', self::SCHEMES);
        self::generateFixtureClient(__DIR__ . '/fixtures/swagger-parity-server-host-scheme', self::HOST_SCHEME);
        self::generateFixtureClient(__DIR__ . '/fixtures/custom-string-format-mapping', self::FORMAT_MAPPING);
    }

    public static function tearDownAfterClass(): void
    {
        self::removeGeneratedFixtureClients();
    }

    public function testJsonVendorTypeIsTheContentType(): void
    {
        $this->createClient(self::REQUESTS)->postVendor($this->pet('Rex'));

        self::assertSame('application/vnd.api+json', $this->requests[0]['headers']['content-type']);
        self::assertSame(['name' => 'Rex'], json_decode($this->requests[0]['body'], true));
    }

    public function testTextAndOctetStreamBodiesAreSentAsIs(): void
    {
        $client = $this->createClient(self::REQUESTS);
        $client->postText('hello');
        $client->postOctet("\x00\x01binary");

        self::assertSame('text/plain', $this->requests[0]['headers']['content-type']);
        self::assertSame('hello', $this->requests[0]['body']);
        self::assertSame('application/octet-stream', $this->requests[1]['headers']['content-type']);
        self::assertSame("\x00\x01binary", $this->requests[1]['body']);
    }

    public function testFormUrlEncodedBodyParameterIsFormEncoded(): void
    {
        $this->createClient(self::REQUESTS)->postFormBody($this->pet('Rex'));

        self::assertSame('application/x-www-form-urlencoded', $this->requests[0]['headers']['content-type']);
        self::assertSame('name=Rex', $this->requests[0]['body']);
    }

    public function testGlobalConsumesAppliesAndIntegerBodyIsJson(): void
    {
        $this->createClient(self::REQUESTS)->postInteger(42);

        self::assertSame('application/json', $this->requests[0]['headers']['content-type']);
        self::assertSame('42', $this->requests[0]['body']);
    }

    public function testMapBodyIsAJsonObject(): void
    {
        $counts = new \stdClass();
        $counts->cats = 2;
        $this->createClient(self::REQUESTS)->postMap($counts);

        self::assertSame('application/json', $this->requests[0]['headers']['content-type']);
        self::assertSame('{"cats":2}', $this->requests[0]['body']);
    }

    public function testBodyWithAnEmptySchemaIsJson(): void
    {
        $this->createClient(self::REQUESTS)->postAny(['a' => 1]);

        self::assertSame('{"a":1}', $this->requests[0]['body']);
    }

    public function testOptionalBodyCanBeOmittedOrPassed(): void
    {
        $client = $this->createClient(self::REQUESTS);
        $client->postOptional();
        $client->postOptional($this->pet('Rex'));

        self::assertSame('', $this->requests[0]['body']);
        self::assertArrayNotHasKey('content-type', $this->requests[0]['headers']);
        self::assertSame(['name' => 'Rex'], json_decode($this->requests[1]['body'], true));

        $parameter = (new \ReflectionMethod($client, 'postOptional'))->getParameters()[0];
        self::assertTrue($parameter->allowsNull());
        self::assertTrue($parameter->isDefaultValueAvailable());
    }

    public function testMultipartWithoutFileAndWithScalarAndArrayValues(): void
    {
        $this->createClient(self::REQUESTS)->postMultipart([
            'name' => 'Rex',
            'age' => 3,
            'active' => false,
            'tags' => ['a', 'b'],
            'colors' => ['red', 'blue'],
            'sizes' => ['S', 'M'],
        ]);

        self::assertStringStartsWith('multipart/form-data; boundary=', $this->requests[0]['headers']['content-type']);
        $parts = $this->multipartParts($this->requests[0]['body']);
        self::assertSame([
            ['name', 'Rex'],
            ['age', '3'],
            ['active', 'false'],
            ['tags', '["a","b"]'],
            ['colors', 'red'],
            ['colors', 'blue'],
            ['sizes', 'S|M'],
        ], $parts);
    }

    public function testFormDataCollectionFormats(): void
    {
        $this->createClient(self::REQUESTS)->postForm(['csv' => ['a', 'b'], 'multi' => ['c', 'd'], 'legacy' => ['e', 'f']]);

        self::assertSame('csv=a,b&multi=c&multi=d&legacy%5B0%5D=e&legacy%5B1%5D=f', $this->requests[0]['body']);
    }

    public function testAcceptFollowsTheEffectiveProduces(): void
    {
        $client = $this->createClient(self::REQUESTS);
        $client->getAcceptGlobal();
        $client->getAcceptOverride();

        self::assertSame('application/json, application/xml', $this->requests[0]['headers']['accept']);
        self::assertSame('text/csv', $this->requests[1]['headers']['accept']);
    }

    public function testCollectionFormatsOfQueryPathAndHeaderParameters(): void
    {
        $this->createClient(self::REQUESTS)->getCollections([1, 2], [
            'csv' => ['a', 'b'],
            'ssv' => ['a', 'b'],
            'tsv' => ['a', 'b'],
            'pipes' => ['a', 'b'],
            'multi' => ['a', 'b'],
            'tags' => ['x', 'y'],
            'legacy' => ['a', 'b'],
        ], [
            'X-Ids' => ['1', '2'],
            'X-Names' => ['a', 'b'],
        ]);

        self::assertSame(
            'https://api.example.com/collections/1%7C2?csv=a,b&ssv=a%20b&tsv=a%09b&pipes=a%7Cb&multi=a&multi=b&tags%5B%5D=x&tags%5B%5D=y&legacy%5B0%5D=a&legacy%5B1%5D=b',
            $this->requests[0]['url']
        );
        self::assertSame('1|2', $this->requests[0]['headers']['x-ids']);
        self::assertSame('a,b', $this->requests[0]['headers']['x-names']);
    }

    public function testTextAndFileResponsesAreReturnedRaw(): void
    {
        $client = $this->createClient(self::RESPONSES, fn (): MockResponse => new MockResponse('not json', ['http_code' => 200, 'response_headers' => ['Content-Type' => 'text/plain']]));

        self::assertSame('not json', $client->getText());
        self::assertSame('not json', $client->getFile());
        self::assertSame('not json', $client->getMixedString());
    }

    public function testMixedProducesStringResponseDecodesJson(): void
    {
        $client = $this->createClient(self::RESPONSES, fn (): MockResponse => new MockResponse('"hello"', ['http_code' => 200, 'response_headers' => ['Content-Type' => 'application/json']]));

        self::assertSame('hello', $client->getMixedString());
    }

    #[DataProvider('provideErrorBodies')]
    public function testErrorBodyThatIsNotJsonGivesTheDeclaredException(string $body, string $contentType, ?string $message): void
    {
        $client = $this->createClient(self::RESPONSES, fn (): MockResponse => new MockResponse($body, ['http_code' => 400, 'response_headers' => ['Content-Type' => $contentType]]));
        $exceptionClass = self::RESPONSES . '\Exception\GetErrorBadRequestException';

        try {
            // The lazy fetch mode reads the response on the first access to the model.
            $client->getError()->name;
            self::fail('The declared exception is thrown.');
        } catch (\Throwable $exception) {
            self::assertInstanceOf($exceptionClass, $exception);
            self::assertSame($message, self::errorMessage($exception));
        }
    }

    private static function errorMessage(object $exception): ?string
    {
        return [$exception, 'getError']()?->message;
    }

    public static function provideErrorBodies(): iterable
    {
        yield 'text' => ['Bad request', 'text/plain', null];
        yield 'empty' => ['', 'application/json', null];
        yield 'json' => ['{"message":"Invalid"}', 'application/json', 'Invalid'];
    }

    public function testDefaultResponseDeclaredFirstDoesNotHideTheOthers(): void
    {
        $status = 200;
        $client = $this->createClient(self::RESPONSES, function () use (&$status): MockResponse {
            return new MockResponse(200 === $status ? '{"name":"Rex"}' : '{"message":"Oops"}', ['http_code' => $status, 'response_headers' => ['Content-Type' => 'application/json']]);
        });

        self::assertInstanceOf(self::RESPONSES . '\Model\Pet', $client->getDefaultFirst());

        // A non-2xx status reaching `default` throws its exception, with the model.
        $status = 500;
        try {
            $client->getDefaultFirst();
            self::fail('The default exception is thrown.');
        } catch (\Throwable $exception) {
            self::assertInstanceOf(self::RESPONSES . '\Exception\GetDefaultFirstDefaultException', $exception);
            self::assertInstanceOf(self::RESPONSES . '\Model\Error', [$exception, 'getError']());
            self::assertSame(500, [$exception, 'getStatusCode']());
        }
    }

    public function testBasePathWithoutHostPrefixesTheUri(): void
    {
        $client = $this->createClient(self::BASE_PATH);
        $client->getPet(7);
        $client->listPets();

        self::assertSame('https://api.example.com/v1/pets/7', $this->requests[0]['url']);
        self::assertSame('https://api.example.com/v1/pets', $this->requests[1]['url']);
    }

    public function testSeveralSchemesWithoutHttpsUseTheFirst(): void
    {
        $this->createClient(self::SCHEMES)->listPets();

        self::assertSame('http://api.example.com/v1/pets', $this->requests[0]['url']);
    }

    public function testHostWithASchemeIsNotPrefixedTwice(): void
    {
        $this->createClient(self::HOST_SCHEME)->listPets();

        self::assertSame('http://api.example.com/v2/pets', $this->requests[0]['url']);
    }

    public function testCustomStringFormatMappingTypesTheProperty(): void
    {
        $type = (new \ReflectionProperty(self::FORMAT_MAPPING . '\Model\Pet', 'id'))->getType();

        self::assertInstanceOf(\ReflectionNamedType::class, $type);
        self::assertSame(UuidV4::class, $type->getName());
    }

    private function pet(string $name): object
    {
        $pet = self::createModel(self::REQUESTS . '\Model\Pet');
        $pet->name = $name;

        return $pet;
    }

    private static function createModel(string $class): object
    {
        return new $class();
    }

    /**
     * @return list<array{string, string}> the name and the content of each part
     */
    private function multipartParts(string $body): array
    {
        preg_match_all('/name="([^"]+)"\r\n(?:[^\r\n]+\r\n)*\r\n(.*?)\r\n--/s', $body, $matches, \PREG_SET_ORDER);

        return array_map(static fn (array $match): array => [$match[1], $match[2]], $matches);
    }

    private function createClient(string $namespace, ?\Closure $response = null): object
    {
        $httpClient = new MockHttpClient(function (string $method, string $url, array $options) use ($response): MockResponse {
            $body = $options['body'] ?? '';
            if (\is_callable($body)) {
                $chunks = '';
                while ('' !== ($chunk = $body(8192))) {
                    $chunks .= $chunk;
                }
                $body = $chunks;
            }

            $headers = [];
            foreach ($options['headers'] ?? [] as $header) {
                [$name, $value] = explode(':', $header, 2);
                $headers[strtolower($name)] = isset($headers[strtolower($name)]) ? $headers[strtolower($name)] . ', ' . trim($value) : trim($value);
            }

            $this->requests[] = ['method' => $method, 'url' => $url, 'headers' => $headers, 'body' => (string) $body];

            return null !== $response ? $response() : new MockResponse('', ['http_code' => 204]);
        }, 'https://api.example.com');

        return ($namespace . '\Client')::create($httpClient);
    }
}
