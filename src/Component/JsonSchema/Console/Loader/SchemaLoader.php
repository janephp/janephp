<?php

namespace Jane\Component\JsonSchema\Console\Loader;

use Jane\Component\JsonSchema\Exception\InvalidOptionException;
use Jane\Component\JsonSchema\Registry\Schema;
use Jane\Component\JsonSchema\Registry\SchemaInterface;
use Symfony\Component\OptionsResolver\Exception\ExceptionInterface as OptionsResolverException;
use Symfony\Component\OptionsResolver\OptionsResolver;

class SchemaLoader implements SchemaLoaderInterface
{
    /** A PHP namespace: identifiers separated by single backslashes, without leading nor trailing backslash */
    public const NAMESPACE_PATTERN = '/^[A-Za-z_\x80-\xff][\w\x80-\xff]*(\\\\[A-Za-z_\x80-\xff][\w\x80-\xff]*)*$/D';

    public function resolve(string $schema, array $options = []): SchemaInterface
    {
        $optionsResolver = new OptionsResolver();

        $optionsResolver->setDefined($this->getDefinedOptions());
        $optionsResolver->setRequired($this->getRequiredOptions());
        $optionsResolver->setAllowedTypes('namespace', 'string');
        $optionsResolver->setAllowedValues('namespace', static fn (string $namespace): bool => 1 === preg_match(self::NAMESPACE_PATTERN, $namespace));
        $optionsResolver->setAllowedTypes('directory', 'string');
        if ($optionsResolver->isDefined('root-class')) {
            $optionsResolver->setAllowedTypes('root-class', 'string');
        }

        try {
            $options = $optionsResolver->resolve($options);
        } catch (OptionsResolverException $exception) {
            throw new InvalidOptionException(\sprintf('Invalid options for the schema "%s": %s', $schema, $exception->getMessage()), 0, $exception);
        }

        return $this->newSchema($schema, $options);
    }

    protected function newSchema(string $schema, array $options): SchemaInterface
    {
        return new Schema($schema, $options['namespace'], $options['directory'], $options['root-class'] ?? '');
    }

    protected function getDefinedOptions(): array
    {
        return [
            'json-schema-file',
            'reference',
            'date-format',
            'full-date-format',
            'date-prefer-interface',
            'date-input-format',
            'strict',
            'use-fixer',
            'fixer-config-file',
            'clean-generated',
            'use-cacheable-supports-method',
            'skip-null-values',
            'skip-required-fields',
            'validation',
            'validators',
            'include-null-value',
            'enums-as-objects',
            'enums-unknown-value',
            'default-additional-properties',
            'allow-external-refs',
            'external-ref-allowed-hosts',
            'external-ref-follow-redirects',
            'allowed-local-ref-roots',
        ];
    }

    protected function getRequiredOptions(): array
    {
        return [
            'root-class',
            'namespace',
            'directory',
        ];
    }
}
