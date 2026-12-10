<?php

namespace Jane\Component\OpenApiCommon\SchemaParser;

use Jane\Component\JsonSchema\Exception\CouldNotParseSchemaException;
use Jane\Component\JsonSchema\Exception\InvalidSchemaException;
use Jane\Component\JsonSchemaRuntime\ReferenceResolver;
use Jane\Component\JsonSchemaRuntime\SchemaIdentifiers;
use Jane\Component\OpenApiCommon\Exception\CouldNotParseException;
use Jane\Component\OpenApiCommon\Exception\OpenApiVersionSupportException;
use Jane\Component\OpenApiCommon\Exception\UnsupportedOpenApiVersionException;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Yaml\Exception\ExceptionInterface as YamlException;
use Symfony\Component\Yaml\Yaml;

abstract class SchemaParser
{
    /** @var array<string, mixed> */
    private array $parsed = [];

    protected const OPEN_API_MODEL = null;
    protected const OPEN_API_VERSION_MAJOR = null;

    public function __construct(
        private readonly DenormalizerInterface $denormalizer,
    ) {
    }

    public function parseSchema(string $openApiSpecPath)
    {
        if (!\array_key_exists($openApiSpecPath, $this->parsed)) {
            $openApiSpecContents = @file_get_contents($openApiSpecPath);

            if (false === $openApiSpecContents) {
                throw new CouldNotParseException(\sprintf('Could not read schema "%s".', $openApiSpecPath));
            }

            $jsonException = null;

            try {
                return $this->parsed[$openApiSpecPath] = $this->deserialize($openApiSpecContents, $openApiSpecPath);
            } catch (InvalidSchemaException $exception) {
                // Structural violations do not depend on the serialization format,
                // retrying as YAML would only report the same problem again.
                throw $exception;
            } catch (\TypeError $exception) {
                throw new CouldNotParseException(\sprintf('Could not parse schema "%s": "%s"', $openApiSpecPath, $exception->getMessage()));
            } catch (\Exception $exception) {
                $jsonException = $exception;
            }

            // A document that is not valid JSON but starts like JSON is read as YAML (whose flow
            // syntax accepts a trailing comma, for instance); when that does not give an OpenAPI
            // document either, the JSON error is the one to report.
            $invalidJson = $jsonException instanceof \JsonException && \in_array(ltrim($openApiSpecContents)[0] ?? '', ['{', '['], true);
            $jsonError = static fn (): string => $jsonException instanceof \JsonException ? CouldNotParseSchemaException::describeJsonError($openApiSpecContents, $jsonException) : $jsonException->getMessage();

            try {
                $content = Yaml::parse(
                    $openApiSpecContents,
                    Yaml::PARSE_DATETIME | Yaml::PARSE_EXCEPTION_ON_INVALID_TYPE
                );

                return $this->parsed[$openApiSpecPath] = $this->denormalize($content, $openApiSpecPath);
            } catch (InvalidSchemaException|UnsupportedOpenApiVersionException $exception) {
                throw $exception;
            } catch (OpenApiVersionSupportException|YamlException $yamlException) {
                if ($invalidJson) {
                    throw new CouldNotParseException(\sprintf('Could not parse schema "%s" as JSON: %s', $openApiSpecPath, $jsonError()), 0, $yamlException);
                }

                if ($yamlException instanceof OpenApiVersionSupportException) {
                    throw $yamlException;
                }

                throw new CouldNotParseException(\sprintf("Could not parse schema \"%s\" in JSON nor YAML format:\n- JSON error: \"%s\"\n- YAML error: \"%s\"\n", $openApiSpecPath, $jsonError(), $yamlException->getMessage()));
            } catch (\TypeError $exception) {
                throw new CouldNotParseException(\sprintf('Could not parse schema "%s": "%s"', $openApiSpecPath, $exception->getMessage()));
            }
        }

        return $this->parsed[$openApiSpecPath];
    }

    protected function deserialize($openApiSpecContents, $openApiSpecPath)
    {
        $openApiData = json_decode($openApiSpecContents, true, 512, \JSON_THROW_ON_ERROR);

        return $this->denormalize($openApiData, $openApiSpecPath);
    }

    abstract protected function validSchema($openApiSpecData): bool;

    /**
     * Checks the raw decoded document for features unsupported by the target
     * OpenAPI version, returning one human readable error per violation.
     *
     * @param array<mixed> $openApiSpecData
     *
     * @return array<string>
     */
    protected function validateSchema(array $openApiSpecData): array
    {
        return [];
    }

    protected function denormalize($openApiSpecData, $openApiSpecPath)
    {
        if (!$this->validSchema($openApiSpecData)) {
            throw new OpenApiVersionSupportException(\sprintf('Only OpenAPI v%s specifications and up are supported, use an external tool to convert your api files', static::OPEN_API_VERSION_MAJOR));
        }

        // "$id", "$anchor" and "$dynamicRef" references are rewritten to the location they designate
        if (\is_array($openApiSpecData)) {
            $identifiers = new SchemaIdentifiers(ReferenceResolver::default());
            $openApiSpecData = $identifiers->process($openApiSpecData, $identifiers->documentKey($openApiSpecPath));
        }

        $errors = $this->validateSchema($openApiSpecData);

        if ([] !== $errors) {
            throw new InvalidSchemaException($errors);
        }

        return $this->denormalizer->denormalize(
            $openApiSpecData,
            static::OPEN_API_MODEL,
            'json',
            [
                'document-origin' => $openApiSpecPath,
            ]
        );
    }
}
