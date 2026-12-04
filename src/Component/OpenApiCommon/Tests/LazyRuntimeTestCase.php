<?php

namespace Jane\Component\OpenApiCommon\Tests;

use Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException;
use Jane\Component\OpenApiRuntime\Client\Exception\LazyResponseMismatchException;
use Jane\Component\OpenApiRuntime\Client\GhostFactory;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpClient\MockHttpClient;
use Symfony\Component\HttpClient\Response\MockResponse;

/**
 * Runtime coverage of the lazy fetch mode and of the serializer of a generated client, on the
 * `lazy-runtime` and `lazy-runtime-lenient` fixtures of each OpenAPI version.
 *
 * A lazy ghost proxy has its class fixed before the request is sent: an endpoint whose success
 * response can parse to null, an enum case, a subclass or another union branch runs eagerly.
 */
abstract class LazyRuntimeTestCase extends TestCase
{
    /** @var list<array{string, string}> */
    private static array $requests = [];

    /**
     * The namespace of the `lazy-runtime` fixture, `…\Expected\LazyRuntime`.
     */
    abstract protected static function fixtureNamespace(): string;

    /**
     * The fixtures directory of the component.
     */
    abstract protected static function fixturesDirectory(): string;

    public static function setUpBeforeClass(): void
    {
        $namespace = static::fixtureNamespace();
        $directory = static::fixturesDirectory();

        spl_autoload_register(static function (string $class) use ($namespace, $directory): void {
            foreach ([$namespace . 'Lenient' => 'lazy-runtime-lenient', $namespace => 'lazy-runtime'] as $prefix => $fixture) {
                if (str_starts_with($class, $prefix . '\\')) {
                    $file = $directory . '/' . $fixture . '/expected/' . str_replace('\\', '/', substr($class, \strlen($prefix) + 1)) . '.php';
                    if (is_file($file)) {
                        require_once $file;
                    }

                    return;
                }
            }
        });
    }

    protected function setUp(): void
    {
        self::$requests = [];
    }

    protected static function client(int $status = 200, string $body = '', bool $lenient = false): object
    {
        $mock = new MockHttpClient(static function (string $method, string $url, array $options) use ($status, $body): MockResponse {
            self::$requests[] = [$method, $options['body'] ?? ''];

            return new MockResponse($body, ['http_code' => $status, 'response_headers' => ['Content-Type' => 'application/json']]);
        });

        return (static::fixtureNamespace() . ($lenient ? 'Lenient' : '') . '\Client')::create($mock);
    }

    protected static function model(string $name): string
    {
        return static::fixtureNamespace() . '\Model\\' . $name;
    }

    protected static function endpoint(string $name, mixed ...$arguments): object
    {
        return new (static::fixtureNamespace() . '\Endpoint\\' . $name)(...$arguments);
    }

    protected static function skipWithoutGhosts(): void
    {
        if (!GhostFactory::canCreate()) {
            self::markTestSkipped('native lazy objects require PHP >= 8.4');
        }
    }

    public function testAdditionalPropertiesSurviveALazyFetch(): void
    {
        self::skipWithoutGhosts();
        self::assertSame(self::model('Extras'), self::endpoint('GetExtras')->getTargetClass());

        $proxy = self::client(200, '{"name":"Rex","color":"brown","tags":{"a":1}}')->getExtras();

        self::assertTrue((new \ReflectionClass($proxy))->isUninitializedLazyObject($proxy));
        self::assertSame([], self::$requests, 'lazy mode must not send anything before access.');
        self::assertSame('Rex', $proxy->name);
        self::assertSame('brown', $proxy['color']);
        self::assertSame(['name' => 'Rex', 'color' => 'brown', 'tags' => ['a' => 1]], $proxy->toArray());
    }

    public function testAResponseThatCanBeNullRunsEagerly(): void
    {
        self::assertNull(self::endpoint('GetCached')->getTargetClass(), 'a 304 parses to null, which no proxy can be.');

        self::assertNull(self::client(304)->getCached());

        $extras = self::client(200, '{"name":"Rex"}')->getCached();
        self::assertInstanceOf(self::model('Extras'), $extras);
        if (GhostFactory::canCreate()) {
            self::assertFalse((new \ReflectionClass($extras))->isUninitializedLazyObject($extras));
        }
        self::assertSame('Rex', $extras->name);
    }

