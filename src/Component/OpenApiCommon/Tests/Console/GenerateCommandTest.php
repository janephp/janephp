<?php

namespace Jane\Component\OpenApiCommon\Tests\Console;

use Jane\Component\JsonSchema\Event\PropertyGuessedEvent;
use Jane\Component\JsonSchema\Exception\GenerationListenerException;
use Jane\Component\OpenApi3\JaneOpenApi;
use Jane\Component\OpenApiCommon\Console\Command\GenerateCommand;
use Jane\Component\OpenApiCommon\Console\Loader\ConfigLoader;
use Jane\Component\OpenApiCommon\Console\Loader\OpenApiMatcher;
use Jane\Component\OpenApiCommon\Console\Loader\SchemaLoader;
use Jane\Component\OpenApiCommon\Registry\Registry;
use Jane\Component\OpenApiCommon\Registry\Schema;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Tester\CommandTester;
use Symfony\Component\EventDispatcher\EventDispatcher;
use Symfony\Component\Filesystem\Filesystem;

/**
 * How the OpenAPI console reads the `mapping` entries, and reports a document
 * or a listener that fails.
 */
class GenerateCommandTest extends TestCase
{
    private string $directory;

    protected function setUp(): void
    {
        $this->directory = sys_get_temp_dir() . '/jane-openapi-generate-command-' . bin2hex(random_bytes(6));
        mkdir($this->directory, 0777, true);

        $json = static fn (string $schema): array => ['200' => ['description' => 'ok', 'content' => ['application/json' => ['schema' => ['$ref' => '#/components/schemas/' . $schema]]]]];
        file_put_contents($this->directory . '/openapi.json', json_encode([
            'openapi' => '3.0.3',
            'info' => ['title' => 'Mapping', 'version' => '1.0.0'],
            'paths' => [
                '/pets' => ['get' => ['operationId' => 'listPets', 'responses' => $json('Pet')]],
                '/owners' => ['get' => ['operationId' => 'listOwners', 'responses' => $json('Owner')]],
            ],
            'components' => ['schemas' => [
                'Pet' => ['type' => 'object', 'properties' => ['name' => ['type' => 'string']]],
                'Owner' => ['type' => 'object', 'properties' => ['name' => ['type' => 'string']]],
            ]],
        ]));
        copy($this->directory . '/openapi.json', $this->directory . '/other.json');
    }

    protected function tearDown(): void
    {
        (new Filesystem())->remove($this->directory);
    }

    public function testAGenerationOptionInAMappingEntryIsRejected(): void
    {
        [$exitCode, $display] = $this->generate($this->mapping(['openapi.json' => ['reference' => false]]));

        self::assertSame(Command::FAILURE, $exitCode);
        self::assertStringContainsString(\sprintf('Option "reference" in the "mapping" entry "%s/openapi.json" is not supported per entry: set it at the root of the configuration.', $this->directory), $display);
    }

    public function testTheRootWhitelistedPathsApplyToTheMappingEntries(): void
    {
        [$exitCode, $display] = $this->generate($this->mapping(['openapi.json' => []]) + ['whitelisted-paths' => ['^/pets$']]);

        self::assertSame(Command::SUCCESS, $exitCode, $display);
        self::assertFileExists($this->directory . '/generated/openapi/Endpoint/ListPets.php');
        self::assertFileDoesNotExist($this->directory . '/generated/openapi/Endpoint/ListOwners.php');
    }

    public function testAMappingEntryOverridesTheRootRegistryOptions(): void
    {
        [$exitCode, $display] = $this->generate($this->mapping(['openapi.json' => ['whitelisted-paths' => ['^/owners$']]]) + ['whitelisted-paths' => ['^/pets$']]);

        self::assertSame(Command::SUCCESS, $exitCode, $display);
        self::assertFileExists($this->directory . '/generated/openapi/Endpoint/ListOwners.php');
        self::assertFileDoesNotExist($this->directory . '/generated/openapi/Endpoint/ListPets.php');
    }

