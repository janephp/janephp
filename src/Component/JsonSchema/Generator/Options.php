<?php

declare(strict_types=1);

namespace Jane\Component\JsonSchema\Generator;

use Jane\Component\JsonSchema\Exception\InvalidOptionException;

/**
 * Frozen value object describing the generation options understood by the
 * JsonSchema and OpenAPI components.
 *
 * It is the single source of defaults for every option family: the
 * JsonSchema/OAI3/OAI31 `build()` entry points, the guesser factories and the
 * console configuration all hydrate from {@see self::fromArray()}, so a new
 * option only needs a default declared in one place.
 *
 * Public entry points keep accepting plain arrays as before; the DTO is
 * hydrated from them and its frozen values are consumed internally.
 */
final class Options
{
    /** Keep the historical behavior: an unknown enum value throws a \ValueError on denormalization. */
    public const ENUMS_UNKNOWN_VALUE_THROW = 'throw';
    /** Denormalize an unknown enum value to null. */
    public const ENUMS_UNKNOWN_VALUE_NULL = 'null';
    /** Keep an unknown enum value as its raw scalar. */
    public const ENUMS_UNKNOWN_VALUE_SCALAR = 'scalar';
    public const ENUMS_UNKNOWN_VALUES = [
        self::ENUMS_UNKNOWN_VALUE_THROW,
        self::ENUMS_UNKNOWN_VALUE_NULL,
        self::ENUMS_UNKNOWN_VALUE_SCALAR,
    ];

    /**
     * Values of the `default-fetch-mode` option, kept in sync with the
     * `Jane\Component\OpenApiRuntime\Client\FetchMode` enum: plain strings, as
     * JsonSchema does not depend on the OpenAPI runtime, and an enum value is
     * not a constant expression on PHP 8.1.
     */
    public const FETCH_MODES = ['lazy', 'eager', 'preload'];

    /** Interface an `endpoint-generator` instance implements (a string: JsonSchema does not depend on OpenApiCommon) */
    private const ENDPOINT_GENERATOR_INTERFACE = 'Jane\Component\OpenApiCommon\Generator\EndpointGeneratorInterface';

    /**
     * Accepted type of each option given to {@see self::fromArray()}, as
     * `get_debug_type()` names it. `null` is accepted by every option and
     * stands for its default. `validation` is checked by
     * {@see ValidationOption::fromConfig()} and `endpoint-generator` on its own.
     */
    private const TYPES = [
        'reference' => 'bool',
        'strict' => 'bool',
        'full-date-format' => 'string',
        'date-format' => 'string',
        'date-input-format' => 'string',
        'date-prefer-interface' => 'bool',
        'use-fixer' => 'bool',
        'fixer-config-file' => 'string',
        'clean-generated' => 'bool',
        'use-cacheable-supports-method' => 'bool',
        'skip-null-values' => 'bool',
        'skip-required-fields' => 'bool',
        'custom-string-format-mapping' => 'array',
        'validators' => 'array',
        'include-null-value' => 'bool',
        'enums-as-objects' => 'bool',
        'enums-unknown-value' => 'string',
        'default-additional-properties' => 'bool',
        'default-fetch-mode' => 'string',
        'allow-external-refs' => 'bool',
        'external-ref-allowed-hosts' => 'array',
        'external-ref-follow-redirects' => 'bool',
        'allowed-local-ref-roots' => 'array',
        'whitelisted-paths' => 'array',
        'operation-namings' => 'array',
        'custom-query-resolver' => 'array',
        'throw-unexpected-status-code' => 'bool',
        'generate-error-exceptions' => 'bool',
        'pagination' => 'array',
    ];

