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
 * An error response with a model for one content type and no model for
 * another throws its exception for both content types. For the content type
 * without a model, the exception holds no model, and the body stays
 * available through getResponse().
 *
 * @see https://github.com/janephp/janephp/issues/1179
 */
class Issue1179RegressionTest extends TestCase
{
    private const NAMESPACE = 'Jane\Component\OpenApi31\Tests\Issue1179Generated';

    /**
     * The generator handles the content types in the order of the spec, so
     * both orders are tested.
     *
     * @return iterable<string, array{string, list<string>}>
     */
    public static function contentTypeOrders(): iterable
    {
        yield 'content type without a model first' => ['First', ['application/json', 'application/problem+json']];
        yield 'content type with a model first' => ['Second', ['application/problem+json', 'application/json']];
    }

    /**
     * @param list<string> $order
     */
    #[DataProvider('contentTypeOrders')]
    public function testErrorResponseWithAndWithoutAModelThrowsItsException(string $suffix, array $order): void
    {
        $namespace = self::NAMESPACE . $suffix;
        $fixtureDirectory = sys_get_temp_dir() . '/jane-openapi31-issue1179-' . bin2hex(random_bytes(8));
        mkdir($fixtureDirectory . '/generated', 0777, true);

        $content = [
            'application/json' => ['schema' => ['anyOf' => [
                ['type' => 'object', 'properties' => ['error' => ['type' => 'string', 'const' => 'invalid_code']]],
                ['type' => 'object', 'properties' => ['error' => ['type' => 'string', 'const' => 'invalid_grant']]],
            ]]],
            'application/problem+json' => ['schema' => ['$ref' => '#/components/schemas/Problem']],
        ];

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
                            'content' => array_combine($order, array_map(static fn (string $type): array => $content[$type], $order)),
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

            $cases = [
                'application/json' => ['{"error":"invalid_grant"}', null],
                'application/problem+json' => ['{"title":"Bad request"}', self::widenedClassName($namespace . '\Model\Problem')],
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

                if (null === $model) {
                    $this->assertNull($problem, $contentType);
                    $this->assertSame($body, $thrown->getResponse()->getContent(false), $contentType);

                    continue;
                }

                $this->assertInstanceOf($model, $problem, $contentType);
                $this->assertSame('Bad request', $problem->title);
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
