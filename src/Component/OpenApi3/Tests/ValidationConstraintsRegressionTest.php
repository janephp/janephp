<?php

namespace Jane\Component\OpenApi3\Tests;

use Jane\Component\OpenApiCommon\Console\Command\GenerateCommand;
use Jane\Component\OpenApiCommon\Console\Loader\ConfigLoader;
use Jane\Component\OpenApiCommon\Console\Loader\OpenApiMatcher;
use Jane\Component\OpenApiCommon\Console\Loader\SchemaLoader;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\ArrayInput;
use Symfony\Component\Console\Output\BufferedOutput;
use Symfony\Component\Serializer\Encoder\JsonEncoder;
use Symfony\Component\Serializer\Normalizer\ArrayDenormalizer;
use Symfony\Component\Serializer\Serializer;

/**
 * With `validation`, the generated validators of an OpenAPI 3.0 specification
 * apply the boolean form of exclusiveMinimum / exclusiveMaximum, accept a "#"
 * in a pattern, and require a readOnly or writeOnly property in neither
 * direction (it is only sent, or only received).
 */
class ValidationConstraintsRegressionTest extends TestCase
{
    private const NAMESPACE = 'Jane\Component\OpenApi3\Tests\ValidationConstraintsGenerated';

    public function testGeneratedValidatorsFollowTheSpecification(): void
    {
        $fixtureDirectory = sys_get_temp_dir() . '/jane-openapi3-validation-constraints-' . bin2hex(random_bytes(8));
        mkdir($fixtureDirectory . '/generated', 0777, true);

        file_put_contents($fixtureDirectory . '/openapi.json', json_encode([
            'openapi' => '3.0.3',
            'info' => ['title' => 'Test', 'version' => '1.0.0'],
            'paths' => [
                '/accounts' => ['post' => [
                    'operationId' => 'postAccount',
                    'requestBody' => [
                        'required' => true,
                        'content' => ['application/json' => ['schema' => ['$ref' => '#/components/schemas/Account']]],
                    ],
                    'responses' => ['204' => ['description' => 'No content']],
                ]],
            ],
            'components' => [
                'schemas' => [
                    'Account' => [
                        'type' => 'object',
                        'required' => ['id', 'password', 'name'],
                        'properties' => [
                            'id' => ['type' => 'string', 'readOnly' => true],
                            'password' => ['type' => 'string', 'writeOnly' => true],
                            'name' => ['type' => 'string'],
                            'color' => ['type' => 'string', 'pattern' => '^#[0-9a-f]{6}$'],
                            'quantity' => ['type' => 'integer', 'minimum' => 1, 'maximum' => 10, 'exclusiveMinimum' => true, 'exclusiveMaximum' => true],
                        ],
                    ],
                ],
            ],
        ], \JSON_PRETTY_PRINT | \JSON_UNESCAPED_SLASHES));

        $configFile = $fixtureDirectory . '/.jane-openapi';
        file_put_contents($configFile, '<?php return ' . var_export([
            'openapi-file' => $fixtureDirectory . '/openapi.json',
            'namespace' => self::NAMESPACE,
            'directory' => $fixtureDirectory . '/generated',
            'validation' => true,
        ], true) . ';');

        try {
            $command = new GenerateCommand(new ConfigLoader(), new SchemaLoader(), new OpenApiMatcher());
            $input = new ArrayInput(['--config-file' => $configFile], $command->getDefinition());
            $output = new BufferedOutput();

            $this->assertSame(Command::SUCCESS, $command->execute($input, $output), $output->fetch());

            $this->requireGeneratedClasses($fixtureDirectory . '/generated');

            $normalizerClass = self::widenedClassName(self::NAMESPACE . '\Normalizer\JaneObjectNormalizer');
            $serializer = new Serializer([new ArrayDenormalizer(), new $normalizerClass()], [new JsonEncoder()]);
            $accountClass = self::widenedClassName(self::NAMESPACE . '\Model\Account');

            // A required writeOnly property is never received.
            $account = $serializer->denormalize(['id' => '1', 'name' => 'Jane'], $accountClass, 'json');
            $this->assertSame('Jane', $account->name);

            // A required readOnly property is never sent.
            $account = new $accountClass();
            $account->name = 'Jane';
            $account->password = 'secret';
            $this->assertSame(['password' => 'secret', 'name' => 'Jane'], $serializer->normalize($account, 'json'));

            // A "#" in a pattern.
            $account = $serializer->denormalize(['id' => '1', 'name' => 'Jane', 'color' => '#a0b1c2', 'quantity' => 5], $accountClass, 'json');
            $this->assertSame('#a0b1c2', $account->color);
            $this->assertViolationPaths(['[color]'], static fn () => $serializer->denormalize(['id' => '1', 'name' => 'Jane', 'color' => 'a0b1c2'], $accountClass, 'json'));

            // The boolean form of exclusiveMinimum / exclusiveMaximum.
            $this->assertViolationPaths(['[quantity]'], static fn () => $serializer->denormalize(['id' => '1', 'name' => 'Jane', 'quantity' => 1], $accountClass, 'json'));
            $this->assertViolationPaths(['[quantity]'], static fn () => $serializer->denormalize(['id' => '1', 'name' => 'Jane', 'quantity' => 10], $accountClass, 'json'));
        } finally {
            $this->removeDirectory($fixtureDirectory);
        }
    }

    /**
     * @param list<string> $expectedPaths the distinct paths of the violations
     */
    private function assertViolationPaths(array $expectedPaths, callable $callable): void
    {
        $thrown = null;
        try {
            $callable();
        } catch (\Throwable $throwable) {
            $thrown = $throwable;
        }

        $this->assertInstanceOf(self::widenedClassName(self::NAMESPACE . '\Runtime\Normalizer\ValidationException'), $thrown);
        \assert(method_exists($thrown, 'getViolationList'));

        $paths = [];
        foreach ($thrown->getViolationList() as $violation) {
            $paths[] = $violation->getPropertyPath();
        }

        $this->assertSame($expectedPaths, array_values(array_unique($paths)), (string) $thrown->getViolationList());
    }

    /**
     * Widens literal class references so analysis cannot bind to classes
     * excluded from PHPStan's scan (generated code).
     */
    private static function widenedClassName(string $class): string
    {
        return $class;
    }

    private function requireGeneratedClasses(string $generatedDirectory): void
    {
        $files = [];
        foreach (['Runtime', 'Model', 'Normalizer', 'Validator'] as $directory) {
            $path = $generatedDirectory . '/' . $directory;
            if (!is_dir($path)) {
                continue;
            }

            $iterator = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($path));
            /** @var \SplFileInfo $file */
            foreach ($iterator as $file) {
                if ($file->isFile() && 'php' === $file->getExtension()) {
                    $files[] = $file->getPathname();
                }
            }
        }

        // Generated files depend on each other and are not autoloadable: require them in passes. A file included with `require_once` stays marked as loaded even when it threw, so a repeated `require_once` would silently do nothing and the class would never get defined: use `require` and let the passes retry the deferred files.
        $pending = $files;
        while ([] !== $pending) {
            $deferred = [];
            foreach ($pending as $file) {
                try {
                    require $file;
                } catch (\Error $error) {
                    $deferred[] = $file;
                }
            }

            if (\count($deferred) === \count($pending)) {
                require $pending[0];
            }

            $pending = $deferred;
        }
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
