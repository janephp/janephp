<?php

namespace Jane\Component\OpenApi2\Tests;

use Jane\Component\OpenApiCommon\Tests\InlineSpecGenerationTrait;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * A path parameter value of `.` or `..` is left as is by the percent encoding,
 * and the HTTP client resolves the dot segment: the request, and its
 * credentials, would leave the base path of the server. Such a value is
 * rejected before anything is sent.
 */
class PathDotSegmentRuntimeTest extends TestCase
{
    use InlineSpecGenerationTrait;

    private const NAMESPACE = 'Jane\Component\OpenApi2\Tests\PathDotSegmentGenerated';

    protected function tearDown(): void
    {
        $this->removeInlineSpecDirectories();
    }

    /**
     * @return iterable<string, array{string, array<mixed>}>
     */
    public static function rejectedValueProvider(): iterable
    {
        yield 'parent segment' => ['getItem', ['..']];
        yield 'current segment' => ['getItem', ['.']];
        yield 'parent segment in a list' => ['getItems', [['..']]];
        yield 'parent segment in a pipe-delimited list' => ['getPiped', [['..']]];
    }

    /**
     * @param array<mixed> $arguments
     */
    #[DataProvider('rejectedValueProvider')]
    public function testDotSegmentValuesAreRejected(string $method, array $arguments): void
    {
        $client = $this->createClient();

        try {
            $client->{$method}(...$arguments);
            self::fail('A dot segment path value must be rejected.');
        } catch (\InvalidArgumentException $exception) {
            self::assertStringContainsString('path parameter values cannot be "." or ".."', $exception->getMessage());
        }

        self::assertSame([], $this->sentRequests, 'No request is sent.');
    }

    /**
     * @return iterable<string, array{string, string}>
     */
    public static function acceptedValueProvider(): iterable
    {
        yield 'dots inside the value' => ['a..b', 'https://api.example.com/v1/items/a..b'];
        yield 'slash and dots' => ['../x', 'https://api.example.com/v1/items/..%2Fx'];
        // Percent signs are encoded: the server receives the value itself.
        yield 'percent-encoded parent segment' => ['%2E%2E', 'https://api.example.com/v1/items/%252E%252E'];
    }

    #[DataProvider('acceptedValueProvider')]
    public function testOtherDotValuesAreSent(string $id, string $expectedUrl): void
    {
        $this->createClient()->getItem($id);

        self::assertSame($expectedUrl, $this->sentRequests[0]['url']);
    }

    private function createClient(): object
    {
        $namespace = self::NAMESPACE . '\Client' . bin2hex(random_bytes(4));
        [$exitCode, $output] = $this->generateFromSpec([
            'swagger' => '2.0',
            'info' => ['title' => 'Path dot segments', 'version' => '1.0.0'],
            'host' => 'api.example.com',
            'basePath' => '/v1',
            'schemes' => ['https'],
            'paths' => [
                '/items/{id}' => ['get' => [
                    'operationId' => 'getItem',
                    'parameters' => [['name' => 'id', 'in' => 'path', 'required' => true, 'type' => 'string']],
                    'responses' => ['200' => ['description' => 'OK']],
                ]],
                '/lists/{ids}' => ['get' => [
                    'operationId' => 'getItems',
                    'parameters' => [['name' => 'ids', 'in' => 'path', 'required' => true, 'type' => 'array', 'items' => ['type' => 'string']]],
                    'responses' => ['200' => ['description' => 'OK']],
                ]],
                '/piped/{ids}' => ['get' => [
                    'operationId' => 'getPiped',
                    'parameters' => [['name' => 'ids', 'in' => 'path', 'required' => true, 'type' => 'array', 'collectionFormat' => 'pipes', 'items' => ['type' => 'string']]],
                    'responses' => ['200' => ['description' => 'OK']],
                ]],
            ],
        ], $namespace);
        self::assertSame(0, $exitCode, $output);

        return self::generatedClass($namespace, 'Client')::create($this->recordingHttpClient());
    }
}
