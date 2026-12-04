<?php

declare(strict_types=1);

namespace Jane\Component\JsonSchemaRuntime\Exception;

/**
 * Thrown by a generated normalizer when a required property of the model to
 * normalize was never set: reading it would fail with a raw PHP Error.
 */
class UninitializedPropertyException extends \LogicException implements JaneExceptionInterface
{
    public function __construct(
        private readonly string $class,
        private readonly string $property,
    ) {
        parent::__construct(\sprintf('The required property "%s" of %s must be set before the object is normalized.', $property, $class));
    }

    public function getClass(): string
    {
        return $this->class;
    }

    public function getProperty(): string
    {
        return $this->property;
    }
}
