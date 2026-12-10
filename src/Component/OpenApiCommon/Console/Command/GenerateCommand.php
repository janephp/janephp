<?php

namespace Jane\Component\OpenApiCommon\Console\Command;

use Jane\Component\JsonSchema\Console\Command\GenerateCommand as BaseGenerateCommand;
use Jane\Component\JsonSchema\Console\Loader\ConfigLoaderInterface;
use Jane\Component\JsonSchema\Console\Loader\SchemaLoaderInterface;
use Jane\Component\JsonSchema\Generator\ChainGenerator;
use Jane\Component\JsonSchema\Registry\Registry as BaseRegistry;
use Jane\Component\OpenApiCommon\Console\Loader\OpenApiMatcher;
use Jane\Component\OpenApiCommon\JaneOpenApi;
use Jane\Component\OpenApiCommon\Registry\Registry;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\EventDispatcher\EventDispatcherInterface;

#[AsCommand(name: 'generate', description: 'Generate an api client: class, normalizers and resources given a specific Json OpenApi file')]
class GenerateCommand extends BaseGenerateCommand
{
    private OpenApiMatcher $matcher;

    public function __construct(ConfigLoaderInterface $configLoader, SchemaLoaderInterface $schemaLoader, OpenApiMatcher $matcher)
    {
        parent::__construct($configLoader, $schemaLoader);
        $this->matcher = $matcher;
    }

    public function configure(): void
    {
        $this->addOption('config-file', 'c', InputOption::VALUE_REQUIRED, 'File to use for Jane OpenAPI configuration', '.jane-openapi');
    }

    /**
     * @param Registry $registry
     */
    protected function createGenerator(BaseRegistry $registry, array $options, EventDispatcherInterface $dispatcher): ChainGenerator
    {
        /** @var class-string<JaneOpenApi> $openApiClass */
        $openApiClass = $registry->getOpenApiClass();

        return $openApiClass::build($options, $dispatcher);
    }

    protected function schemaOptions(): array
    {
        return ['namespace', 'directory'];
    }

    protected function registryOptions(): array
    {
        return ['whitelisted-paths', 'throw-unexpected-status-code', 'generate-error-exceptions', 'pagination', 'custom-query-resolver'];
    }

    protected function newRegistry(string $schemaFile, array $options): Registry
    {
        $registry = new Registry();
        $registry->setOpenApiClass($this->matcher->match($schemaFile));
        $registry->setWhitelistedPaths($options['whitelisted-paths'] ?? []);
        $registry->setThrowUnexpectedStatusCode($options['throw-unexpected-status-code'] ?? true);
        $registry->setGenerateErrorExceptions($options['generate-error-exceptions'] ?? true);
        $registry->setPagination($options['pagination'] ?? []);

        $customQueryResolver = [];
        foreach ($options['custom-query-resolver'] ?? [] as $path => $methods) {
            if (!\array_key_exists($path, $customQueryResolver)) {
                $customQueryResolver[$path] = [];
            }

            foreach ($methods as $method => $parameters) {
                $method = mb_strtolower($method);
                if (!\array_key_exists($method, $customQueryResolver[$path])) {
                    $customQueryResolver[$path][$method] = [];
                }

                if ('__type' === $path) {
                    // here, variables has a different meaning:
                    // - path => '__type', meta-key to handle all types of ...
                    // - method => will contains the type of the query parameter where to apply this normalizer
                    // - parameters => will contains the class to apply
                    $customQueryResolver['__type'][$method] = $this->formatClassName($parameters);
                    continue;
                }

                foreach ($parameters as $name => $class) {
                    if (!\array_key_exists($name, $customQueryResolver[$path][$method])) {
                        $customQueryResolver[$path][$method][$name] = [];
                    }

                    $customQueryResolver[$path][$method][$name] = $this->formatClassName($class);
                }
            }
        }
        $registry->setCustomQueryResolver($customQueryResolver);

        return $registry;
    }

    private function formatClassName(string $class): string
    {
        if ('\\' === $class[0]) {
            return $class;
        }

        return '\\' . $class;
    }
}