    public function testAnUndeclaredStatusReturnsNullWithoutThrowUnexpectedStatusCode(): void
    {
        self::assertNull((new (static::fixtureNamespace() . 'Lenient\Endpoint\GetPet')())->getTargetClass());

        self::assertNull(self::client(418, '{"error":"teapot"}', true)->getPet());
        self::assertInstanceOf(static::fixtureNamespace() . 'Lenient\Model\Pet', self::client(200, '{"name":"Rex"}', true)->getPet());
    }

    /**
     * A client generated before null responses ran eagerly still proxies them: the proxy
     * throws a clear exception holding the parsed value instead of an empty model.
     */
    public function testAProxyOfAClientNotRegeneratedThrowsOnAMismatchingResponse(): void
    {
        self::skipWithoutGhosts();

        // The endpoint as generated before: its target class ignores the 304.
        $legacyEndpoint = eval(\sprintf(
            'return new class extends \\%s { public function getTargetClass(): ?string { return \\%s::class; } };',
            static::fixtureNamespace() . '\Endpoint\GetCached',
            self::model('Extras'),
        ));
        $proxy = self::client(304)->executeEndpoint($legacyEndpoint);

        self::assertInstanceOf(self::model('Extras'), $proxy);

        try {
            $proxy->name;
            self::fail('Expected a LazyResponseMismatchException.');
        } catch (LazyResponseMismatchException $exception) {
            self::assertNull($exception->getValue());
        }
    }

    public function testAnEnumResponseGivesAnEnumCase(): void
    {
        self::assertNull(self::endpoint('GetStatus')->getTargetClass(), 'an enum cannot be a lazy ghost.');

        self::assertSame(\constant(self::model('Status') . '::Active'), self::client(200, '"active"')->getStatus());
    }

    public function testAnEnumRequestBodyIsSent(): void
    {
        $status = self::client(200, '"active"')->putStatus(\constant(self::model('Status') . '::Inactive'));

        self::assertSame([['PUT', '"inactive"']], self::$requests);
        self::assertSame(\constant(self::model('Status') . '::Active'), $status);
    }

    public function testFreeFormObjectBodiesAreSent(): void
    {
        $client = self::client(204);

        $client->postFreeForm((object) ['a' => 1, 'nested' => (object) ['b' => [(object) []]], 'empty' => new \stdClass()]);
        $client->postFreeForm(new \stdClass());
        $client->postAlias((object) ['a' => 1]);
        $client->postMap((object) ['a' => 'x']);
        $client->postMap(new \stdClass());

        self::assertSame([
            ['POST', '{"a":1,"nested":{"b":[{}]},"empty":{}}'],
            ['POST', '{}'],
            ['POST', '{"a":1}'],
            ['POST', '{"a":"x"}'],
            ['POST', '{}'],
        ], self::$requests);
    }

    public function testDatesKeepFractionalSecondsAndAcceptLowercaseDesignators(): void
    {
        $event = new (self::model('Event'))();
        $event->name = 'launch';
        $event->at = new \DateTime('2024-01-01T10:00:00.123456+00:00');

        $parsed = self::client(200, '{"name":"launch","at":"2024-01-01t10:00:00z"}')->postEvent($event);

        self::assertSame([['POST', '{"name":"launch","at":"2024-01-01T10:00:00.123456+00:00"}']], self::$requests);
        self::assertSame('2024-01-01T10:00:00+00:00', $parsed->at->format(\DateTimeInterface::RFC3339));

        $event->at = new \DateTime('2024-01-01T10:00:00+00:00');
        self::$requests = [];
        self::client(200, '{"name":"launch","at":"2024-01-01T10:00:00Z"}')->postEvent($event);

        self::assertSame([['POST', '{"name":"launch","at":"2024-01-01T10:00:00+00:00"}']], self::$requests, 'a date without fractional seconds keeps the historical wire format.');
    }

    public function testAnUninitializedRequiredPropertyThrowsAJaneException(): void
    {
        $event = new (self::model('Event'))();
        $event->name = 'launch';

        try {
            self::client(200)->postEvent($event);
            self::fail('Expected an UninitializedPropertyException.');
        } catch (UninitializedPropertyException $exception) {
            self::assertSame(self::model('Event'), $exception->getClass());
            self::assertSame('at', $exception->getProperty());
        }

        self::assertSame([], self::$requests);
    }
}