    public function __construct(
        public readonly bool $reference = false,
        public readonly bool $strict = true,
        public readonly string $fullDateFormat = 'Y-m-d',
        public readonly string $dateFormat = \DateTimeInterface::RFC3339,
        public readonly ?string $dateInputFormat = null,
        public readonly ?bool $datePreferInterface = null,
        public readonly bool $useFixer = false,
        public readonly ?string $fixerConfigFile = null,
        public readonly bool $cleanGenerated = true,
        public readonly ?bool $useCacheableSupportsMethod = null,
        public readonly bool $skipNullValues = true,
        public readonly bool $skipRequiredFields = false,
        /** @var array<string, string> */
        public readonly array $customStringFormatMapping = [],
        public readonly false|ValidationOption $validation = false,
        /** @var list<\Jane\Component\JsonSchema\Guesser\Validator\ValidatorInterface> */
        public readonly array $validators = [],
        public readonly bool $includeNullValue = true,
        public readonly bool $enumsAsObjects = false,
        /** How generated enums denormalize a value outside the enum; one of throw, null or scalar */
        public readonly string $enumsUnknownValue = self::ENUMS_UNKNOWN_VALUE_THROW,
        public readonly ?bool $defaultAdditionalProperties = null,
        /** Default fetch mode applied to GET/HEAD operations without an explicit `x-fetch-mode`; one of lazy, eager or preload */
        public readonly ?string $defaultFetchMode = null,
        public readonly bool $allowExternalRefs = false,
        /** @var array<string> */
        public readonly array $externalRefAllowedHosts = [],
        public readonly bool $externalRefFollowRedirects = false,
        /** @var array<string> */
        public readonly array $allowedLocalRefRoots = [],
        public readonly ?array $whitelistedPaths = null,
        /**
         * The class name of an endpoint generator, or an instance of it.
         *
         * @var class-string|\Jane\Component\OpenApiCommon\Generator\EndpointGeneratorInterface|null
         */
        public readonly string|object|null $endpointGenerator = null,
        /** @var list<object> */
        public readonly array $operationNamings = [],
        /** @var array<string, array<string, array<string, string>>> */
        public readonly array $customQueryResolver = [],
        public readonly bool $throwUnexpectedStatusCode = true,
        public readonly bool $generateErrorExceptions = true,
        /**
         * Opt-in paginated client methods: one [path regex, method, config] entry per paginated operation family.
         *
         * @var list<array<mixed>>
         */
        public readonly array $pagination = [],
    ) {
        if (!\in_array($this->enumsUnknownValue, self::ENUMS_UNKNOWN_VALUES, true)) {
            throw new InvalidOptionException(\sprintf('The "enums-unknown-value" option must be one of "%s"; "%s" given.', implode('", "', self::ENUMS_UNKNOWN_VALUES), $this->enumsUnknownValue));
        }

        if (null !== $this->defaultFetchMode && !\in_array($this->defaultFetchMode, self::FETCH_MODES, true)) {
            throw new InvalidOptionException(\sprintf('The "default-fetch-mode" option must be one of "%s"; "%s" given.', implode('", "', self::FETCH_MODES), $this->defaultFetchMode));
        }

        if (\is_object($this->endpointGenerator) && !is_a($this->endpointGenerator, self::ENDPOINT_GENERATOR_INTERFACE)) {
            throw new InvalidOptionException(\sprintf('The "endpoint-generator" option must be a class name or an instance of %s; %s given.', self::ENDPOINT_GENERATOR_INTERFACE, get_debug_type($this->endpointGenerator)));
        }
    }

    public static function defaults(): self
    {
        return new self();
    }

