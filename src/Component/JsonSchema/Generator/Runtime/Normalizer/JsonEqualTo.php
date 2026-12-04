<?php

use Symfony\Component\Validator\Constraints\EqualTo;
use Symfony\Component\Validator\Constraints\EqualToValidator;

/**
 * EqualTo accepting an object or array value: before Symfony 8, an array
 * passed to EqualTo is read as its options, so it is set after construction.
 */
class JsonEqualTo extends EqualTo
{
    /**
     * @param string[]|null $groups
     */
    public function __construct(mixed $value, ?string $message = null, ?array $groups = null, mixed $payload = null)
    {
        parent::__construct(value: true, message: $message, groups: $groups, payload: $payload);

        $this->value = $value;
    }

    public function validatedBy(): string
    {
        return EqualToValidator::class;
    }
}
