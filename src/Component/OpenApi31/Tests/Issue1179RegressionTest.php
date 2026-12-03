<?php

namespace Jane\Component\OpenApi31\Tests;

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
    private const NAMESPACE = 'Jane\Component\OpenApi31\Tests\Issue1179Generated';

    public static function contentTypeOrderProvider(): \Generator
    {
        yield 'content type without a model first' => ['ModellessFirst', ['application/json', 'application/problem+json']];
        yield 'content type without a model last' => ['ModellessLast', ['application/problem+json', 'application/json']];
    }

    /**
     * @param list<string> $contentTypeOrder
     */
    #[DataProvider('contentTypeOrderProvider')]
    public function testErrorResponseWithAndWithoutAModelThrowsItsException(string $suffix, array $contentTypeOrder): void
    {
        // A union of scalars has no model.
        $contents = [
            'application/json' => ['schema' => ['anyOf' => [['type' => 'string'], ['type' => 'integer']]]],
            'application/problem+json' => ['schema' => ['$ref' => '#/components/schemas/Problem']],
        ];

        $this->assertThrownModels(self::NAMESPACE . '\\' . $suffix, $contents, $contentTypeOrder, 'getProblem', [
            'application/json' => ['"invalid_grant"', null],
            'application/problem+json' => ['{"title":"Malformed request"}', 'Problem'],
        ]);
    }

    /**
     * A content type whose schema is a union of models (the branches of an anyOf) next to a
     * content type without a model: the exception takes the union of the branch models, nullable.
     *
     * @param list<string> $contentTypeOrder
     */
    #[DataProvider('contentTypeOrderProvider')]
    public function testErrorResponseWithAUnionOfModelsAndWithoutAModelThrowsItsException(string $suffix, array $contentTypeOrder): void
    {
        $contents = [
            'application/json' => ['schema' => ['anyOf' => [
                ['type' => 'object', 'properties' => ['error' => ['type' => 'string', 'const' => 'invalid_code']]],
                ['type' => 'object', 'properties' => ['error' => ['type' => 'string', 'const' => 'invalid_grant']]],
            ]]],
            'application/problem+json' => ['schema' => ['type' => 'string']],
        ];

        $exceptionClass = $this->assertThrownModels(self::NAMESPACE . '\\Union' . $suffix, $contents, array_reverse($contentTypeOrder), 'getTokenPostJsonResponse400AnyOf', [
            'application/json' => ['{"error":"invalid_grant"}', 'TokenPostJsonResponse400AnyOf1'],
            'application/problem+json' => ['"Malformed request"', null],
        ]);

        $type = (new \ReflectionMethod($exceptionClass, 'getTokenPostJsonResponse400AnyOf'))->getReturnType();
        $this->assertInstanceOf(\ReflectionUnionType::class, $type);
        $this->assertTrue($type->allowsNull());
        $this->assertSame(
            ['TokenPostJsonResponse400AnyOf0', 'TokenPostJsonResponse400AnyOf1', 'null'],
            array_map(static fn (\ReflectionNamedType $branch): string => substr(strrchr('\\' . $branch->getName(), '\\'), 1), $type->getTypes())
        );
    }

    /**
     * Generate a client whose error response has the given content types, then check the model
     * that the exception of each body holds.
     *
     * @param array<string, array<mixed>>               $contents         The schema of each content type
     * @param list<string>                              $contentTypeOrder
     * @param array<string, array{string, string|null}> $cases            The body of each content type and the model it gives, if any
     *
     * @return string The exception class
     */
    private function assertThrownModels(string $namespace, array $contents, array $contentTypeOrder, string $getter, array $cases): string
    {
        $fixtureDirectory = sys_get_temp_dir() . '/jane-openapi31-issue1179-' . bin2hex(random_bytes(8));
        mkdir($fixtureDirectory . '/generated', 0777, true);

        file_put_contents($fixtureDirectory . '/openapi.json', json_encode([
            'openapi' => '3.1.0',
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
                $thrownModel = method_exists($thrown, $getter) ? $thrown->{$getter}() : false;
                $responseOfException = method_exists($thrown, 'getResponse') ? $thrown->getResponse() : null;
                $this->assertSame($body, $responseOfException?->getContent(false), $contentType);

                if (null === $model) {
                    $this->assertNull($thrownModel, $contentType);

                    continue;
                }

                $this->assertInstanceOf(self::widenedClassName($namespace . '\\Model\\' . $model), $thrownModel, $contentType);

                if ('Problem' === $model) {
                    $this->assertSame('Malformed request', $thrownModel->title);
                }
            }

            // Load the exception class before the generated files go away.
            new \ReflectionClass($exceptionClass);

            return $exceptionClass;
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
