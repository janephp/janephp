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
 * An error response that is a oneOf of models with a discriminator throws the exception with the
 * model the discriminator value names, like a success response returns it. The discriminator wins
 * over a property each branch narrows to its own value.
 *
 * @see https://github.com/janephp/janephp/issues/1187
 */
class ErrorResponseDiscriminatorTest extends TestCase
{
    private const NAMESPACE = 'Jane\Component\OpenApi31\Tests\ErrorResponseDiscriminatorGenerated';

    private static string $fixtureDirectory;

    /** @var callable(string): void */
    private static $autoloader;

    public static function setUpBeforeClass(): void
    {
        self::$fixtureDirectory = sys_get_temp_dir() . '/jane-openapi31-error-discriminator-' . bin2hex(random_bytes(8));
        $generatedDirectory = self::$fixtureDirectory . '/generated';
        mkdir($generatedDirectory, 0777, true);

        $error = static fn (string $code): array => ['type' => 'object', 'properties' => [
            'kind' => ['type' => 'string'],
            'code' => ['type' => 'string', 'const' => $code],
        ]];

        file_put_contents(self::$fixtureDirectory . '/openapi.json', json_encode([
            'openapi' => '3.1.0',
            'info' => ['title' => 'Test', 'version' => '1.0.0'],
            'paths' => [
                '/token' => ['post' => [
                    'operationId' => 'postToken',
                    'responses' => [
                        '200' => ['description' => 'OK'],
                        '400' => ['description' => 'Bad request', 'content' => ['application/json' => ['schema' => [
                            'oneOf' => [
                                ['$ref' => '#/components/schemas/ExpiredError'],
                                ['$ref' => '#/components/schemas/InvalidError'],
                            ],
                            'discriminator' => ['propertyName' => 'kind', 'mapping' => [
                                'expired' => '#/components/schemas/ExpiredError',
                                'invalid' => '#/components/schemas/InvalidError',
                            ]],
                        ]]]],
                    ],
                ]],
            ],
            'components' => ['schemas' => [
                'ExpiredError' => $error('expired_code'),
                'InvalidError' => $error('invalid_code'),
            ]],
        ], \JSON_PRETTY_PRINT | \JSON_UNESCAPED_SLASHES));

        $configFile = self::$fixtureDirectory . '/.jane-openapi';
        file_put_contents($configFile, '<?php return ' . var_export([
            'openapi-file' => self::$fixtureDirectory . '/openapi.json',
            'namespace' => self::NAMESPACE,
            'directory' => $generatedDirectory,
        ], true) . ';');

        self::$autoloader = static function (string $class) use ($generatedDirectory): void {
            if (!str_starts_with($class, self::NAMESPACE . '\\')) {
                return;
            }

            $file = $generatedDirectory . '/' . str_replace('\\', '/', substr($class, \strlen(self::NAMESPACE) + 1)) . '.php';
            if (is_file($file)) {
                require_once $file;
            }
        };
        spl_autoload_register(self::$autoloader);

        $command = new GenerateCommand(new ConfigLoader(), new SchemaLoader(), new OpenApiMatcher());
        $input = new ArrayInput(['--config-file' => $configFile], $command->getDefinition());
        $output = new BufferedOutput();

        self::assertSame(Command::SUCCESS, $command->execute($input, $output), $output->fetch());
    }

    public static function tearDownAfterClass(): void
    {
        spl_autoload_unregister(self::$autoloader);
        self::removeDirectory(self::$fixtureDirectory);
    }

    public static function bodyProvider(): iterable
    {
        yield 'first branch' => ['{"kind":"expired","code":"expired_code"}', 'ExpiredError'];
        yield 'second branch' => ['{"kind":"invalid","code":"invalid_code"}', 'InvalidError'];
        yield 'the discriminator wins over the narrowed property' => ['{"kind":"invalid","code":"expired_code"}', 'InvalidError'];
        yield 'a value that names no branch gives the first model' => ['{"kind":"unknown"}', 'ExpiredError'];
    }

    #[DataProvider('bodyProvider')]
    public function testTheExceptionHoldsTheModelTheDiscriminatorNames(string $body, string $model): void
    {
        $normalizerClass = self::className('Normalizer\JaneObjectNormalizer');
        $serializer = new Serializer([new ArrayDenormalizer(), new $normalizerClass()], [new JsonEncoder()]);
        $endpointClass = self::className('Endpoint\PostToken');

        $response = (new MockHttpClient(new MockResponse($body, [
            'http_code' => 400,
            'response_headers' => ['content-type' => 'application/json'],
        ])))->request('POST', 'https://example.com/token');

        $thrown = null;
        try {
            (new $endpointClass())->parseResponse($response, $serializer);
        } catch (\Throwable $throwable) {
            $thrown = $throwable;
        }

        $this->assertInstanceOf(self::className('Exception\PostTokenBadRequestException'), $thrown);
        // The generated exception is out of PHPStan's scan: read its model through reflection.
        $this->assertInstanceOf(self::className('Model\\' . $model), (new \ReflectionMethod($thrown, 'getModel'))->invoke($thrown));
    }

    /**
     * Widens literal class references so analysis cannot bind to classes
     * excluded from PHPStan's scan (generated code).
     */
    private static function className(string $class): string
    {
        return self::NAMESPACE . '\\' . $class;
    }

    private static function removeDirectory(string $path): void
    {
        if (!is_dir($path)) {
            return;
        }

        foreach (scandir($path) ?: [] as $entry) {
            if ('.' === $entry || '..' === $entry) {
                continue;
            }

            $entryPath = $path . '/' . $entry;
            is_dir($entryPath) ? self::removeDirectory($entryPath) : unlink($entryPath);
        }

        rmdir($path);
    }
}
