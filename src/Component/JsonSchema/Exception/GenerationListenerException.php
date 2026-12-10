<?php

namespace Jane\Component\JsonSchema\Exception;

use Jane\Component\JsonSchema\Guesser\Guess\ClassGuess;
use Jane\Component\JsonSchema\Guesser\Guess\Property;
use Jane\Component\JsonSchemaRuntime\Exception\JaneExceptionInterface;

/**
 * Thrown when a listener of a generation event fails: the failure is the
 * listener's, not the schema's, so it is reported as such.
 *
 * It does not extend \RuntimeException on purpose: the OpenAPI generation
 * defers the runtime failures of the classes a whitelist may prune, and must
 * not defer this one.
 */
final class GenerationListenerException extends \Exception implements JaneExceptionInterface
{
    public static function forPropertyGuessed(ClassGuess $class, Property $property, \Throwable $previous): self
    {
        return new self(\sprintf('A PropertyGuessedEvent listener failed for %s::$%s: [%s] %s', $class->getName(), $property->getPhpName(), get_debug_type($previous), $previous->getMessage()), 0, $previous);
    }
}
