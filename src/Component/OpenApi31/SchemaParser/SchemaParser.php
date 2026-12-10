<?php

namespace Jane\Component\OpenApi31\SchemaParser;

use Jane\Component\OpenApi31\JsonSchema\Model\OpenApi;
use Jane\Component\OpenApiCommon\Exception\UnsupportedOpenApiVersionException;
use Jane\Component\OpenApiCommon\SchemaParser\ParameterStyleValidator;
use Jane\Component\OpenApiCommon\SchemaParser\SchemaParser as CommonSchemaParser;

/**
 * @method OpenApi parseSchema(string $openApiSpecPath)
 * @method OpenApi denormalize($openApiSpecData, $openApiSpecPath)
 */
class SchemaParser extends CommonSchemaParser
{
    protected const OPEN_API_MODEL = OpenApi::class;
    protected const OPEN_API_VERSION_MAJOR = '3.1';

    /**
     * OpenAPI 3.1 and 3.2 documents: 3.2 is a backward-compatible minor version, generated as 3.1.
     */
    protected function validSchema($openApiSpecData): bool
    {
        return \is_array($openApiSpecData) && \array_key_exists('openapi', $openApiSpecData) && version_compare($openApiSpecData['openapi'], '3.1.0', '>=') && version_compare($openApiSpecData['openapi'], '4.0.0', '<');
    }

    protected function denormalize($openApiSpecData, $openApiSpecPath)
    {
        if (\is_array($openApiSpecData) && \is_string($openApiSpecData['openapi'] ?? null) && version_compare($openApiSpecData['openapi'], '4.0.0', '>=')) {
            throw new UnsupportedOpenApiVersionException(\sprintf('OpenAPI %s is not supported: only OpenAPI 2.0, 3.0 and 3.1 documents can be generated (3.2 is generated as 3.1).', $openApiSpecData['openapi']));
        }

        if (\is_array($openApiSpecData)) {
            $openApiSpecData = ParameterNameResolver::resolve($openApiSpecData);
        }

        return parent::denormalize($openApiSpecData, $openApiSpecPath);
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
            FetchModeValidator::validate($openApiSpecData),
            ParameterStyleValidator::validate($openApiSpecData)
        );
    }
}
