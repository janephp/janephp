<?php

namespace Jane\Component\OpenApi2\Tests;

use Jane\Component\JsonSchemaRuntime\Exception\JaneExceptionInterface;
use Jane\Component\JsonSchemaRuntime\Exception\MalformedJsonException;
use Jane\Component\OpenApiCommon\Tests\GeneratedFixtureClientTrait;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpClient\MockHttpClient;
use Symfony\Component\HttpClient\Response\MockResponse;
use Symfony\Component\Serializer\Encoder\JsonEncoder;
use Symfony\Component\Serializer\Normalizer\ArrayDenormalizer;
use Symfony\Component\Serializer\Serializer;
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Contracts\HttpClient\ResponseInterface;

/**
 * The responses of an OpenAPI 2.0 client, like those of OpenAPI 3.x (see ResponseHandlingRuntimeTestCase): the
 * `default` response only covers the undeclared statuses and throws for a non-2xx one, every body keeps its value and
 * its type, malformed JSON always throws a MalformedJsonException, and an operation that only produces text/html
 * accepts it.
 */
class ResponseHandlingRuntimeTest extends TestCase
{
    use GeneratedFixtureClientTrait;

    private const NAMESPACE = 'Jane\Component\OpenApi2\Tests\ResponseHandlingRuntime';

    public static function setUpBeforeClass(): void
    {
        self::generateFixtureClient(__DIR__ . '/fixtures/response-handling', self::NAMESPACE);
    }

    public static function tearDownAfterClass(): void
    {
        self::removeGeneratedFixtureClients();
    }

    public function testTheDefaultResponseOnlyReturnsFor2xx(): void
    {
        self::assertInstanceOf(self::NAMESPACE . '\Model\Pet', $this->parse('GetDefaultModel', 200, '{"name":"Rex"}'));
        self::assertInstanceOf(self::NAMESPACE . '\Model\Error', $this->parse('GetDefaultModel', 201, '{"message":"Created"}'));
        self::assertNull($this->parse('DeleteDefaultEmpty', 204, ''));

        $exception = $this->parseException('GetDefaultModel', 500, '{"message":"Oops"}');
        self::assertInstanceOf(self::NAMESPACE . '\Exception\GetDefaultModelDefaultException', $exception);
        self::assertInstanceOf(self::NAMESPACE . '\Exception\DefaultException', $exception);
        self::assertSame(500, [$exception, 'getStatusCode']());
        self::assertSame('Oops', [$exception, 'getError']()->message);

        // Another content type, or no body: no model.
        $exception = $this->parseException('GetDefaultModel', 502, 'Bad gateway', 'text/plain');
        self::assertNull([$exception, 'getError']());

        $exception = $this->parseException('DeleteDefaultEmpty', 404, 'Not here');
        self::assertInstanceOf(self::NAMESPACE . '\Exception\DeleteDefaultEmptyDefaultException', $exception);
        self::assertSame('Not here', [$exception, 'getBody']());
        self::assertSame(404, [$exception, 'getStatusCode']());
    }

    public function testErrorsKeepTheirBody(): void
    {
        $exception = $this->parseException('GetTextError', 400, 'The name is too long', 'text/plain');
        self::assertInstanceOf(self::NAMESPACE . '\Exception\GetTextErrorBadRequestException', $exception);
        self::assertSame('The name is too long', [$exception, 'getBody']());

        $exception = $this->parseException('GetScalarError', 409, '"The name is taken"');
        self::assertInstanceOf(self::NAMESPACE . '\Exception\GetScalarErrorConflictException', $exception);
        self::assertSame('The name is taken', [$exception, 'getBody']());
    }

