<?php

namespace Jane\Component\JsonSchema\Console\Command;

use Jane\Component\JsonSchema\Console\GenerationProgressSubscriber;
use Jane\Component\JsonSchema\Console\Loader\ConfigLoaderInterface;
use Jane\Component\JsonSchema\Console\Loader\SchemaLoaderInterface;
use Jane\Component\JsonSchema\Exception\InvalidOptionException;
use Jane\Component\JsonSchema\Exception\OutputFailedException;
use Jane\Component\JsonSchema\Generator\ChainGenerator;
use Jane\Component\JsonSchema\Generator\Options;
use Jane\Component\JsonSchema\Jane;
use Jane\Component\JsonSchema\Printer;
use Jane\Component\JsonSchema\Registry\Registry;
use Jane\Component\JsonSchemaRuntime\Exception\JaneExceptionInterface;
use PhpParser\PrettyPrinter\Standard;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Exception\InvalidArgumentException;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\ConsoleOutputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;
use Symfony\Component\EventDispatcher\EventDispatcher;
use Symfony\Component\EventDispatcher\EventDispatcherInterface;

#[AsCommand(name: 'generate', description: 'Generate a set of class and normalizers given a specific Json Schema file')]
class GenerateCommand extends Command
{
    public function __construct(
        protected ConfigLoaderInterface $configLoader,
        protected SchemaLoaderInterface $schemaLoader,
    ) {
        parent::__construct();
    }

    public function configure(): void
    {
        $this->addOption('config-file', 'c', InputOption::VALUE_REQUIRED, 'File to use for Jane configuration', '.jane');
    }

    public function execute(InputInterface $input, OutputInterface $output): int
    {
        try {
            return $this->executeGeneration($input, $output);
        } catch (JaneExceptionInterface $exception) {
            $this->renderError($input, $output, $exception->getMessage());

            return Command::FAILURE;
        }
    }

    protected function executeGeneration(InputInterface $input, OutputInterface $output): int
    {
        $options = $this->configLoader->load($this->configFileOption($input));
        $registries = $this->registries($options);
        $dispatcher = new EventDispatcher();
        $progress = null;

        if ($output->getVerbosity() > OutputInterface::VERBOSITY_QUIET) {
            $progress = new GenerationProgressSubscriber(new SymfonyStyle($input, $output));
            $dispatcher->addSubscriber($progress);
        }

        foreach ($registries as $registry) {
            $generator = $this->createGenerator($registry, $options, $dispatcher);
            $printer = $this->createPrinter($options);

            $generator->generate($registry);

            try {
                $printer->output($registry, $output);
            } catch (JaneExceptionInterface $exception) {
                throw $exception;
            } catch (\RuntimeException $exception) {
                throw new OutputFailedException($exception);
            }

            // Only once the files are written: writing or fixing them may still fail
            $progress?->printSuccess();
        }

        return Command::SUCCESS;
    }

    protected function createGenerator(Registry $registry, array $options, EventDispatcherInterface $dispatcher): ChainGenerator
    {
        return Jane::build($options, $dispatcher);
    }

    protected function createPrinter(array $options): Printer
    {
        $fixerConfigFile = '';

        if (\array_key_exists('fixer-config-file', $options) && null !== $options['fixer-config-file']) {
            $fixerConfigFile = $options['fixer-config-file'];
        }

        $printer = new Printer(new Standard(['shortArraySyntax' => true]), $fixerConfigFile);

        if (\array_key_exists('use-fixer', $options) && \is_bool($options['use-fixer'])) {
            $printer->setUseFixer($options['use-fixer']);
        }
        if (\array_key_exists('clean-generated', $options) && \is_bool($options['clean-generated'])) {
            $printer->setCleanGenerated($options['clean-generated']);
        }

        return $printer;
    }

