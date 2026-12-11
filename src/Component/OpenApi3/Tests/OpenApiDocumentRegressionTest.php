<?php

namespace Jane\Component\OpenApi3\Tests;

use Jane\Component\OpenApiCommon\Tests\InlineSpecGenerationTrait;
use Jane\Component\OpenApiRuntime\Client\Plugin\AuthenticationRegistry;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * How the generator reads the OpenAPI 3.0 document itself: servers, methods,
 * operation documentation and authentication.
 */
class OpenApiDocumentRegressionTest extends TestCase
{
    use InlineSpecGenerationTrait;

    private const NAMESPACE = 'Jane\Component\OpenApi3\Tests\OpenApiDocumentGenerated';

    protected function tearDown(): void
    {
        $this->removeInlineSpecDirectories();
    }

    public static function serverProvider(): \Generator
    {
        yield 'port in the server URL' => [
            [['url' => 'http://api.example.com:8080/v1']], null, null,
            'http://api.example.com:8080/v1/pets',
        ];
        yield 'server variables' => [
            [['url' => '{scheme}://api.example.com:{port}/{version}', 'variables' => [
                'scheme' => ['default' => 'http'],
                'port' => ['default' => '8443'],
                'version' => ['default' => 'v2'],
            ]]], null, null,
            'http://api.example.com:8443/v2/pets',
        ];
        yield 'port variable without placeholder' => [
            [['url' => 'http://api.example.com', 'variables' => ['port' => ['default' => '8024']]]], null, null,
            'http://api.example.com:8024/pets',
        ];
        yield 'relative URL of a document read from a file' => [
            [['url' => '/v1']], null, null,
            'https://base.example.com/v1/pets',
        ];
        yield 'path item server' => [
            [['url' => 'https://api.example.com/v1']], [['url' => 'https://files.example.com/f']], null,
            'https://files.example.com/f/pets',
        ];
        yield 'operation server over the path item one' => [
            [['url' => 'https://api.example.com/v1']], [['url' => 'https://files.example.com/f']], [['url' => 'https://uploads.example.com']],
            'https://uploads.example.com/pets',
        ];
        yield 'relative operation server' => [
            [['url' => 'https://api.example.com/v1']], null, [['url' => '/v2']],
            'https://api.example.com/v2/pets',
        ];
    }

    /**
     * @param list<array<string, mixed>>      $servers
     * @param list<array<string, mixed>>|null $pathServers
     * @param list<array<string, mixed>>|null $operationServers
     */
    #[DataProvider('serverProvider')]
    public function testServers(array $servers, ?array $pathServers, ?array $operationServers, string $expectedUrl): void
    {
        $namespace = self::NAMESPACE . '\Servers' . bin2hex(random_bytes(4));
        $operation = ['operationId' => 'listPets', 'responses' => ['200' => ['description' => 'OK']]];
        if (null !== $operationServers) {
            $operation['servers'] = $operationServers;
        }
        $pathItem = ['get' => $operation];
        if (null !== $pathServers) {
            $pathItem['servers'] = $pathServers;
        }

        [$exitCode, $output] = $this->generateFromSpec([
            'openapi' => '3.0.3',
            'info' => ['title' => 'Servers', 'version' => '1.0.0'],
            'servers' => $servers,
            'paths' => ['/pets' => $pathItem],
        ], $namespace);
        self::assertSame(0, $exitCode, $output);

        $clientClass = self::generatedClass($namespace, 'Client');
        $endpointClass = self::generatedClass($namespace, 'Endpoint\ListPets');
        // Client::create() used to throw on a relative server URL.
        $client = $clientClass::create($this->recordingHttpClient('https://base.example.com'));
        $client->executeRawEndpoint(new $endpointClass());

        self::assertSame($expectedUrl, $this->sentRequests[0]['url']);
    }

    public function testTraceOperationIsGenerated(): void
    {
        $namespace = self::NAMESPACE . '\Trace';
        [$exitCode, $output] = $this->generateFromSpec([
            'openapi' => '3.0.3',
            'info' => ['title' => 'Trace', 'version' => '1.0.0'],
            'servers' => [['url' => 'https://api.example.com']],
            'paths' => ['/echo' => ['trace' => ['operationId' => 'traceEcho', 'responses' => ['200' => ['description' => 'OK']]]]],
        ], $namespace);
        self::assertSame(0, $exitCode, $output);

        $clientClass = self::generatedClass($namespace, 'Client');
        $endpointClass = self::generatedClass($namespace, 'Endpoint\TraceEcho');
        self::assertTrue(method_exists($clientClass, 'traceEcho'));
        self::assertSame('TRACE', (new $endpointClass())->getMethod());

        $clientClass::create($this->recordingHttpClient())->executeRawEndpoint(new $endpointClass());
        self::assertSame('TRACE', $this->sentRequests[0]['method']);
        self::assertSame('https://api.example.com/echo', $this->sentRequests[0]['url']);
    }