    public function testBodiesKeepTheirValueAndType(): void
    {
        self::assertEquals((object) ['a' => 1], $this->parse('GetSchemaless', 200, '{"a":1}'));
        self::assertSame(['rex' => 2], $this->parse('GetScalarMap', 200, '{"rex":2}'));

        $pets = $this->parse('GetMap', 200, '{"rex":{"name":"Rex"}}');
        self::assertSame(['rex'], array_keys($pets));
        self::assertInstanceOf(self::NAMESPACE . '\Model\Pet', $pets['rex']);

        $pages = $this->parse('GetNestedList', 200, '[[{"name":"Rex"}]]');
        self::assertInstanceOf(self::NAMESPACE . '\Model\Pet', $pages[0][0]);

        self::assertSame(2, $this->parse('GetNumber', 200, '2'));
        self::assertNull($this->parse('GetNumber', 200, 'null'));
    }

    public function testTheDocblocks(): void
    {
        self::assertStringContainsString("@return mixed\n", $this->generatedCode('Endpoint/GetSchemaless.php'));
        self::assertStringContainsString("@return float|int|null\n", $this->generatedCode('Endpoint/GetNumber.php'));
        self::assertStringContainsString('@return array<string, int>', $this->generatedCode('Endpoint/GetScalarMap.php'));
        self::assertStringContainsString('@return array<string, \\' . self::NAMESPACE . '\Model\Pet>', $this->generatedCode('Endpoint/GetMap.php'));
        self::assertStringContainsString('@return \\' . self::NAMESPACE . '\Model\Pet[][]', $this->generatedCode('Endpoint/GetNestedList.php'));
        self::assertStringNotContainsString('[][]', $this->generatedCode('Exception/GetListBadRequestException.php'));
    }

    /**
     * @return iterable<string, array{string, int}>
     */
    public static function malformedJsonProvider(): iterable
    {
        yield 'a model' => ['GetDefaultModel', 200];
        yield 'the model of an error' => ['GetDefaultModel', 500];
        yield 'a list of models' => ['GetList', 200];
        yield 'a list of models of an error' => ['GetList', 400];
        yield 'a decoded scalar' => ['GetNumber', 200];
        yield 'a decoded scalar of an error' => ['GetScalarError', 409];
    }

    #[DataProvider('malformedJsonProvider')]
    public function testMalformedJsonAlwaysThrowsAMalformedJsonException(string $endpoint, int $status): void
    {
        $exception = $this->parseException($endpoint, $status, '{"broken": ');

        self::assertInstanceOf(MalformedJsonException::class, $exception);
        self::assertInstanceOf(JaneExceptionInterface::class, $exception);
    }

    public function testAnOperationThatOnlyProducesHtmlAcceptsIt(): void
    {
        $headers = [];
        $client = (self::NAMESPACE . '\Client')::create(new MockHttpClient(static function (string $method, string $url, array $options) use (&$headers): MockResponse {
            $headers = $options['normalized_headers'];

            return new MockResponse('<p>Hi</p>', ['response_headers' => ['content-type' => 'text/html']]);
        }));

        self::assertSame('<p>Hi</p>', $client->getHtml());
        self::assertSame(['Accept: text/html'], $headers['accept']);
    }

    private function parse(string $endpoint, int $status, string $body, string $contentType = 'application/json'): mixed
    {
        $endpointClass = self::NAMESPACE . '\Endpoint\\' . $endpoint;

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
        $normalizerClass = self::fqcn('Normalizer\JaneObjectNormalizer');

        return new Serializer([new ArrayDenormalizer(), new $normalizerClass()], [new JsonEncoder()]);
    }

    private static function response(int $status, string $body, string $contentType): ResponseInterface
    {
        return (new MockHttpClient(new MockResponse($body, ['http_code' => $status, 'response_headers' => ['content-type' => $contentType]])))
            ->request('GET', 'https://api.example.com/test');
    }

    /**
     * The class names are built at runtime: the generated classes are no part of the analysed code.
     */
    private static function fqcn(string $class): string
    {
        return self::NAMESPACE . '\\' . $class;
    }

    private function generatedCode(string $file): string
    {
        $code = file_get_contents(self::$generatedFixtureDirectories[0] . '/' . $file);
        self::assertIsString($code);

        return $code;
    }
}