    /**
     * Renders an error on the error output, even with `--quiet`: a failure must not go unnoticed.
     */
    protected function renderError(InputInterface $input, OutputInterface $output, string $message): void
    {
        $errorOutput = $output instanceof ConsoleOutputInterface ? $output->getErrorOutput() : $output;
        $verbosity = $errorOutput->getVerbosity();

        if (OutputInterface::VERBOSITY_QUIET === $verbosity) {
            $errorOutput->setVerbosity(OutputInterface::VERBOSITY_NORMAL);
        }

        try {
            (new SymfonyStyle($input, $errorOutput))->error($message);
        } finally {
            $errorOutput->setVerbosity($verbosity);
        }
    }

    protected function configFileOption(InputInterface $input): string
    {
        $configFile = $input->getOption('config-file');

        if (!\is_string($configFile) || '' === $configFile) {
            throw new InvalidArgumentException('The "--config-file" option must be a non-empty file path.');
        }

        return $configFile;
    }

    protected function registries(array $options): array
    {
        $registries = [];
        if (\array_key_exists($fileKey = $this->configLoader->fileKey(), $options)) {
            $localRegistry = $this->newRegistry($options[$fileKey], $options);
            $localRegistry->addSchema($this->schemaLoader->resolve($options[$fileKey], $options));
            $localRegistry->addOutputDirectory($options['directory']);

            $registries[] = $localRegistry;
        } else {
            // The registry options of the root apply to each entry that does not set them
            $rootRegistryOptions = array_intersect_key($options, array_flip($this->registryOptions()));

            foreach ($options['mapping'] as $schema => $schemaOptions) {
                $schemaOptions = array_merge($rootRegistryOptions, $this->mappingEntryOptions($schema, $schemaOptions, $options));
                $mappedSchema = $this->schemaLoader->resolve($schema, $schemaOptions);
                $mappedRegistry = $this->newRegistry($schema, $schemaOptions);

                if (!\array_key_exists($hash = $mappedRegistry->getOptionsHash(), $registries)) {
                    $registries[$hash] = $mappedRegistry;
                }

                $registries[$hash]->addSchema($mappedSchema);
                $registries[$hash]->addOutputDirectory($schemaOptions['directory']);
            }
        }

        return $registries;
    }

    /**
     * The options a `mapping` entry may set, besides the registry options.
     *
     * One generator guesses every schema of a registry together, so that
     * references between them resolve: the generation options apply to the
     * whole configuration and are set at its root.
     *
     * @return list<string>
     */
    protected function schemaOptions(): array
    {
        return ['root-class', 'namespace', 'directory'];
    }

    /**
     * The options a `mapping` entry may set to override the root value: each
     * set of values gets its own registry.
     *
     * @return list<string>
     */
    protected function registryOptions(): array
    {
        return [];
    }

    /**
     * @param array<string, mixed> $rootOptions
     *
     * @return array<string, mixed>
     *
     * @throws InvalidOptionException when the entry sets an option it does not support
     */
    private function mappingEntryOptions(string $schema, mixed $entryOptions, array $rootOptions): array
    {
        if (!\is_array($entryOptions)) {
            throw new InvalidOptionException(\sprintf('The "mapping" entry "%s" must be an array of options; %s given.', $schema, get_debug_type($entryOptions)));
        }

        $supported = array_merge($this->schemaOptions(), $this->registryOptions());

        foreach (array_keys($entryOptions) as $name) {
            if (\in_array($name, $supported, true)) {
                continue;
            }

            if (\array_key_exists($name, $rootOptions)) {
                throw new InvalidOptionException(\sprintf('Option "%s" in the "mapping" entry "%s" is not supported per entry: set it at the root of the configuration.', $name, $schema));
            }

            throw new InvalidOptionException(\sprintf('Unknown option "%s" in the "mapping" entry "%s": an entry supports "%s".', $name, $schema, implode('", "', $supported)));
        }

        // Checks the type of the registry options the entry sets
        Options::fromArray(array_intersect_key($entryOptions, array_flip($this->registryOptions())));

        return $entryOptions;
    }

    protected function newRegistry(string $schemaFile, array $options): Registry
    {
        return new Registry();
    }
}
