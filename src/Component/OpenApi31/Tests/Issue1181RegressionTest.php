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
use Symfony\Component\Serializer\Encoder\JsonEncoder;
use Symfony\Component\Serializer\Normalizer\ArrayDenormalizer;
use Symfony\Component\Serializer\Serializer;

/**
 * A request body that is an array of models goes out as a JSON array, whatever the keys of the
 * PHP array are. Before, an array without the key 0 went out without a body, and an array with
 * other keys went out as a JSON object.
 *
 * @see https://github.com/janephp/janephp/issues/1181
 */
class Issue1181RegressionTest extends TestCase
{
    private const NAMESPACE = 'Jane\Component\OpenApi31\Tests\Issue1181Generated';

    private static string $fixtureDirectory;

    /** @var callable(string): void */
    private static $autoloader;

    public static function setUpBeforeClass(): void
    {
        self::$fixtureDirectory = sys_get_temp_dir() . '/jane-openapi31-list-request-body-' . bin2hex(random_bytes(8));
        $generatedDirectory = self::$fixtureDirectory . '/generated';
        mkdir($generatedDirectory, 0777, true);

        $body = static fn (array $schema): array => [
            'required' => true,
            'content' => ['application/json' => ['schema' => $schema]],
        ];

        file_put_contents(self::$fixtureDirectory . '/openapi.json', json_encode([
            'openapi' => '3.1.0',
            'info' => ['title' => 'Test', 'version' => '1.0.0'],
            'servers' => [['url' => 'https://example.com']],
            'paths' => [
                '/orders' => ['post' => [
                    'operationId' => 'postOrders',
                    'requestBody' => $body(['type' => 'array', 'items' => ['$ref' => '#/components/schemas/Order']]),
                    'responses' => ['202' => ['description' => 'Accepted']],
                ]],
                // Control: the body is one model.
                '/order' => ['post' => [
                    'operationId' => 'postOrder',
                    'requestBody' => $body(['$ref' => '#/components/schemas/Order']),
                    'responses' => ['202' => ['description' => 'Accepted']],
                ]],
            ],
            'components' => [
                'schemas' => [
                    'Order' => ['type' => 'object', 'required' => ['id'], 'properties' => ['id' => ['type' => 'string']]],
                ],
            ],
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

    /**
     * @return iterable<string, array{0: array<int|string, string>}>
     */
    public static function provideKeys(): iterable
    {
        yield 'a list' => [[0 => 'a', 1 => 'b']];
        yield 'keys from 1, as array_filter() leaves them' => [[1 => 'a', 2 => 'b']];
        yield 'a gap after 0' => [[0 => 'a', 2 => 'b']];
        yield 'string keys' => [['first' => 'a', 'second' => 'b']];
    }

    /**
     * @param array<int|string, string> $ids
     */
    #[DataProvider('provideKeys')]
    public function testAnArrayOfModelsGoesOutAsAJsonArray(array $ids): void
    {
        [$headers, $body] = $this->body('PostOrders', array_map(self::order(...), $ids));

        $this->assertSame(['Content-Type' => ['application/json']], $headers);
        $this->assertSame('[{"id":"a"},{"id":"b"}]', $body);
    }

    public function testAnEmptyArrayGoesOutAsAnEmptyJsonArray(): void
    {
        // An empty list of models is still a list: it goes out as `[]`, not without a body.
        $this->assertSame([['Content-Type' => ['application/json']], '[]'], $this->body('PostOrders', []));
    }

    public function testOneModelIsUnchanged(): void
    {
        [$headers, $body] = $this->body('PostOrder', self::order('a'));

        $this->assertSame(['Content-Type' => ['application/json']], $headers);
        $this->assertSame('{"id":"a"}', $body);
    }

    /**
     * @return array{0: array<string, string[]>, 1: string|null}
     */
    private function body(string $endpoint, mixed $requestBody): array
    {
        $normalizerClass = self::widenedClassName(self::NAMESPACE . '\Normalizer\JaneObjectNormalizer');
        $serializer = new Serializer([new ArrayDenormalizer(), new $normalizerClass()], [new JsonEncoder()]);
        $endpointClass = self::widenedClassName(self::NAMESPACE . '\Endpoint\\' . $endpoint);

        return (new $endpointClass($requestBody))->getBody($serializer);
    }

    private static function order(string $id): object
    {
        $modelClass = self::widenedClassName(self::NAMESPACE . '\Model\Order');
        $order = new $modelClass();
        $order->id = $id;

        return $order;
    }

    /**
     * Widens literal class references so analysis cannot bind to classes
     * excluded from PHPStan's scan (generated code).
     */
    private static function widenedClassName(string $class): string
    {
        return $class;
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
