<?php

namespace Jane\Component\OpenApi2\Tests;

use Jane\Component\OpenApiCommon\Tests\InlineSpecGenerationTrait;
use Jane\Component\OpenApiRuntime\Client\Plugin\AuthenticationRegistry;
use PHPUnit\Framework\TestCase;

/**
 * How the generator reads the Swagger 2.0 document itself: operation
 * documentation and authentication.
 */
class OpenApiDocumentRegressionTest extends TestCase
{
    use InlineSpecGenerationTrait;

    private const NAMESPACE = 'Jane\Component\OpenApi2\Tests\OpenApiDocumentGenerated';

    protected function tearDown(): void
    {
        $this->removeInlineSpecDirectories();
    }

    public function testBasicAuthenticationIsGeneratedAndOAuth2IsReported(): void
    {
        $namespace = self::NAMESPACE . '\Auth';
        [$exitCode, $output] = $this->generateFromSpec([
            'swagger' => '2.0',
            'info' => ['title' => 'Auth', 'version' => '1.0.0'],
            'host' => 'api.example.com',
            'schemes' => ['https'],
            'paths' => ['/me' => ['get' => [
                'operationId' => 'getMe',
                'security' => [['basicAuth' => []]],
                'responses' => ['200' => ['description' => 'OK']],
            ]]],
            'securityDefinitions' => [
                'basicAuth' => ['type' => 'basic'],
                'oauth' => ['type' => 'oauth2', 'flow' => 'application', 'tokenUrl' => 'https://auth.example.com/token', 'scopes' => new \stdClass()],
            ],
        ], $namespace);
        self::assertSame(0, $exitCode, $output);
        self::assertStringContainsString('The security scheme "oauth" (type "oauth2") is not supported', $output);

        $clientClass = self::generatedClass($namespace, 'Client');
        $authenticationClass = self::generatedClass($namespace, 'Authentication\BasicAuthAuthentication');
        $client = $clientClass::create($this->recordingHttpClient(), [new AuthenticationRegistry([new $authenticationClass('user', 'pass')])]);
        $client->getMe();

        self::assertSame('https://api.example.com/me', $this->sentRequests[0]['url']);
        self::assertSame('Basic ' . base64_encode('user:pass'), $this->lastRequestHeader('Authorization'));
    }

    public function testOperationSummaryDescriptionAndDeprecation(): void
    {
        $namespace = self::NAMESPACE . '\Docs';
        [$exitCode, $output] = $this->generateFromSpec([
            'swagger' => '2.0',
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
