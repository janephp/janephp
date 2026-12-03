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
 * A response that is an anyOf or a oneOf of inline object branches gets one model per branch, and the endpoint returns (or the exception holds) the model
 * of the branch whose narrowed property (`const` or a one-value `enum`) matches the body.
 *
 * @see https://github.com/janephp/janephp/issues/1187
 */
class Issue1187RegressionTest extends TestCase
{
    private const NAMESPACE = 'Jane\Component\OpenApi31\Tests\Issue1187Generated';

    private static string $fixtureDirectory;

    /** @var callable(string): void */
    private static $autoloader;

    public static function setUpBeforeClass(): void
    {
        self::$fixtureDirectory = sys_get_temp_dir() . '/jane-openapi31-any-of-inline-object-branches-' . bin2hex(random_bytes(8));
        $generatedDirectory = self::$fixtureDirectory . '/generated';
        mkdir($generatedDirectory, 0777, true);

        $configFile = self::$fixtureDirectory . '/.jane-openapi';
        file_put_contents($configFile, '<?php return ' . var_export([
            'openapi-file' => __DIR__ . '/fixtures/any-of-inline-object-branches/openapi.json',
            'namespace' => self::NAMESPACE,
            'directory' => $generatedDirectory,
            'enums-as-objects' => true,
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

    #[DataProvider('errorProvider')]
    public function testTheExceptionHoldsTheModelOfTheMatchingBranch(string $endpoint, string $getter, string $body, string $model, string $property, string $value): void
    {
        $exception = $this->parseResponse($endpoint, 400, $body);
        $this->assertInstanceOf(self::className('Exception\\' . $endpoint . 'BadRequestException'), $exception);

        // The generated exception is out of PHPStan's scan: read its model through reflection.
        $branch = (new \ReflectionMethod($exception, $getter))->invoke($exception);
        $this->assertInstanceOf(self::className('Model\\' . $model), $branch);
        $this->assertSame(self::className('Model\\' . $model . ucfirst($property)), $branch->{$property}::class);
        $this->assertSame($value, $branch->{$property}->value);
    }

    public static function errorProvider(): iterable
    {
        yield 'anyOf, first branch' => ['TokenPost', 'getTokenPostResponse400AnyOf', '{"error":"invalid_code","error_description":"Nope"}', 'TokenPostResponse400AnyOf0', 'error', 'invalid_code'];
        yield 'anyOf, second branch' => ['TokenPost', 'getTokenPostResponse400AnyOf', '{"error":"invalid_grant","error_description":"Nope"}', 'TokenPostResponse400AnyOf1', 'error', 'invalid_grant'];
        yield 'oneOf, first branch' => ['SessionPost', 'getSessionPostResponse400OneOf', '{"error":"expired_token"}', 'SessionPostResponse400OneOf0', 'error', 'expired_token'];
        yield 'oneOf, second branch' => ['SessionPost', 'getSessionPostResponse400OneOf', '{"error":"slow_down","interval":5}', 'SessionPostResponse400OneOf1', 'error', 'slow_down'];
    }

    #[DataProvider('successProvider')]
    public function testASuccessResponseGivesTheModelOfTheMatchingBranch(string $endpoint, string $body, string $model, string $property, string $value): void
    {
        $result = $this->parseResponse($endpoint, 200, $body);

        $this->assertInstanceOf(self::className('Model\\' . $model), $result);
        $this->assertSame($value, $result->{$property}->value);
    }

    public static function successProvider(): iterable
    {
        yield 'anyOf, first branch' => ['GrantPost', '{"token_type":"bearer","access_token":"abc"}', 'GrantPostResponse200AnyOf0', 'tokenType', 'bearer'];
        yield 'anyOf, second branch' => ['GrantPost', '{"token_type":"mac","mac_key":"xyz"}', 'GrantPostResponse200AnyOf1', 'tokenType', 'mac'];
        yield 'oneOf, first branch' => ['SessionPost', '{"status":"active","expires_in":60}', 'SessionPostResponse200OneOf0', 'status', 'active'];
        yield 'oneOf, second branch' => ['SessionPost', '{"status":"pending","retry_after":5}', 'SessionPostResponse200OneOf1', 'status', 'pending'];
    }

    public function testEachItemOfAListResponseGetsTheModelOfItsBranch(): void
    {
        $result = $this->parseResponse('GrantsGet', 200, '[{"token_type":"mac","mac_key":"xyz"},{"token_type":"bearer","access_token":"abc"}]');

        $this->assertIsArray($result);
        $this->assertInstanceOf(self::className('Model\GrantsGetResponse200ItemAnyOf1'), $result[0]);
        $this->assertInstanceOf(self::className('Model\GrantsGetResponse200ItemAnyOf0'), $result[1]);
    }

    private function parseResponse(string $endpoint, int $status, string $body): mixed
    {
        $normalizerClass = self::className('Normalizer\JaneObjectNormalizer');
        $serializer = new Serializer([new ArrayDenormalizer(), new $normalizerClass()], [new JsonEncoder()]);
        $endpointClass = self::className('Endpoint\\' . $endpoint);

        $response = (new MockHttpClient(new MockResponse($body, [
            'http_code' => $status,
            'response_headers' => ['content-type' => 'application/json'],
        ])))->request('POST', 'https://example.com/');

        try {
            return (new $endpointClass())->parseResponse($response, $serializer);
        } catch (\Throwable $exception) {
            return $exception;
        }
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
