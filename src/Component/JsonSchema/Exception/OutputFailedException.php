<?php

namespace Jane\Component\JsonSchema\Exception;

use Jane\Component\JsonSchemaRuntime\Exception\JaneExceptionInterface;

/**
 * Thrown when the generated files cannot be written or fixed (php-cs-fixer
 * failure, unwritable directory), after a successful generation.
 */
class OutputFailedException extends \RuntimeException implements JaneExceptionInterface
{
    public function __construct(\Throwable $previous)
    {
        parent::__construct(\sprintf('Could not write the generated files: %s', $previous->getMessage()), 0, $previous);
    }
}
