<?php

namespace Jane\Component\JsonSchema\Tests\Expected\NullHandling\Runtime\Normalizer;

use Symfony\Component\Validator\Constraint;
/**
 * Validates a value against the generated constraint of another model, built on
 * first use only: a model that references itself, directly or through other
 * models, would otherwise build its own constraint forever.
 */
class ReferenceConstraint extends Constraint
{
    /**
     * @param class-string<Constraint> $class  the generated constraint of the referenced model
     * @param string[]|null            $groups
     */
    public function __construct(public string $class, ?array $groups = null, mixed $payload = null)
    {
        parent::__construct(null, $groups, $payload);
    }
}