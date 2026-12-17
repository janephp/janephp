<?php

namespace Jane\Component\OpenApi31\Tests;

use Jane\Component\OpenApiCommon\Console\Command\GenerateCommand;
use Jane\Component\OpenApiCommon\Console\Loader\ConfigLoader;
use Jane\Component\OpenApiCommon\Console\Loader\OpenApiMatcher;
use Jane\Component\OpenApiCommon\Console\Loader\SchemaLoader;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Console\Input\ArrayInput;
use Symfony\Component\Console\Output\NullOutput;

/**
 * Regression tests for https://github.com/janephp/janephp/issues/1214: with `validation`, a branch of a
 * union and the child of a model with a discriminator validate themselves, as the constraint of the model
 * that holds them does not cover them. They must also do so when that holder is a property of another model.
 */
class Issue1214RegressionTest extends TestCase
{
    private const NAMESPACE = 'Jane\Component\OpenApi31\Tests\Issue1214Expected';

    private static ?string $fixtureDirectory = null;
    private static ?object $normalizer = null;

    public static function tearDownAfterClass(): void
    {
        if (null !== self::$fixtureDirectory) {
            self::removeDirectory(self::$fixtureDirectory);
            self::$fixtureDirectory = null;
        }
    }

    /**
     * @return iterable<string, array{string, array<string, mixed>}>
     */
    public static function invalidPayloads(): iterable
    {
        // `name` is too short in each payload.
        yield 'a union branch, one level deep' => ['UnionHolder', ['contact' => ['name' => 'x']]];
        yield 'a union branch, two levels deep' => ['UnionOrder', ['holder' => ['contact' => ['name' => 'x']]]];
        yield 'a discriminator child, one level deep' => ['DiscriminatorHolder', ['contact' => ['kind' => 'person', 'name' => 'x']]];
        yield 'a discriminator child, two levels deep' => ['DiscriminatorOrder', ['holder' => ['contact' => ['kind' => 'person', 'name' => 'x']]]];
    }

    /**
     * @param array<string, mixed> $payload
     */
    #[DataProvider('invalidPayloads')]
    public function testAnInvalidValueIsRefusedOnDenormalizationAndNormalization(string $model, array $payload): void
    {
        $normalizer = $this->normalizer();
        $class = self::NAMESPACE . '\Model\\' . $model;

        self::assertSame(['[name]'], $this->violationPaths(static fn () => $normalizer->denormalize($payload, $class, 'json')));

        $object = $normalizer->denormalize($payload, $class, 'json', ['skip_validation' => true]);

        self::assertSame(['[name]'], $this->violationPaths(static fn () => $normalizer->normalize($object, 'json')));
    }

    /**
     * @param array<string, mixed> $payload
     */
    #[DataProvider('invalidPayloads')]
    public function testTheCallerCanStillSkipAllValidation(string $model, array $payload): void
    {
        $normalizer = $this->normalizer();
        $context = ['skip_validation' => true];

        $object = $normalizer->denormalize($payload, self::NAMESPACE . '\Model\\' . $model, 'json', $context);

        self::assertSame($payload, json_decode((string) json_encode($normalizer->normalize($object, 'json', $context)), true));
    }

    /**
     * @return list<string> the paths of the violations, or an empty list when the callable throws nothing
     */
    private function violationPaths(callable $callable): array
    {
        try {
            $callable();
        } catch (\RuntimeException $exception) {
            self::assertTrue(method_exists($exception, 'getViolationList'), $exception->getMessage());

            $paths = [];
            foreach ($exception->getViolationList() as $violation) {
                $paths[] = $violation->getPropertyPath();
            }

            return array_values(array_unique($paths));
        }

        return [];
    }

