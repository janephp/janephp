<?php

namespace Jane\Component\OpenApi31\Tests;

use Jane\Component\OpenApiCommon\Console\Loader\OpenApiMatcher;
use Jane\Component\OpenApiCommon\Exception\UnsupportedOpenApiVersionException;
use Jane\Component\OpenApiCommon\Tests\InlineSpecGenerationTrait;
use PHPUnit\Framework\TestCase;

/**
 * How the generator reads the OpenAPI 3.1 document itself: version, servers,
 * methods, operation documentation and authentication.
 */
class OpenApiDocumentRegressionTest extends TestCase
{
    use InlineSpecGenerationTrait;

    private const NAMESPACE = 'Jane\Component\OpenApi31\Tests\OpenApiDocumentGenerated';

    protected function tearDown(): void
    {
        $this->removeInlineSpecDirectories();
    }

    public function testServersAndTraceOperation(): void
    {
        $namespace = self::NAMESPACE . '\Servers';
        [$exitCode, $output] = $this->generateFromSpec([
            'openapi' => '3.1.0',
            'info' => ['title' => 'Servers', 'version' => '1.0.0'],
            'servers' => [['url' => '{scheme}://api.example.com:{port}/v1', 'variables' => [
                'scheme' => ['default' => 'http'],
                'port' => ['default' => '8080'],
            ]]],
            'paths' => [
                '/echo' => ['trace' => ['operationId' => 'traceEcho', 'responses' => ['200' => ['description' => 'OK']]]],
                '/files' => [
                    'servers' => [['url' => 'https://files.example.com']],
                    'post' => ['operationId' => 'uploadFile', 'responses' => ['200' => ['description' => 'OK']]],
                ],
            ],
        ], $namespace);
        self::assertSame(0, $exitCode, $output);

        $clientClass = self::generatedClass($namespace, 'Client');
        $client = $clientClass::create($this->recordingHttpClient());
        $traceClass = self::generatedClass($namespace, 'Endpoint\TraceEcho');
        $uploadClass = self::generatedClass($namespace, 'Endpoint\UploadFile');
        $client->executeRawEndpoint(new $traceClass());
        $client->executeRawEndpoint(new $uploadClass());

        self::assertSame(['TRACE', 'http://api.example.com:8080/v1/echo'], [$this->sentRequests[0]['method'], $this->sentRequests[0]['url']]);
        self::assertSame('https://files.example.com/files', $this->sentRequests[1]['url']);
    }

    public function testServerVariableWithoutDefaultIsReported(): void
    {
        [$exitCode, $output] = $this->generateFromSpec([
            'openapi' => '3.1.0',
            'info' => ['title' => 'Variable', 'version' => '1.0.0'],
            'servers' => [['url' => 'https://{region}.example.com', 'variables' => ['region' => ['enum' => ['eu', 'us']]]]],
            'paths' => ['/pets' => ['get' => ['operationId' => 'listPets', 'responses' => ['200' => ['description' => 'OK']]]]],
        ], self::NAMESPACE . '\Variable');

        self::assertSame(0, $exitCode, $output);
        self::assertStringContainsString('The server URL "https://{region}.example.com" uses the variable(s) "region" without a default value', $output);
    }

    public function testOpenApi32IsGeneratedAs31WithAWarning(): void
    {
        $namespace = self::NAMESPACE . '\Version32';
        [$exitCode, $output] = $this->generateFromSpec([
            'openapi' => '3.2.0',
            'info' => ['title' => 'Version', 'version' => '1.0.0'],
            'paths' => ['/pets' => ['get' => ['operationId' => 'listPets', 'responses' => ['200' => ['description' => 'OK']]]]],
        ], $namespace);

        self::assertSame(0, $exitCode, $output);
        self::assertStringContainsString('OpenAPI 3.2.0 is generated as OpenAPI 3.1: the features added in OpenAPI 3.2 are ignored.', $output);
        self::assertTrue(method_exists(self::generatedClass($namespace, 'Client'), 'listPets'));
    }

    public function testOpenApi4IsRejectedExplicitly(): void
    {
        $file = tempnam(sys_get_temp_dir(), 'jane-openapi4-');
        file_put_contents($file, json_encode(['openapi' => '4.0.0', 'info' => ['title' => 'Version', 'version' => '1.0.0'], 'paths' => []]));

        try {
            $this->expectException(UnsupportedOpenApiVersionException::class);
            $this->expectExceptionMessage('OpenAPI 4.0.0 is not supported');

            (new OpenApiMatcher())->match($file);
        } finally {
            unlink($file);
        }
    }

    public function testUnsupportedAuthenticationsAreReported(): void
    {
        [$exitCode, $output] = $this->generateFromSpec([
            'openapi' => '3.1.0',
            'info' => ['title' => 'Auth', 'version' => '1.0.0'],
            'paths' => ['/me' => ['get' => ['operationId' => 'getMe', 'responses' => ['200' => ['description' => 'OK']]]]],
            'components' => ['securitySchemes' => [
                'mtls' => ['type' => 'mutualTLS'],
                'oauth' => ['type' => 'oauth2', 'flows' => ['clientCredentials' => ['tokenUrl' => 'https://auth.example.com/token', 'scopes' => []]]],
                'digest' => ['type' => 'http', 'scheme' => 'digest'],
            ]],
        ], self::NAMESPACE . '\Auth');

        self::assertSame(0, $exitCode, $output);
        self::assertStringContainsString('The security scheme "mtls" (type "mutualTLS") is not supported', $output);
        self::assertStringContainsString('The security scheme "oauth" (type "oauth2") is not supported', $output);
        self::assertStringContainsString('The security scheme "digest" uses the HTTP "Digest" authentication scheme', $output);
    }

    public function testDescriptionOfAnOperationWithoutParameters(): void
    {
        $namespace = self::NAMESPACE . '\Docs';
        [$exitCode, $output] = $this->generateFromSpec([
            'openapi' => '3.1.0',
            'info' => ['title' => 'Docs', 'version' => '1.0.0'],
            'paths' => ['/items' => ['get' => [
                'operationId' => 'listItems',
                'summary' => 'List the items',
                'description' => 'Every item.',
                'deprecated' => true,
                'responses' => ['200' => ['description' => 'OK']],
            ]]],
        ], $namespace);
        self::assertSame(0, $exitCode, $output);

        $clientDoc = (string) preg_replace('/^\s+/m', ' ', (string) (new \ReflectionMethod(self::generatedClass($namespace, 'Client'), 'listItems'))->getDocComment());
        self::assertStringContainsString(" * List the items\n *\n * Every item.\n *\n * @deprecated\n", $clientDoc);
        self::assertStringContainsString('@deprecated', (string) (new \ReflectionClass(self::generatedClass($namespace, 'Endpoint\ListItems')))->getDocComment());
    }
}
