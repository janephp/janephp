<?php

namespace Jane\Component\OpenApiCommon\Tests;

use Jane\Component\JsonSchemaRuntime\Exception\JaneExceptionInterface;
use Jane\Component\JsonSchemaRuntime\Exception\MalformedJsonException;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpClient\MockHttpClient;
use Symfony\Component\HttpClient\Response\MockResponse;
use Symfony\Component\Serializer\Encoder\JsonEncoder;
use Symfony\Component\Serializer\Normalizer\ArrayDenormalizer;
use Symfony\Component\Serializer\Serializer;
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Contracts\HttpClient\ResponseInterface;

/**
 * The responses of an OpenAPI 3.0 or 3.1 client (the `response-handling` fixture of each version):
 *
 * - the `default` response only covers the statuses no other response declares: a 2xx one
 *   returns its value, any other one throws the `default` exception of the operation, with
 *   content or without
 * - an error with a content type the generator does not deserialize (text/plain, XML) throws
 *   its exception
 * - every body keeps its value and its type: JSON without a schema, a scalar error, a map and
 *   a list of lists
 * - malformed JSON always throws a MalformedJsonException
 * - an operation that only produces text/html accepts it
 */
abstract class ResponseHandlingRuntimeTestCase extends TestCase
{
    use GeneratedFixtureClientTrait;

    abstract protected static function fixtureDirectory(): string;

    abstract protected static function namespace(): string;

    public static function setUpBeforeClass(): void
    {
        self::generateFixtureClient(static::fixtureDirectory(), static::namespace());
    }

    public static function tearDownAfterClass(): void
    {
        self::removeGeneratedFixtureClients();
    }

    public function testADeclaredStatusIsCheckedBeforeTheDefaultResponse(): void
    {
        self::assertInstanceOf($this->fqcn('Model\Pet'), $this->parse('GetDefaultModel', 200, '{"name":"Rex"}'));
    }

    public function testA2xxStatusReachingTheDefaultResponseReturnsItsValue(): void
    {
        self::assertInstanceOf($this->fqcn('Model\Error'), $this->parse('GetDefaultModel', 201, '{"message":"Created"}'));
        self::assertInstanceOf($this->fqcn('Model\Pet'), $this->parse('GetDefaultOnly', 200, '{"name":"Rex"}'));
        self::assertNull($this->parse('DeleteDefaultEmpty', 204, ''));
    }

    public function testANon2xxStatusReachingTheDefaultResponseThrowsWithItsModel(): void
    {
        foreach ([404, 500, 302] as $status) {
            $exception = $this->parseException('GetDefaultModel', $status, '{"message":"Oops"}');

            self::assertInstanceOf($this->fqcn('Exception\GetDefaultModelDefaultException'), $exception);
            self::assertInstanceOf($this->fqcn('Exception\DefaultException'), $exception);
            self::assertInstanceOf($this->fqcn('Exception\ApiException'), $exception);
            self::assertInstanceOf($this->fqcn('Exception\WithResponseInterface'), $exception);
            self::assertSame($status, [$exception, 'getStatusCode']());
            self::assertSame($status, $exception->getCode());
            self::assertSame('Oops', [$exception, 'getError']()->message);
        }

        // The `default` response of a success model still throws for an error.
        $exception = $this->parseException('GetDefaultOnly', 503, '{"name":"Rex"}');
        self::assertInstanceOf($this->fqcn('Exception\GetDefaultOnlyDefaultException'), $exception);
    }

    public function testANon2xxStatusReachingTheDefaultResponseWithAnotherContentTypeThrowsWithoutAModel(): void
    {
        $exception = $this->parseException('GetDefaultModel', 502, '<html>Bad gateway</html>', 'text/html');

        self::assertInstanceOf($this->fqcn('Exception\GetDefaultModelDefaultException'), $exception);
        self::assertNull([$exception, 'getError']());
        self::assertSame('<html>Bad gateway</html>', [$exception, 'getResponse']()->getContent(false));
    }

    public function testANon2xxStatusReachingAnEmptyDefaultResponseThrows(): void
    {
        $exception = $this->parseException('DeleteDefaultEmpty', 404, 'Not here');

        self::assertInstanceOf($this->fqcn('Exception\DeleteDefaultEmptyDefaultException'), $exception);
        self::assertSame(404, [$exception, 'getStatusCode']());
        self::assertSame('Not here', [$exception, 'getBody']());
    }

    public function testAnErrorWithARawContentTypeThrowsItsException(): void
    {
        $exception = $this->parseException('GetTextError', 400, 'The name is too long', 'text/plain; charset=utf-8');

        self::assertInstanceOf($this->fqcn('Exception\GetTextErrorBadRequestException'), $exception);
        self::assertInstanceOf($this->fqcn('Exception\ClientException'), $exception);
        self::assertSame('The name is too long', [$exception, 'getBody']());

        // Another content type of the same response has a model: the XML one throws without it.
        $exception = $this->parseException('GetTextError', 422, '<error><message>Invalid</message></error>', 'application/xml');
        self::assertInstanceOf($this->fqcn('Exception\GetTextErrorUnprocessableEntityException'), $exception);
        self::assertNull([$exception, 'getError']());

        $exception = $this->parseException('GetTextError', 422, '{"message":"Invalid"}');
        self::assertSame('Invalid', [$exception, 'getError']()->message);
    }

    public function testJsonWithoutASchemaKeepsItsBody(): void
    {
        self::assertEquals((object) ['a' => 1], $this->parse('GetSchemaless', 200, '{"a":1}'));
        self::assertSame([1, 2], $this->parse('GetSchemaless', 200, '[1,2]'));
        self::assertStringContainsString('@return mixed', $this->endpointCode('GetSchemaless'));
    }

