<?php

namespace Jane\Component\OpenApi31\Tests;

use Jane\Component\OpenApiCommon\Tests\GeneratedFixtureClientTrait;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpClient\MockHttpClient;
use Symfony\Component\HttpClient\Response\MockResponse;
use Symfony\Component\OptionsResolver\Exception\InvalidOptionsException;
use Symfony\Component\OptionsResolver\Exception\UndefinedOptionsException;

/**
 * Non-body parameters are sent the way the OpenAPI 3.1 specification describes them: cookies,
 * `number`, `content`, header and path styles, `[]` names, `allowReserved`, `x-jane-skip-validation`,
 * the ignored headers and the operation parameters overriding the path item ones.
 */
class ParameterSerializationRuntimeTest extends TestCase
{
    use GeneratedFixtureClientTrait;

    protected const NAMESPACE = 'Jane\Component\OpenApi31\Tests\ParameterSerializationRuntime';
    protected const FIXTURE = __DIR__ . '/fixtures/parameter-serialization';

    /** @var list<array{method: string, url: string, headers: array<string, string>}> */
    private array $requests = [];

    public static function setUpBeforeClass(): void
    {
        self::generateFixtureClient(static::FIXTURE, static::NAMESPACE);
    }

    public static function tearDownAfterClass(): void
    {
        self::removeGeneratedFixtureClients();
    }

    public function testCookieParametersAreSentInTheCookieHeader(): void
    {
        $this->createClient()->getCookies(['session' => 'a b;c', 'ids' => [1, 2], 'prefs' => ['lang' => 'fr', 'theme' => 'dark']]);

        self::assertSame('session=a%20b%3Bc; ids=1,2; prefs=lang,fr,theme,dark', $this->requests[0]['headers']['cookie']);
    }

    public function testNoCookieHeaderWithoutCookie(): void
    {
        $this->createClient()->getContent(['a' => 1]);

        self::assertArrayNotHasKey('cookie', $this->requests[0]['headers']);
    }

    public function testNumberParametersAcceptFloatsAndInts(): void
    {
        $client = $this->createClient();
        $client->getNumbers(1.5, ['amount' => 2.25]);
        $client->getNumbers(2, ['amount' => 3]);

        self::assertSame('https://api.example.com/numbers/1.5?amount=2.25', $this->requests[0]['url']);
        self::assertSame('https://api.example.com/numbers/2?amount=3', $this->requests[1]['url']);
    }

    public function testContentParametersAreJsonEncoded(): void
    {
        $this->createClient()->getContent(['a' => 1], ['q' => ['b' => [1, 2]]], ['X-Filter' => ['c' => true]], ['pref' => ['x', 'y']]);

        self::assertSame('https://api.example.com/content/%7B%22a%22%3A1%7D?q=%7B%22b%22%3A%5B1%2C2%5D%7D', $this->requests[0]['url']);
        self::assertSame('{"c":true}', $this->requests[0]['headers']['x-filter']);
        self::assertSame('pref=%5B%22x%22%2C%22y%22%5D', $this->requests[0]['headers']['cookie']);
    }

    public function testContentParameterModelsAreSerialized(): void
    {
        $this->createClient()->getContentModels(
            $this->filter(1, ['x', 'y']),
            ['f' => $this->filter(2), 'fs' => [$this->filter(3), $this->filter(4, ['z'])]],
            ['X-Filter-Model' => $this->filter(5, ['a/b'])],
            ['saved' => $this->filter(6)]
        );

        self::assertSame('https://api.example.com/content-models/' . rawurlencode('{"a":1,"tags":["x","y"]}') . '?f=' . rawurlencode('{"a":2}') . '&fs=' . rawurlencode('[{"a":3},{"a":4,"tags":["z"]}]'), $this->requests[0]['url']);
        self::assertSame('{"a":5,"tags":["a\/b"]}', $this->requests[0]['headers']['x-filter-model']);
        self::assertSame('saved=' . rawurlencode('{"a":6}'), $this->requests[0]['headers']['cookie']);
    }