    public function testOperationSummaryDescriptionAndDeprecation(): void
    {
        $namespace = self::NAMESPACE . '\Docs';
        [$exitCode, $output] = $this->generateFromSpec([
            'openapi' => '3.0.3',
            'info' => ['title' => 'Docs', 'version' => '1.0.0'],
            'paths' => [
                '/items' => ['get' => [
                    'operationId' => 'listItems',
                    'summary' => 'List the items',
                    'description' => 'Every item, without parameters.',
                    'deprecated' => true,
                    'responses' => ['200' => ['description' => 'OK']],
                ]],
                '/items/{id}' => ['get' => [
                    'operationId' => 'getItem',
                    'summary' => 'Same text',
                    'description' => 'Same text',
                    'parameters' => [['name' => 'id', 'in' => 'path', 'required' => true, 'schema' => ['type' => 'string']]],
                    'responses' => ['200' => ['description' => 'OK']],
                ]],
            ],
        ], $namespace);
        self::assertSame(0, $exitCode, $output);

        $clientDoc = (string) preg_replace('/^\s+/m', ' ', (string) (new \ReflectionMethod(self::generatedClass($namespace, 'Client'), 'listItems'))->getDocComment());
        self::assertStringContainsString(" * List the items\n *\n * Every item, without parameters.\n *\n * @deprecated\n", $clientDoc);
        self::assertStringContainsString('@deprecated', (string) (new \ReflectionClass(self::generatedClass($namespace, 'Endpoint\ListItems')))->getDocComment());

        $constructorDoc = (string) (new \ReflectionMethod(self::generatedClass($namespace, 'Endpoint\GetItem'), '__construct'))->getDocComment();
        self::assertSame(1, substr_count($constructorDoc, 'Same text'), 'A description repeating the summary is written once.');
        self::assertFalse((new \ReflectionClass(self::generatedClass($namespace, 'Endpoint\GetItem')))->getDocComment());
    }

    public function testUnsupportedAuthenticationsAreReported(): void
    {
        $namespace = self::NAMESPACE . '\Auth';
        [$exitCode, $output] = $this->generateFromSpec([
            'openapi' => '3.0.3',
            'info' => ['title' => 'Auth', 'version' => '1.0.0'],
            'servers' => [['url' => 'https://api.example.com']],
            'paths' => ['/me' => ['get' => [
                'operationId' => 'getMe',
                'security' => [['session' => []]],
                'parameters' => [['name' => 'theme', 'in' => 'cookie', 'schema' => ['type' => 'string']]],
                'responses' => ['200' => ['description' => 'OK']],
            ]]],
            'components' => ['securitySchemes' => [
                'session' => ['type' => 'apiKey', 'in' => 'cookie', 'name' => 'SESSION'],
                'oauth' => ['type' => 'oauth2', 'flows' => ['clientCredentials' => ['tokenUrl' => 'https://auth.example.com/token', 'scopes' => []]]],
                'oidc' => ['type' => 'openIdConnect', 'openIdConnectUrl' => 'https://auth.example.com/.well-known/openid-configuration'],
                'digest' => ['type' => 'http', 'scheme' => 'digest'],
            ]],
        ], $namespace);
        self::assertSame(0, $exitCode, $output);

        self::assertStringContainsString('The security scheme "oauth" (type "oauth2") is not supported', $output);
        self::assertStringContainsString('The security scheme "oidc" (type "openIdConnect") is not supported', $output);
        self::assertStringContainsString('The security scheme "digest" uses the HTTP "Digest" authentication scheme, which is not supported', $output);

        // The cookie API key is added to the cookies of the endpoint.
        $clientClass = self::generatedClass($namespace, 'Client');
        $authenticationClass = self::generatedClass($namespace, 'Authentication\SessionAuthentication');
        $client = $clientClass::create($this->recordingHttpClient(), [new AuthenticationRegistry([new $authenticationClass('s3cr3t')])]);
        $client->getMe(['theme' => 'dark']);

        self::assertSame('theme=dark; SESSION=s3cr3t', $this->lastRequestHeader('Cookie'));
    }

    /**
     * @return iterable<string, array{string, string}>
     */
    public static function cookieApiKeyProvider(): iterable
    {
        yield 'base64 key' => ['ab+c/d==', 'theme=dark; SESSION=ab+c/d=='];
        yield 'key adding a cookie' => ['v; x=1', 'theme=dark; SESSION=v%3B%20x=1'];
        yield 'key with other bytes a cookie value cannot hold' => ['a,"b"\\' . "\t\u{e9}", 'theme=dark; SESSION=a%2C%22b%22%5C%09%C3%A9'];
    }

    /**
     * The bytes a cookie value cannot hold are percent encoded: the API key
     * cannot add cookies to the request.
     */
    #[DataProvider('cookieApiKeyProvider')]
    public function testCookieApiKeyIsEncoded(string $apiKey, string $expectedCookieHeader): void
    {
        $namespace = self::NAMESPACE . '\CookieApiKey' . bin2hex(random_bytes(4));
        [$exitCode, $output] = $this->generateFromSpec([
            'openapi' => '3.0.3',
            'info' => ['title' => 'Cookie API key', 'version' => '1.0.0'],
            'servers' => [['url' => 'https://api.example.com']],
            'paths' => ['/me' => ['get' => [
                'operationId' => 'getMe',
                'security' => [['session' => []]],
                'parameters' => [['name' => 'theme', 'in' => 'cookie', 'schema' => ['type' => 'string']]],
                'responses' => ['200' => ['description' => 'OK']],
            ]]],
            'components' => ['securitySchemes' => [
                'session' => ['type' => 'apiKey', 'in' => 'cookie', 'name' => 'SESSION'],
            ]],
        ], $namespace);
        self::assertSame(0, $exitCode, $output);

        $clientClass = self::generatedClass($namespace, 'Client');
        $authenticationClass = self::generatedClass($namespace, 'Authentication\SessionAuthentication');
        $client = $clientClass::create($this->recordingHttpClient(), [new AuthenticationRegistry([new $authenticationClass($apiKey)])]);
        $client->getMe(['theme' => 'dark']);

        self::assertSame($expectedCookieHeader, $this->lastRequestHeader('Cookie'));
    }
}
