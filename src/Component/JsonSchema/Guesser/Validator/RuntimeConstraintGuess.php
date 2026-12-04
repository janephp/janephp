<?php

namespace Jane\Component\JsonSchema\Guesser\Validator;

/**
 * A constraint shipped with the generated code (Runtime\Normalizer namespace of
 * the schema) instead of Symfony: the constraint class is its short name, the
 * generator resolves its namespace and copies it into the generated code.
 */
class RuntimeConstraintGuess extends ValidatorGuess
{
    public const ONLY_FOR_TYPE = 'OnlyForType';
    public const PROPERTIES = 'PropertiesConstraint';
    public const JSON_EQUAL_TO = 'JsonEqualTo';

    /**
     * Wraps the guesses so they only apply to string values. Unless $always,
     * a schema that only accepts strings keeps them unwrapped: its type
     * constraint already reports any other value.
     *
     * @param ValidatorGuess[] $guesses
     *
     * @return ValidatorGuess[]
     */
    public static function forStrings(object $object, array $guesses, bool $always = false): array
    {
        $type = $object->type ?? null;

        if ([] === $guesses || (!$always && ('string' === $type || ['string'] === $type))) {
            return $guesses;
        }

        return [new self(self::ONLY_FOR_TYPE, ['types' => ['string'], 'constraints' => array_values($guesses)])];
    }
}
