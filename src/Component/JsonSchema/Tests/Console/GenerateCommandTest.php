<?php

namespace Jane\Component\JsonSchema\Tests\Console;

use Jane\Component\JsonSchema\Console\Command\GenerateCommand;
use Jane\Component\JsonSchema\Console\Loader\ConfigLoader;
use Jane\Component\JsonSchema\Console\Loader\SchemaLoader;
use Jane\Component\JsonSchema\Event\PropertyGuessedEvent;
use Jane\Component\JsonSchema\Exception\GenerationListenerException;
use Jane\Component\JsonSchema\Jane;
use Jane\Component\JsonSchema\Printer;
use Jane\Component\JsonSchema\Registry\Registry;
use Jane\Component\JsonSchema\Registry\Schema;
use PhpParser\PrettyPrinter\Standard;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Tester\CommandTester;
use Symfony\Component\EventDispatcher\EventDispatcher;
use Symfony\Component\Filesystem\Filesystem;

/**
 * How the console reports a configuration it does not support, and a
 * generation that fails.
 */
class GenerateCommandTest extends TestCase
{
    private string $directory;

    protected function setUp(): void
    {
        $this->directory = sys_get_temp_dir() . '/jane-generate-command-' . bin2hex(random_bytes(6));
        mkdir($this->directory, 0777, true);
        file_put_contents($this->directory . '/schema.json', json_encode([
            'type' => 'object',
            'properties' => ['name' => ['type' => 'string']],
        ]));
    }

    protected function tearDown(): void
    {
        (new Filesystem())->remove($this->directory);
    }

    public function testAGenerationOptionInAMappingEntryIsRejected(): void
    {
        [$exitCode, $display] = $this->generate([
            'mapping' => [
                $this->directory . '/schema.json' => [
                    'root-class' => 'Test',
                    'namespace' => 'Jane\Generated',
                    'directory' => $this->directory . '/generated',
                    'reference' => false,
                ],
            ],
        ]);

        self::assertSame(Command::FAILURE, $exitCode);
        self::assertStringContainsString(\sprintf('Option "reference" in the "mapping" entry "%s/schema.json" is not supported per entry: set it at the root of the configuration.', $this->directory), $display);
        self::assertDirectoryDoesNotExist($this->directory . '/generated');
    }

    public function testAnUnknownOptionInAMappingEntryIsRejected(): void
    {
        [$exitCode, $display] = $this->generate([
            'mapping' => [
                $this->directory . '/schema.json' => [
                    'root-class' => 'Test',
                    'namespace' => 'Jane\Generated',
                    'directory' => $this->directory . '/generated',
                    'namepsace' => 'Jane\Typo',
                ],
            ],
        ]);

        self::assertSame(Command::FAILURE, $exitCode);
        self::assertStringContainsString('Unknown option "namepsace" in the "mapping" entry', $display);
    }

    public function testAMappingEntryGeneratesWithTheRootOptions(): void
    {
        [$exitCode, $display] = $this->generate([
            'mapping' => [
                $this->directory . '/schema.json' => [
                    'root-class' => 'Test',
                    'namespace' => 'Jane\Generated',
                    'directory' => $this->directory . '/generated',
                ],
            ],
            'reference' => false,
        ]);

        self::assertSame(Command::SUCCESS, $exitCode, $display);
        self::assertFileExists($this->directory . '/generated/Model/Test.php');
    }

    /**
     * The example of the "Multi schemas" documentation: a document referenced by a mapped one, but not mapped itself.
     */
    public function testAnUnmappedReferencedDocumentIsGeneratedInTheNamespaceOfTheReferringEntry(): void
    {
        file_put_contents($this->directory . '/schema-foo.json', json_encode(['type' => 'object', 'properties' => ['foo' => ['type' => 'string']]]));
        file_put_contents($this->directory . '/schema-bar.json', json_encode(['type' => 'object', 'properties' => ['foo' => ['$ref' => 'schema-foo.json#']]]));

        [$exitCode, $display] = $this->generate([
            'mapping' => [
                $this->directory . '/schema-bar.json' => [
                    'root-class' => 'Bar',
                    'namespace' => 'Vendor\Library\Bar',
                    'directory' => $this->directory . '/generated/Bar',
                ],
            ],
        ]);

        self::assertSame(Command::SUCCESS, $exitCode, $display);
        $model = (string) file_get_contents($this->directory . '/generated/Bar/Model/BarFoo.php');
        self::assertStringContainsString('namespace Vendor\Library\Bar\Model;', $model);
        self::assertStringContainsString('class BarFoo', $model);
        self::assertStringContainsString('BarFoo $foo', (string) file_get_contents($this->directory . '/generated/Bar/Model/Bar.php'));
    }

    /**
     * @return \Generator<string, array{0: string}>
     */
    public static function provideInvalidNamespaces(): \Generator
    {
        yield 'leading backslash' => ['\Jane\Generated'];
        yield 'trailing backslash' => ['Jane\Generated\\'];
        yield 'empty' => [''];
        yield 'not an identifier' => ['Jane\1Generated'];
    }

    #[DataProvider('provideInvalidNamespaces')]
    public function testAnInvalidNamespaceIsRejected(string $namespace): void
    {
        [$exitCode, $display] = $this->generate(['namespace' => $namespace]);

        self::assertSame(Command::FAILURE, $exitCode);
        self::assertStringContainsString('The option "namespace" with value', $display);
    }

