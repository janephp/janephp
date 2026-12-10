<?php

namespace Jane\Component\JsonSchema\Console\Loader;

use Jane\Component\JsonSchema\Exception\InvalidOptionException;
use Jane\Component\JsonSchema\Generator\Options;
use Symfony\Component\OptionsResolver\Exception\ExceptionInterface as OptionsResolverException;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ConfigLoader implements ConfigLoaderInterface
{
    public function fileKey(): string
    {
        return 'json-schema-file';
    }

    public function load(string $path): array
    {
        if (!file_exists($path)) {
            $phpPath = $path . '.php';
            if (file_exists($phpPath)) {
                $path = $phpPath;
            }
        }

        if (!file_exists($path)) {
            throw new \RuntimeException(\sprintf('Config file %s does not exist', $path));
        }

        $options = require $path;

        if (!\is_array($options)) {
            throw new \RuntimeException(\sprintf('Invalid config file specified or invalid return type in file %s', $path));
        }

        return $this->resolveConfiguration($options);
    }

    /**
     * @throws InvalidOptionException when an option is unknown, missing, or has a wrong type or value
     */
    protected function resolveConfiguration(array $options = []): array
    {
        $optionsResolver = new OptionsResolver();
        $optionsResolver->setDefaults($this->resolveConfigurationDefaults());

        if (\array_key_exists($this->fileKey(), $options)) {
            $optionsResolver->setRequired($this->resolveConfigurationRequired());
            $optionsResolver->setAllowedTypes('namespace', 'string');
            $optionsResolver->setAllowedValues('namespace', static fn (string $namespace): bool => 1 === preg_match(SchemaLoader::NAMESPACE_PATTERN, $namespace));
        } else {
            $optionsResolver->setRequired([
                'mapping',
            ]);
            $optionsResolver->setAllowedTypes('mapping', 'array');
        }

        try {
            $configuration = $optionsResolver->resolve($options);
        } catch (OptionsResolverException $exception) {
            throw new InvalidOptionException($exception->getMessage(), 0, $exception);
        }

        // Checks the type and value of each generation option before any work starts
        Options::fromArray($configuration);

        return $configuration;
    }

    protected function resolveConfigurationRequired(): array
    {
        return [
            $this->fileKey(),
            'root-class',
            'namespace',
            'directory',
        ];
    }

    protected function resolveConfigurationDefaults(): array
    {
        $defaults = Options::defaults()->toArray();

        // OpenAPI-specific options are not part of the JsonSchema vocabulary: nothing in the
        // JsonSchema generation reads them, so they are rejected as unknown options.
        unset($defaults['whitelisted-paths'], $defaults['endpoint-generator'], $defaults['operation-namings'], $defaults['custom-query-resolver'], $defaults['throw-unexpected-status-code'], $defaults['generate-error-exceptions'], $defaults['pagination'], $defaults['custom-string-format-mapping'], $defaults['default-fetch-mode']);

        // The console historically treats an unspecified 'reference' as true.
        return array_merge($defaults, [
            'reference' => true,
        ]);
    }
}
