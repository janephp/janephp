<?php

namespace Jane\Component\OpenApi3\Tests;

use Jane\Component\OpenApiCommon\Console\Command\GenerateCommand;
use Jane\Component\OpenApiCommon\Console\Loader\ConfigLoader;
use Jane\Component\OpenApiCommon\Console\Loader\OpenApiMatcher;
use Jane\Component\OpenApiCommon\Console\Loader\SchemaLoader;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\ArrayInput;
use Symfony\Component\Console\Output\BufferedOutput;
use Symfony\Component\HttpClient\MockHttpClient;
use Symfony\Component\HttpClient\Response\MockResponse;
use Symfony\Component\Serializer\Encoder\JsonEncoder;
use Symfony\Component\Serializer\Normalizer\ArrayDenormalizer;
use Symfony\Component\Serializer\Serializer;

/**
 * An error response with a model for one content type and none for another
 * throws its exception for each content type. The model argument of the
 * exception is nullable and the content type without a model passes null.
 *
 * @see https://github.com/janephp/janephp/issues/1179
 */
class Issue1179RegressionTest extends TestCase
{
    private const NAMESPACE = 'Jane\Component\OpenApi3\Tests\Issue1179Generated';

    /**
     * The generator handles the content types in the order of the spec, so
     * both orders are tested, each with two schemas that have no model.
     */
    public static function contentTypeOrderProvider(): \Generator
    {
        // OpenAPI 3.0 makes a model for an anyOf of objects: a map or a string has none.
        $map = ['type' => 'object', 'additionalProperties' => ['type' => 'string']];
        $string = ['type' => 'string'];

        yield 'map without a model first' => ['MapModellessFirst', ['application/json', 'application/problem+json'], $map, '{"error":"invalid_grant"}'];
        yield 'map without a model last' => ['MapModellessLast', ['application/problem+json', 'application/json'], $map, '{"error":"invalid_grant"}'];
        yield 'string without a model first' => ['StringModellessFirst', ['application/json', 'application/problem+json'], $string, '"invalid_grant"'];
        yield 'string without a model last' => ['StringModellessLast', ['application/problem+json', 'application/json'], $string, '"invalid_grant"'];
    }

    /**
     * @param list<string>         $contentTypeOrder
     * @param array<string, mixed> $modellessSchema
     */
    #[DataProvider('contentTypeOrderProvider')]
    public function testErrorResponseWithAndWithoutAModelThrowsItsException(string $suffix, array $contentTypeOrder, array $modellessSchema, string $modellessBody): void
    {
        $namespace = self::NAMESPACE . '\\' . $suffix;
        $fixtureDirectory = sys_get_temp_dir() . '/jane-openapi3-issue1179-' . bin2hex(random_bytes(8));
        mkdir($fixtureDirectory . '/generated', 0777, true);

        $contents = [
            'application/json' => ['schema' => $modellessSchema],
            'application/problem+json' => ['schema' => ['$ref' => '#/components/schemas/Problem']],
        ];

        file_put_contents($fixtureDirectory . '/openapi.json', json_encode([
            'openapi' => '3.0.3',
            'info' => ['title' => 'Test', 'version' => '1.0.0'],
            'paths' => [
                '/token' => ['post' => [
                    'operationId' => 'postToken',
                    'responses' => [
                        '200' => ['description' => 'OK'],
                        '400' => [
                            'description' => 'Bad request',
                            'content' => array_combine($contentTypeOrder, array_map(static fn (string $contentType): array => $contents[$contentType], $contentTypeOrder)),
                        ],
                    ],
                ]],
            ],
            'components' => [
                'schemas' => [
                    'Problem' => ['type' => 'object', 'properties' => ['title' => ['type' => 'string']]],
                ],
            ],
        ], \JSON_PRETTY_PRINT | \JSON_UNESCAPED_SLASHES));

        $configFile = $fixtureDirectory . '/.jane-openapi';
        file_put_contents($configFile, '<?php return ' . var_export([
            'openapi-file' => $fixtureDirectory . '/openapi.json',
            'namespace' => $namespace,
            'directory' => $fixtureDirectory . '/generated',
        ], true) . ';');

        $generatedDirectory = $fixtureDirectory . '/generated';
        $autoloader = static function (string $class) use ($generatedDirectory, $namespace): void {
            if (!str_starts_with($class, $namespace . '\\')) {
                return;
            }

            $file = $generatedDirectory . '/' . str_replace('\\', '/', substr($class, \strlen($namespace) + 1)) . '.php';
            if (is_file($file)) {
                require_once $file;
            }
        };
        spl_autoload_register($autoloader);

        try {
            $command = new GenerateCommand(new ConfigLoader(), new SchemaLoader(), new OpenApiMatcher());
            $input = new ArrayInput(['--config-file' => $configFile], $command->getDefinition());
            $output = new BufferedOutput();

            $this->assertSame(Command::SUCCESS, $command->execute($input, $output), $output->fetch());

            $normalizerClass = self::widenedClassName($namespace . '\Normalizer\JaneObjectNormalizer');
            $serializer = new Serializer([new ArrayDenormalizer(), new $normalizerClass()], [new JsonEncoder()]);
            $endpointClass = self::widenedClassName($namespace . '\Endpoint\PostToken');
            $exceptionClass = self::widenedClassName($namespace . '\Exception\PostTokenBadRequestException');
            $problemClass = self::widenedClassName($namespace . '\Model\Problem');

            $cases = [
                'application/json' => [$modellessBody, null],
                'application/problem+json' => ['{"title":"Malformed request"}', $problemClass],
            ];

            foreach ($cases as $contentType => [$body, $model]) {
                $response = (new MockHttpClient(new MockResponse($body, [
                    'http_code' => 400,
                    'response_headers' => ['content-type' => $contentType],
                ])))->request('POST', 'https://example.com/token');

                $thrown = null;
                try {
                    (new $endpointClass())->parseResponse($response, $serializer);
                } catch (\Throwable $throwable) {
                    $thrown = $throwable;
                }

                $this->assertInstanceOf($exceptionClass, $thrown, $contentType);
                $problem = method_exists($thrown, 'getProblem') ? $thrown->getProblem() : false;
                $responseOfException = method_exists($thrown, 'getResponse') ? $thrown->getResponse() : null;
                $this->assertSame($body, $responseOfException?->getContent(false), $contentType);

                if (null === $model) {
                    $this->assertNull($problem, $contentType);

                    continue;
                }

                $this->assertInstanceOf($model, $problem, $contentType);
                $this->assertSame('Malformed request', $problem->title);
            }
        } finally {
            spl_autoload_unregister($autoloader);
            $this->removeDirectory($fixtureDirectory);
        }
    }

    /**
     * Widens literal class references so analysis cannot bind to classes
     * excluded from PHPStan's scan (generated code).
     */
    private static function widenedClassName(string $class): string
    {
        return $class;
    }

    private function removeDirectory(string $path): void
    {
        if (!is_dir($path)) {
            return;
        }

        foreach (scandir($path) ?: [] as $entry) {
            if ('.' === $entry || '..' === $entry) {
                continue;
            }

            $entryPath = $path . '/' . $entry;
            is_dir($entryPath) ? $this->removeDirectory($entryPath) : unlink($entryPath);
        }

        rmdir($path);
    }
}
