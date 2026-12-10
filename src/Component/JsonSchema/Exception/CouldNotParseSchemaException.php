<?php

namespace Jane\Component\JsonSchema\Exception;

use Jane\Component\JsonSchemaRuntime\Exception\JaneExceptionInterface;
use Seld\JsonLint\JsonParser;

/**
 * Thrown when a schema file cannot be read or is not valid JSON.
 */
class CouldNotParseSchemaException extends \RuntimeException implements JaneExceptionInterface
{
    public static function fromJsonError(string $path, string $contents, \JsonException $exception): self
    {
        return new self(\sprintf('Could not parse JSON Schema "%s": %s', $path, self::describeJsonError($contents, $exception)), 0, $exception);
    }

    /**
     * The error of a document that is not valid JSON: where it is when
     * seld/jsonlint is installed, else the message of `json_decode()`.
     */
    public static function describeJsonError(string $contents, \JsonException $exception): string
    {
        if (class_exists(JsonParser::class)) {
            $lintError = (new JsonParser())->lint($contents);

            if (null !== $lintError) {
                return str_replace("\n", ' ', $lintError->getMessage());
            }
        }

        return $exception->getMessage();
    }
}