    public function testEntriesWithDifferentCustomQueryResolversGetTheirOwnRegistry(): void
    {
        $command = new class(new ConfigLoader(), new SchemaLoader(), new OpenApiMatcher()) extends GenerateCommand {
            /**
             * @return array<Registry>
             */
            public function exposeRegistries(array $options): array
            {
                return $this->registries($options);
            }
        };

        $registries = array_values($command->exposeRegistries((new ConfigLoader())->load($this->writeConfig($this->mapping([
            'openapi.json' => ['custom-query-resolver' => ['/pets' => ['get' => ['name' => 'App\FirstNormalizer']]]],
            'other.json' => ['custom-query-resolver' => ['/pets' => ['get' => ['name' => 'App\SecondNormalizer']]]],
        ])))));

        self::assertCount(2, $registries);
        self::assertSame('\App\FirstNormalizer', $registries[0]->getCustomQueryResolver()['/pets']['get']['name']);
        self::assertSame('\App\SecondNormalizer', $registries[1]->getCustomQueryResolver()['/pets']['get']['name']);
    }

    public function testAnOptionOfAMappingEntryIsTypeChecked(): void
    {
        [$exitCode, $display] = $this->generate($this->mapping(['openapi.json' => ['throw-unexpected-status-code' => 'no']]));

        self::assertSame(Command::FAILURE, $exitCode);
        self::assertStringContainsString('The "throw-unexpected-status-code" option must be of type bool; string given.', $display);
    }

    public function testAnInvalidJsonDocumentNamesTheFileAndTheError(): void
    {
        file_put_contents($this->directory . '/openapi.json', '{"openapi": "3.0.3", "info": {"title": "Unterminated"');

        [$exitCode, $display] = $this->generate([
            'openapi-file' => $this->directory . '/openapi.json',
            'namespace' => 'Jane\Generated',
            'directory' => $this->directory . '/generated',
        ]);

        self::assertSame(Command::FAILURE, $exitCode);
        self::assertMatchesRegularExpression(\sprintf('#Could not parse schema "%s/openapi.json" as JSON: (Parse error on line 1|Syntax error)#', preg_quote($this->directory, '#')), $display);
        // reported once, not once per OpenAPI version
        self::assertSame(1, substr_count($display, 'Could not parse schema'));
    }

    /**
     * @return \Generator<string, array{0: list<string>}>
     */
    public static function provideWhitelists(): \Generator
    {
        yield 'without whitelist' => [[]];
        yield 'with a whitelist' => [['^/pets$']];
    }

    /**
     * @param list<string> $whitelistedPaths
     */
    #[DataProvider('provideWhitelists')]
    public function testAFailingPropertyGuessedListenerIsReported(array $whitelistedPaths): void
    {
        $dispatcher = new EventDispatcher();
        $dispatcher->addListener(PropertyGuessedEvent::class, static function (): void {
            throw new \RuntimeException('listener bug');
        });

        $registry = new Registry();
        $registry->setOpenApiClass(JaneOpenApi::class);
        $registry->setWhitelistedPaths($whitelistedPaths);
        $registry->addSchema(new Schema($this->directory . '/openapi.json', 'Jane\Generated', $this->directory . '/generated'));
        $registry->addOutputDirectory($this->directory . '/generated');

        try {
            JaneOpenApi::build([], $dispatcher)->generate($registry);
            self::fail('The listener failure is reported');
        } catch (GenerationListenerException $exception) {
            self::assertStringStartsWith('A PropertyGuessedEvent listener failed for ', $exception->getMessage());
            self::assertStringEndsWith('::$name: [RuntimeException] listener bug', $exception->getMessage());
        }
    }

    /**
     * @param array<string, array<string, mixed>> $entries options by document file name
     *
     * @return array<string, mixed>
     */
    private function mapping(array $entries): array
    {
        $mapping = [];
        foreach ($entries as $file => $options) {
            $mapping[$this->directory . '/' . $file] = $options + [
                'namespace' => 'Jane\Generated\\' . ucfirst(pathinfo($file, \PATHINFO_FILENAME)),
                'directory' => $this->directory . '/generated/' . pathinfo($file, \PATHINFO_FILENAME),
            ];
        }

        return ['mapping' => $mapping];
    }

    /**
     * @param array<string, mixed> $config
     *
     * @return array{0: int, 1: string} the exit code and the output, errors included
     */
    private function generate(array $config): array
    {
        $tester = new CommandTester(new GenerateCommand(new ConfigLoader(), new SchemaLoader(), new OpenApiMatcher()));
        $exitCode = $tester->execute(['--config-file' => $this->writeConfig($config)]);

        return [$exitCode, (string) preg_replace('/\s+/', ' ', $tester->getDisplay())];
    }

    /**
     * @param array<string, mixed> $config
     */
    private function writeConfig(array $config): string
    {
        $configFile = $this->directory . '/.jane-openapi';
        file_put_contents($configFile, '<?php return ' . var_export($config, true) . ';');

        return $configFile;
    }
}
