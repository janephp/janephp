<?php

namespace Jane\Component\JsonSchema\Guesser\Validator;

/**
 * A value validated by the generated constraint of a model.
 *
 * The constraint class is the short name of that constraint: the generator
 * resolves its namespace from the class reference, and emits it through the
 * runtime ReferenceConstraint, which builds it on first use only. Building it
 * eagerly makes a model that references itself build its own constraint
 * forever.
 */
class ReferenceGuess extends ValidatorGuess
{
    public function __construct(string $constraintClass, ?string $classReference, ?string $subProperty = null)
    {
        parent::__construct($constraintClass, [], $subProperty, $classReference);
    }
}