    /**
     * Hydrate the DTO from a raw options array, applying the canonical
     * defaults for any key that was not provided.
     *
     * @param array<string, mixed> $options
     *
     * @throws InvalidOptionException when an option has a wrong type or value
     */
    public static function fromArray(array $options): self
    {
        foreach (self::TYPES as $name => $type) {
            $value = $options[$name] ?? null;

            if (null !== $value && $type !== get_debug_type($value)) {
                throw new InvalidOptionException(\sprintf('The "%s" option must be of type %s; %s given.', $name, $type, get_debug_type($value)));
            }
        }

        $endpointGenerator = $options['endpoint-generator'] ?? null;
        if (null !== $endpointGenerator && !\is_string($endpointGenerator) && !\is_object($endpointGenerator)) {
            throw new InvalidOptionException(\sprintf('The "endpoint-generator" option must be a class name or an instance of %s; %s given.', self::ENDPOINT_GENERATOR_INTERFACE, get_debug_type($endpointGenerator)));
        }

        try {
            $validation = \array_key_exists('validation', $options) ? ValidationOption::fromConfig($options['validation']) : false;
        } catch (\InvalidArgumentException $exception) {
            throw new InvalidOptionException($exception->getMessage(), 0, $exception);
        }

        return new self(
            reference: $options['reference'] ?? false,
            strict: $options['strict'] ?? true,
            fullDateFormat: $options['full-date-format'] ?? 'Y-m-d',
            dateFormat: $options['date-format'] ?? \DateTimeInterface::RFC3339,
            dateInputFormat: $options['date-input-format'] ?? null,
            datePreferInterface: $options['date-prefer-interface'] ?? null,
            useFixer: $options['use-fixer'] ?? false,
            fixerConfigFile: $options['fixer-config-file'] ?? null,
            cleanGenerated: $options['clean-generated'] ?? true,
            useCacheableSupportsMethod: $options['use-cacheable-supports-method'] ?? null,
            skipNullValues: $options['skip-null-values'] ?? true,
            skipRequiredFields: $options['skip-required-fields'] ?? false,
            customStringFormatMapping: $options['custom-string-format-mapping'] ?? [],
            // An explicit 'validation' => null must reach the converter (see
            // above): the `??` operator would silently swallow it.
            validation: $validation,
            validators: $options['validators'] ?? [],
            includeNullValue: $options['include-null-value'] ?? true,
            enumsAsObjects: $options['enums-as-objects'] ?? false,
            enumsUnknownValue: $options['enums-unknown-value'] ?? self::ENUMS_UNKNOWN_VALUE_THROW,
            defaultAdditionalProperties: $options['default-additional-properties'] ?? null,
            defaultFetchMode: $options['default-fetch-mode'] ?? null,
            allowExternalRefs: $options['allow-external-refs'] ?? false,
            externalRefAllowedHosts: $options['external-ref-allowed-hosts'] ?? [],
            externalRefFollowRedirects: $options['external-ref-follow-redirects'] ?? false,
            allowedLocalRefRoots: $options['allowed-local-ref-roots'] ?? [],
            whitelistedPaths: $options['whitelisted-paths'] ?? null,
            endpointGenerator: $options['endpoint-generator'] ?? null,
            operationNamings: $options['operation-namings'] ?? [],
            customQueryResolver: $options['custom-query-resolver'] ?? [],
            throwUnexpectedStatusCode: $options['throw-unexpected-status-code'] ?? true,
            generateErrorExceptions: $options['generate-error-exceptions'] ?? true,
            pagination: $options['pagination'] ?? [],
        );
    }

    /**
     * Export the DTO back to the array representation used by the
     * generation entry points and console configuration.
     *
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'reference' => $this->reference,
            'strict' => $this->strict,
            'full-date-format' => $this->fullDateFormat,
            'date-format' => $this->dateFormat,
            'date-input-format' => $this->dateInputFormat,
            'date-prefer-interface' => $this->datePreferInterface,
            'use-fixer' => $this->useFixer,
            'fixer-config-file' => $this->fixerConfigFile,
            'clean-generated' => $this->cleanGenerated,
            'use-cacheable-supports-method' => $this->useCacheableSupportsMethod,
            'skip-null-values' => $this->skipNullValues,
            'skip-required-fields' => $this->skipRequiredFields,
            'custom-string-format-mapping' => $this->customStringFormatMapping,
            'validation' => $this->validation,
            'validators' => $this->validators,
            'include-null-value' => $this->includeNullValue,
            'enums-as-objects' => $this->enumsAsObjects,
            'enums-unknown-value' => $this->enumsUnknownValue,
            'default-additional-properties' => $this->defaultAdditionalProperties,
            'default-fetch-mode' => $this->defaultFetchMode,
            'allow-external-refs' => $this->allowExternalRefs,
            'external-ref-allowed-hosts' => $this->externalRefAllowedHosts,
            'external-ref-follow-redirects' => $this->externalRefFollowRedirects,
            'allowed-local-ref-roots' => $this->allowedLocalRefRoots,
            'whitelisted-paths' => $this->whitelistedPaths,
            'endpoint-generator' => $this->endpointGenerator,
            'operation-namings' => $this->operationNamings,
            'custom-query-resolver' => $this->customQueryResolver,
            'throw-unexpected-status-code' => $this->throwUnexpectedStatusCode,
            'generate-error-exceptions' => $this->generateErrorExceptions,
            'pagination' => $this->pagination,
        ];
    }
}