    /**
     * Generate the schema once, with `validation`, then return the generated JaneObjectNormalizer.
     */
    private function normalizer(): object
    {
        if (null !== self::$normalizer) {
            return self::$normalizer;
        }

        self::$fixtureDirectory = sys_get_temp_dir() . '/jane-openapi31-issue-1214-' . bin2hex(random_bytes(8));
        $generatedDirectory = self::$fixtureDirectory . '/generated';
        mkdir($generatedDirectory, 0777, true);

        $name = ['type' => 'string', 'minLength' => 2];

        $openApiFile = self::$fixtureDirectory . '/openapi.json';
        file_put_contents($openApiFile, json_encode([
            'openapi' => '3.1.0',
            'info' => ['title' => 'Issue 1214', 'version' => '1.0.0'],
            'paths' => [
                '/orders' => [
                    'post' => [
                        'operationId' => 'postOrder',
                        'requestBody' => [
                            'required' => true,
                            'content' => ['application/json' => ['schema' => ['$ref' => '#/components/schemas/UnionOrder']]],
                        ],
                        'responses' => [
                            '200' => [
                                'description' => 'An order',
                                'content' => ['application/json' => ['schema' => ['$ref' => '#/components/schemas/DiscriminatorOrder']]],
                            ],
                        ],
                    ],
                ],
            ],
            'components' => [
                'schemas' => [
                    'UnionOrder' => ['type' => 'object', 'properties' => ['holder' => ['$ref' => '#/components/schemas/UnionHolder']]],
                    'UnionHolder' => [
                        'type' => 'object',
                        'properties' => [
                            'contact' => ['oneOf' => [
                                ['$ref' => '#/components/schemas/UnionCompany'],
                                ['$ref' => '#/components/schemas/UnionPerson'],
                            ]],
                        ],
                    ],
                    'UnionCompany' => ['type' => 'object', 'required' => ['companyName'], 'properties' => ['companyName' => $name]],
                    'UnionPerson' => ['type' => 'object', 'required' => ['name'], 'properties' => ['name' => $name]],
                    'DiscriminatorOrder' => ['type' => 'object', 'properties' => ['holder' => ['$ref' => '#/components/schemas/DiscriminatorHolder']]],
                    'DiscriminatorHolder' => ['type' => 'object', 'properties' => ['contact' => ['$ref' => '#/components/schemas/Contact']]],
                    'Contact' => [
                        'type' => 'object',
                        'required' => ['kind'],
                        'discriminator' => [
                            'propertyName' => 'kind',
                            'mapping' => ['person' => '#/components/schemas/Person', 'company' => '#/components/schemas/Company'],
                        ],
                        'properties' => ['kind' => ['type' => 'string']],
                    ],
                    'Company' => ['allOf' => [
                        ['$ref' => '#/components/schemas/Contact'],
                        ['type' => 'object', 'properties' => ['companyName' => $name]],
                    ]],
                    'Person' => ['allOf' => [
                        ['$ref' => '#/components/schemas/Contact'],
                        ['type' => 'object', 'properties' => ['name' => $name]],
                    ]],
                ],
            ],
        ], \JSON_PRETTY_PRINT | \JSON_UNESCAPED_SLASHES));

        $configFile = self::$fixtureDirectory . '/.jane-openapi';
        file_put_contents($configFile, '<?php return ' . var_export([
            'openapi-file' => $openApiFile,
            'namespace' => self::NAMESPACE,
            'directory' => $generatedDirectory,
            'validation' => true,
        ], true) . ';');

        $command = new GenerateCommand(new ConfigLoader(), new SchemaLoader(), new OpenApiMatcher());
        $command->execute(new ArrayInput(['--config-file' => $configFile], $command->getDefinition()), new NullOutput());

        $this->requireGeneratedClasses($generatedDirectory);

        $normalizerClass = self::widenedClassName(self::NAMESPACE . '\Normalizer\JaneObjectNormalizer');
        $normalizer = new $normalizerClass();
        $normalizer->setDenormalizer($normalizer);
        $normalizer->setNormalizer($normalizer);

        return self::$normalizer = $normalizer;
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
