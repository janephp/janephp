<?php

namespace Jane\Component\OpenApi2\SchemaParser;

use Jane\Component\OpenApi2\JsonSchema\Model\OpenApi;
use Jane\Component\OpenApiCommon\SchemaParser\SchemaParser as CommonSchemaParser;

/**
 * @method OpenApi parseSchema(string $openApiSpecPath)
 * @method OpenApi denormalize($openApiSpecData, $openApiSpecPath)
 */
class SchemaParser extends CommonSchemaParser
{
    protected const OPEN_API_MODEL = OpenApi::class;
    protected const OPEN_API_VERSION_MAJOR = '2';

    protected function validSchema($openApiSpecData): bool
    {
        if (!\is_array($openApiSpecData) || !\array_key_exists('swagger', $openApiSpecData)) {
            return false;
        }

        $version = self::versionString($openApiSpecData['swagger']);

        return null !== $version && version_compare($version, '2.0', '>=') && version_compare($version, '3.0', '<');
    }

    /**
     * An unquoted `swagger: 2.0` in YAML is read as the float 2.0, which PHP turns into "2": read it as "2.0".
     */
    protected function denormalize($openApiSpecData, $openApiSpecPath)
    {
        if (\is_array($openApiSpecData) && (\is_float($openApiSpecData['swagger'] ?? null) || \is_int($openApiSpecData['swagger'] ?? null))) {
            $openApiSpecData['swagger'] = self::versionString($openApiSpecData['swagger']);
        }

        return parent::denormalize($openApiSpecData, $openApiSpecPath);
    }

    private static function versionString(mixed $version): ?string
    {
        return match (true) {
            \is_float($version), \is_int($version) => \sprintf('%.1f', $version),
            \is_string($version) => $version,
            default => null,
        };
    }

    /**
     * @param array<mixed> $openApiSpecData
     *
     * @return array<string>
     */
    protected function validateSchema(array $openApiSpecData): array
    {
        return array_merge(
            SecuritySchemeValidator::validate($openApiSpecData),
            FetchModeValidator::validate($openApiSpecData)
        );
    }
}