    public function testEmptyModelIsSentAsJsonObject(): void
    {
        $filterClass = static::NAMESPACE . '\Model\Filter';
        $this->createClient()->getContentModels(new $filterClass(), ['f' => new $filterClass(), 'fs' => [new $filterClass()]]);

        self::assertSame('https://api.example.com/content-models/%7B%7D?f=%7B%7D&fs=%5B%7B%7D%5D', $this->requests[0]['url']);
    }

    public function testContentParameterModelArgumentIsTyped(): void
    {
        $filterClass = static::NAMESPACE . '\Model\Filter';
        foreach ([[static::NAMESPACE . '\Endpoint\GetContentModels', '__construct'], [static::NAMESPACE . '\Client', 'getContentModels']] as [$class, $method]) {
            self::assertSame($filterClass, (string) (new \ReflectionMethod($class, $method))->getParameters()[0]->getType());
        }

        $this->expectException(InvalidOptionsException::class);
        $this->createClient()->getContentModels($this->filter(1), ['f' => ['a' => 2]]);
    }

    public function testModelWithoutSerializerThrows(): void
    {
        $endpointClass = static::NAMESPACE . '\Endpoint\GetContentModels';
        $endpoint = new $endpointClass($this->filter(1), ['f' => $this->filter(2)]);

        $this->expectException(\LogicException::class);
        $this->expectExceptionMessage('The "f" parameter holds a model');
        $endpoint->getQueryString();
    }

    public function testNonJsonContentParameterRejectsModel(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->createClient()->getContentModels($this->filter(1), [], ['X-Problem' => $this->filter(2)]);
    }

    public function testWhitelistedPathsKeepTheModelsOfContentParameters(): void
    {
        $namespace = static::NAMESPACE . 'Whitelisted';
        self::generateFixtureClient(static::FIXTURE, $namespace, ['whitelisted-paths' => ['^/content-models/']]);

        // the model is only referenced by the content parameters of the whitelisted operation
        self::assertTrue(class_exists($namespace . '\Model\Filter'));
        self::assertFalse(class_exists($namespace . '\Endpoint\GetCookies'));
    }

    public function testArrayAndObjectHeadersUseTheSimpleStyle(): void
    {
        $this->createClient()->getHeaders(['X-List' => ['a', 'b'], 'X-Object' => ['R' => 100, 'G' => 200], 'X-Exploded' => ['R' => 100, 'G' => 200]]);

        self::assertSame('a,b', $this->requests[0]['headers']['x-list']);
        self::assertSame('R,100,G,200', $this->requests[0]['headers']['x-object']);
        self::assertSame('R=100,G=200', $this->requests[0]['headers']['x-exploded']);
    }

    public function testExplodedMatrixObjectDropsTheParameterName(): void
    {
        $client = $this->createClient();
        $client->getMatrix(['R' => 100, 'G' => 200]);
        $client->getMatrixList(['blue', 'black']);

        self::assertSame('https://api.example.com/matrix/;R=100;G=200', $this->requests[0]['url']);
        self::assertSame('https://api.example.com/matrix-list/;color=blue;color=black', $this->requests[1]['url']);
    }

    public function testExplodedDelimitedStylesRepeatTheName(): void
    {
        $this->createClient()->getDelimited(['pipes' => ['a', 'b'], 'spaces' => ['c', 'd'], 'joined' => ['e', 'f']]);

        self::assertSame('https://api.example.com/delimited?pipes=a&pipes=b&spaces=c&spaces=d&joined=e%7Cf', $this->requests[0]['url']);
    }

    public function testBracketSuffixIsKeptOnTheWire(): void
    {
        $this->createClient()->getBrackets(['tags' => ['a', 'b'], 'single' => 'x']);

        self::assertSame('https://api.example.com/brackets?tags%5B%5D=a&tags%5B%5D=b&single%5B%5D=x', $this->requests[0]['url']);
    }

