<?php

namespace Jane\Component\JsonSchema\Exception;

use Jane\Component\JsonSchemaRuntime\Exception\JaneExceptionInterface;

/**
 * Thrown when a generation option, from the console configuration or given
 * to a `build()` entry point, has a wrong type or value, or is set where it
 * is not supported.
 */
class InvalidOptionException extends \InvalidArgumentException implements JaneExceptionInterface
{
}
