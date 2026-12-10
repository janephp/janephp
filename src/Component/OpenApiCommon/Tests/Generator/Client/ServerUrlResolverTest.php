<?php

namespace Jane\Component\OpenApiCommon\Tests\Generator\Client;

use Jane\Component\OpenApiCommon\Generator\Client\ServerUrlResolver;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class ServerUrlResolverTest extends TestCase
{
    public static function serverProvider(): \Generator
    {
        yield 'absolute URL' => [['url' => 'https://api.example.com/v1/'], null, null, 'https://api.example.com/v1'];
        yield 'port kept' => [['url' => 'http://127.0.0.1:8000/'], null, null, 'http://127.0.0.1:8000/'];
        yield 'whole URL in a variable' => [['url' => '{origin}', 'variables' => ['origin' => ['default' => 'https://uploads.example.com']]], null, null, 'https://uploads.example.com'];
        yield 'port of the URL over the port variable' => [['url' => 'http://api.example.com:81', 'variables' => ['port' => ['default' => '8024']]], null, null, 'http://api.example.com:81'];
        yield 'relative URL, file origin' => [['url' => '/v1/'], '/specs/openapi.json', null, '/v1'];
        yield 'relative URL, no origin' => [['url' => 'v1'], null, null, '/v1'];
        yield 'absolute path, http origin' => [['url' => '/v1'], 'https://example.com:8443/docs/openapi.json', null, 'https://example.com:8443/v1'];
        yield 'relative path, http origin' => [['url' => 'v1'], 'https://example.com/docs/openapi.json', null, 'https://example.com/docs/v1'];
        yield 'dot segments, http origin' => [['url' => '../api/./v1'], 'http://example.com/docs/spec/openapi.yaml', null, 'http://example.com/docs/api/v1'];
        yield 'network-path reference' => [['url' => '//cdn.example.com/v1'], 'http://example.com/openapi.json', null, 'http://cdn.example.com/v1'];
        yield 'relative URL, file origin, fallback' => [['url' => '/v2'], '/specs/openapi.json', 'https://api.example.com/v1', 'https://api.example.com/v2'];
        yield 'no server' => [null, null, null, null];
    }

    /**
     * @param array<string, mixed>|null $server
     */
    #[DataProvider('serverProvider')]
    public function testResolve(?array $server, ?string $origin, ?string $fallback, ?string $expected): void
    {
        self::assertSame($expected, ServerUrlResolver::resolve($server, $origin, $fallback));
    }

    public function testVariableWithoutDefaultIsReported(): void
    {
        $warnings = [];

        $url = ServerUrlResolver::resolve(
            ['url' => 'https://{region}.example.com', 'variables' => ['region' => ['enum' => ['eu', 'us']]]],
            null,
            null,
            static function (string $warning) use (&$warnings): void {
                $warnings[] = $warning;
            }
        );

        self::assertNull($url);
        self::assertCount(1, $warnings);
        self::assertStringContainsString('"region" without a default value', $warnings[0]);
    }
}