    #[DataProvider('provideInvalidNamespaces')]
    public function testAnInvalidNamespaceInAMappingEntryIsRejected(string $namespace): void
    {
        [$exitCode, $display] = $this->generate([
            'mapping' => [
                $this->directory . '/schema.json' => [
                    'root-class' => 'Test',
                    'namespace' => $namespace,
                    'directory' => $this->directory . '/generated',
                ],
            ],
        ]);

        self::assertSame(Command::FAILURE, $exitCode);
        self::assertStringContainsString('The option "namespace" with value', $display);
    }

    /**
     * @return \Generator<string, array{0: string, 1: mixed}>
     */
    public static function provideOpenApiOnlyOptions(): \Generator
    {
        yield 'custom-string-format-mapping' => ['custom-string-format-mapping', ['uuid' => 'App\UuidType']];
        yield 'default-fetch-mode' => ['default-fetch-mode', 'eager'];
    }

    #[DataProvider('provideOpenApiOnlyOptions')]
    public function testAnOptionJsonSchemaDoesNotReadIsRejected(string $option, mixed $value): void
    {
        [$exitCode, $display] = $this->generate([$option => $value]);

        self::assertSame(Command::FAILURE, $exitCode);
        self::assertStringContainsString(\sprintf('The option "%s" does not exist.', $option), $display);
    }

    public function testAnOptionOfTheWrongTypeIsRejected(): void
    {
        [$exitCode, $display] = $this->generate(['strict' => 'no']);

        self::assertSame(Command::FAILURE, $exitCode);
        self::assertStringContainsString('The "strict" option must be of type bool; string given.', $display);
    }

    public function testNoSuccessIsPrintedWhenTheFilesCannotBeWritten(): void
    {
        $command = new class(new ConfigLoader(), new SchemaLoader()) extends GenerateCommand {
            protected function createPrinter(array $options): Printer
            {
                return new class(new Standard()) extends Printer {
                    public function output(Registry $registry, ?OutputInterface $output = null): void
                    {
                        throw new \RuntimeException('php-cs-fixer failed for directory "generated" with exit code "1".');
                    }
                };
            }
        };

        [$exitCode, $display] = $this->generate([], $command);

        self::assertSame(Command::FAILURE, $exitCode);
        self::assertStringContainsString('Could not write the generated files: php-cs-fixer failed', $display);
        self::assertStringNotContainsString('[OK]', $display);
    }

    public function testAnErrorIsPrintedOnTheErrorOutputEvenWhenQuiet(): void
    {
        $tester = new CommandTester(new GenerateCommand(new ConfigLoader(), new SchemaLoader()));
        $exitCode = $tester->execute(['--config-file' => $this->writeConfig(['strict' => 'no'])], [
            'capture_stderr_separately' => true,
            'verbosity' => OutputInterface::VERBOSITY_QUIET,
        ]);

        self::assertSame(Command::FAILURE, $exitCode);
        self::assertSame('', $tester->getDisplay());
        self::assertStringContainsString('The "strict" option must be of type bool', $tester->getErrorOutput());
    }

    public function testAnInvalidJsonSchemaNamesTheFileAndTheError(): void
    {
        file_put_contents($this->directory . '/schema.json', '{"type": "object",}');

        [$exitCode, $display] = $this->generate();

        self::assertSame(Command::FAILURE, $exitCode);
        self::assertStringContainsString(\sprintf('Could not parse JSON Schema "%s/schema.json":', $this->directory), $display);
        // where the error is when seld/jsonlint is installed, the message of json_decode() otherwise
        self::assertMatchesRegularExpression('/Could not parse JSON Schema "[^"]+": (Parse error on line 1|Syntax error)/', $display);
    }

    public function testAFailingPropertyGuessedListenerIsReported(): void
    {
        $dispatcher = new EventDispatcher();
        $dispatcher->addListener(PropertyGuessedEvent::class, static function (): void {
            throw new \RuntimeException('listener bug');
        });

        $registry = new Registry();
        $registry->addSchema(new Schema($this->directory . '/schema.json', 'Jane\Generated', $this->directory . '/generated', 'Test'));
        $registry->addOutputDirectory($this->directory . '/generated');

        try {
            Jane::build([], $dispatcher)->generate($registry);
            self::fail('The listener failure is reported');
        } catch (GenerationListenerException $exception) {
            self::assertSame('A PropertyGuessedEvent listener failed for Test::$name: [RuntimeException] listener bug', $exception->getMessage());
            self::assertInstanceOf(\RuntimeException::class, $exception->getPrevious());
        }
    }

    /**
     * @param array<string, mixed> $config overrides of a single schema configuration
     *
     * @return array{0: int, 1: string} the exit code and the output, errors included
     */
    private function generate(array $config = [], ?GenerateCommand $command = null): array
    {
        $tester = new CommandTester($command ?? new GenerateCommand(new ConfigLoader(), new SchemaLoader()));
        $exitCode = $tester->execute(['--config-file' => $this->writeConfig($config)]);

        return [$exitCode, (string) preg_replace('/\s+/', ' ', $tester->getDisplay())];
    }

    /**
     * @param array<string, mixed> $config
     */
    private function writeConfig(array $config): string
    {
        if (!\array_key_exists('mapping', $config)) {
            $config += [
                'json-schema-file' => $this->directory . '/schema.json',
                'root-class' => 'Test',
                'namespace' => 'Jane\Generated',
                'directory' => $this->directory . '/generated',
            ];
        }

        $configFile = $this->directory . '/.jane';
        file_put_contents($configFile, '<?php return ' . var_export($config, true) . ';');

        return $configFile;
    }
}