    public function testAllowReservedKeepsReservedCharactersOnly(): void
    {
        $this->createClient()->getReserved(['reserved' => 'a/b&c#d e%', 'reservedList' => ['x:y', 'z&'], 'plain' => 'a/b']);

        self::assertSame('https://api.example.com/reserved?reserved=a/b%26c%23d%20e%25&reservedList=x:y,z%26&plain=a%2Fb', $this->requests[0]['url']);
    }

    public function testMapQueryParameterIsExploded(): void
    {
        $this->createClient()->getMap(['filter' => ['color' => 'red', 'size' => 'XL']]);

        self::assertSame('https://api.example.com/map?color=red&size=XL', $this->requests[0]['url']);
    }

    public function testSkippedValidationAcceptsAnyValue(): void
    {
        $client = $this->createClient();
        $client->getSkipped(['free' => 'not-an-integer'], ['X-Free' => 'anything']);
        $client->getSkipped();

        self::assertSame('https://api.example.com/skipped?free=not-an-integer', $this->requests[0]['url']);
        self::assertSame('anything', $this->requests[0]['headers']['x-free']);
        self::assertSame('https://api.example.com/skipped', $this->requests[1]['url']);
    }

    public function testAcceptContentTypeAndAuthorizationHeaderParametersAreIgnored(): void
    {
        $endpoint = new \ReflectionMethod(static::NAMESPACE . '\Endpoint\GetIgnoredHeaders', '__construct');
        $documentation = (string) $endpoint->getDocComment();
        self::assertStringNotContainsString('Accept', $documentation);
        self::assertStringNotContainsString('content-type', $documentation);
        self::assertStringNotContainsString('Authorization', $documentation);
        self::assertStringContainsString('X-Kept', $documentation);

        $client = $this->createClient();
        $client->getIgnoredHeaders(['X-Kept' => 'yes']);
        self::assertSame('yes', $this->requests[0]['headers']['x-kept']);

        $this->expectException(UndefinedOptionsException::class);
        $client->getIgnoredHeaders(['Authorization' => 'Bearer token']);
    }

    public function testOperationParametersOverrideThePathItemOnes(): void
    {
        $method = new \ReflectionMethod(static::NAMESPACE . '\Client', 'getOverride');
        self::assertSame(['id', 'queryParameters', 'headerParameters'], array_map(static fn (\ReflectionParameter $parameter): string => $parameter->getName(), $method->getParameters()));
        self::assertSame('string', (string) $method->getParameters()[0]->getType());

        // the operation `limit` query parameter is an optional string, the path item one a required integer
        $this->createClient()->getOverride('abc', ['limit' => 'ten', 'q' => 'x'], ['limit' => 5]);

        self::assertSame('https://api.example.com/override/abc?limit=ten&q=x', $this->requests[0]['url']);
        self::assertSame('5', $this->requests[0]['headers']['limit']);
    }

    /**
     * @param list<string>|null $tags
     */
    private function filter(int $a, ?array $tags = null): object
    {
        $filterClass = static::NAMESPACE . '\Model\Filter';
        $filter = new $filterClass();
        $filter->a = $a;
        if (null !== $tags) {
            $filter->tags = $tags;
        }

        return $filter;
    }

    private function createClient(): object
    {
        $httpClient = new MockHttpClient(function (string $method, string $url, array $options): MockResponse {
            $headers = [];
            foreach ($options['headers'] ?? [] as $header) {
                [$name, $value] = explode(':', $header, 2);
                $headers[strtolower($name)] = trim($value);
            }

            $this->requests[] = ['method' => $method, 'url' => $url, 'headers' => $headers];

            return new MockResponse('', ['http_code' => 204]);
        }, 'https://api.example.com');

        return (static::NAMESPACE . '\Client')::create($httpClient);
    }
}