    public function testAScalarErrorKeepsItsValue(): void
    {
        $exception = $this->parseException('GetScalarError', 409, '"The name is taken"');

        self::assertInstanceOf($this->fqcn('Exception\GetScalarErrorConflictException'), $exception);
        self::assertSame('The name is taken', [$exception, 'getBody']());
    }

    public function testAMapOfModelsKeepsItsKeys(): void
    {
        $pets = $this->parse('GetMap', 200, '{"rex":{"name":"Rex"},"tom":{"name":"Tom"}}');

        self::assertIsArray($pets);
        self::assertSame(['rex', 'tom'], array_keys($pets));
        self::assertInstanceOf($this->fqcn('Model\Pet'), $pets['rex']);
        self::assertSame('Tom', $pets['tom']->name);
        self::assertStringContainsString('@return array<string, \\' . $this->fqcn('Model\Pet') . '>', $this->endpointCode('GetMap'));
    }

    public function testAMapOfScalarsIsAnArray(): void
    {
        self::assertSame(['rex' => 2, 'tom' => 1], $this->parse('GetScalarMap', 200, '{"rex":2,"tom":1}'));
        self::assertStringContainsString('@return array<string, int>', $this->endpointCode('GetScalarMap'));
    }

    public function testAListOfListsOfModels(): void
    {
        $pages = $this->parse('GetNestedList', 200, '[[{"name":"Rex"}],[{"name":"Tom"},{"name":"Max"}]]');

        self::assertIsArray($pages);
        self::assertCount(2, $pages[1]);
        self::assertInstanceOf($this->fqcn('Model\Pet'), $pages[1][1]);
        self::assertSame('Max', $pages[1][1]->name);
        self::assertStringContainsString('@return \\' . $this->fqcn('Model\Pet') . '[][]', $this->endpointCode('GetNestedList'));
    }

    public function testTheDocblocks(): void
    {
        self::assertStringContainsString("@return float|int|null\n", $this->endpointCode('GetNumber'));
        self::assertSame(2, $this->parse('GetNumber', 200, '2'));
        self::assertSame(2.5, $this->parse('GetNumber', 200, '2.5'));
        self::assertNull($this->parse('GetNumber', 200, 'null'));

        $exception = $this->generatedCode('Exception/GetListBadRequestException.php');
        self::assertStringContainsString('@var \\' . $this->fqcn('Model\Error') . "[]\n", $exception);
        self::assertStringNotContainsString('[][]', $exception);
    }

    /**
     * @return iterable<string, array{string, int}>
     */
    public static function malformedJsonProvider(): iterable
    {
        yield 'a model' => ['GetDefaultModel', 200];
        yield 'a model of the default response' => ['GetDefaultModel', 201];
        yield 'the model of an error' => ['GetDefaultModel', 500];
        yield 'a list of models' => ['GetList', 200];
        yield 'a list of models of an error' => ['GetList', 400];
        yield 'a map of models' => ['GetMap', 200];
        yield 'a decoded scalar' => ['GetNumber', 200];
        yield 'a decoded scalar of an error' => ['GetScalarError', 409];
    }

    #[\PHPUnit\Framework\Attributes\DataProvider('malformedJsonProvider')]
    public function testMalformedJsonAlwaysThrowsAMalformedJsonException(string $endpoint, int $status): void
    {
        $exception = $this->parseException($endpoint, $status, '{"broken": ');

        self::assertInstanceOf(MalformedJsonException::class, $exception);
        self::assertInstanceOf(JaneExceptionInterface::class, $exception);
        self::assertSame('Malformed JSON response body.', $exception->getMessage());
    }

    public function testAnOperationThatOnlyProducesHtmlAcceptsIt(): void
    {
        $headers = [];
        $client = ($this->fqcn('Client'))::create(new MockHttpClient(static function (string $method, string $url, array $options) use (&$headers): MockResponse {
            $headers = $options['normalized_headers'];

            return new MockResponse('<p>Hi</p>', ['response_headers' => ['content-type' => 'text/html']]);
        }));

        self::assertSame('<p>Hi</p>', $client->getHtml());
        self::assertSame(['Accept: text/html'], $headers['accept']);
    }

    protected function fqcn(string $class): string
    {
        return static::namespace() . '\\' . $class;
    }

    private function parse(string $endpoint, int $status, string $body, string $contentType = 'application/json'): mixed
    {
        $endpointClass = $this->fqcn('Endpoint\\' . $endpoint);

        return (new $endpointClass())->parseResponse(self::response($status, $body, $contentType), $this->serializer());
    }

    private function parseException(string $endpoint, int $status, string $body, string $contentType = 'application/json'): \Throwable
    {
        try {
            $this->parse($endpoint, $status, $body, $contentType);
        } catch (\Throwable $exception) {
            return $exception;
        }

        self::fail(\sprintf('%s did not throw for a %d response.', $endpoint, $status));
    }

    private function serializer(): SerializerInterface
    {
        $normalizerClass = $this->fqcn('Normalizer\JaneObjectNormalizer');

        return new Serializer([new ArrayDenormalizer(), new $normalizerClass()], [new JsonEncoder()]);
    }

    private static function response(int $status, string $body, string $contentType): ResponseInterface
    {
        return (new MockHttpClient(new MockResponse($body, ['http_code' => $status, 'response_headers' => ['content-type' => $contentType]])))
            ->request('GET', 'https://api.example.com/test');
    }

    private function endpointCode(string $endpoint): string
    {
        return $this->generatedCode('Endpoint/' . $endpoint . '.php');
    }

    private function generatedCode(string $file): string
    {
        $code = file_get_contents(self::$generatedFixtureDirectories[0] . '/' . $file);
        self::assertIsString($code);

        return $code;
    }
}
