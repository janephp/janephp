<?php

namespace Jane\Component\JsonSchema\Guesser\Validator\Object_;

use Jane\Component\JsonSchema\Generator\Naming;
use Jane\Component\JsonSchema\Guesser\Guess\ClassGuess;
use Jane\Component\JsonSchema\Guesser\Guess\Property;
use Jane\Component\JsonSchema\Guesser\Validator\NestedSchemaGuessTrait;
use Jane\Component\JsonSchema\Guesser\Validator\RuntimeConstraintGuess;
use Jane\Component\JsonSchema\Guesser\Validator\String_\PatternValidator;
use Jane\Component\JsonSchema\Guesser\Validator\ValidatorInterface;
use Jane\Component\JsonSchema\Registry\Registry;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;

/**
 * Guesses the constraints of the values of "patternProperties" and of an
 * "additionalProperties" schema, for a model only.
 *
 * The guess carries the regex of every pattern (with the constraints of its
 * values, possibly none) and the constraints of the additional values (null
 * when there are none). ValidatorGenerator completes it with the declared
 * properties and the effective additionalProperties value, which depends on a
 * generation option.
 */
class PropertiesValidator implements ValidatorInterface
{
    use NestedSchemaGuessTrait;

    public function __construct(
        ValidatorInterface $chainValidator,
        DenormalizerInterface $denormalizer,
        Naming $naming,
        Registry $registry,
    ) {
        $this->chainValidator = $chainValidator;
        $this->denormalizer = $denormalizer;
        $this->naming = $naming;
        $this->registry = $registry;
    }

    public function supports($object): bool
    {
        return $this->checkObject($object) && (\is_array($object->type ?? null) ? \in_array('object', $object->type ?? null) : 'object' === ($object->type ?? null));
    }

    /**
     * @param ClassGuess|Property $guess
     */
    public function guess($object, string $name, $guess): void
    {
        if (!$guess instanceof ClassGuess) {
            return;
        }

        $patterns = [];
        if (property_exists($object, 'patternProperties') && is_iterable($object->patternProperties ?? null)) {
            foreach ($object->patternProperties ?? [] as $pattern => $patternSchema) {
                $patterns[PatternValidator::toRegex((string) $pattern)] = $this->guessNestedSchema($patternSchema, $object, $name);
            }
        }

        $additional = null;
        $additionalSchema = $object->additionalProperties ?? null;
        if (\is_object($additionalSchema)) {
            $additional = $this->guessNestedSchema($additionalSchema, $object, $name) ?: null;
        }

        if ([] === $patterns && null === $additional) {
            return;
        }

        $guess->addValidatorGuess(new RuntimeConstraintGuess(RuntimeConstraintGuess::PROPERTIES, [
            'patterns' => $patterns,
            'additional' => $additional,
        ]));
    }
}
