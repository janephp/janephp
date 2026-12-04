<?php

namespace Jane\Component\JsonSchema\Guesser\Validator\Format;

use Jane\Component\JsonSchema\Guesser\Guess\ClassGuess;
use Jane\Component\JsonSchema\Guesser\Guess\Property;
use Jane\Component\JsonSchema\Guesser\Validator\ObjectCheckTrait;
use Jane\Component\JsonSchema\Guesser\Validator\RuntimeConstraintGuess;
use Jane\Component\JsonSchema\Guesser\Validator\ValidatorGuess;
use Jane\Component\JsonSchema\Guesser\Validator\ValidatorInterface;
use Jane\Component\JsonSchema\JsonSchema\Model\JsonSchema;
use Symfony\Component\Validator\Constraints\Date;
use Symfony\Component\Validator\Constraints\DateTime;
use Symfony\Component\Validator\Constraints\NotBlank;

class DateValidator implements ValidatorInterface
{
    use ObjectCheckTrait;

    /**
     * @param string $dateFormat Format of the date to validate against
     */
    public function __construct(
        private readonly string $dateFormat = 'Y-m-d',
    ) {
    }

    public function supports($object): bool
    {
        return $this->checkObject($object) && ((\is_array($object->type ?? null) ? \in_array('string', $object->type ?? null) : 'string' === ($object->type ?? null)) || null === ($object->type ?? null)) && 'date' === ($object->format ?? null);
    }

    /**
     * @param JsonSchema          $object
     * @param ClassGuess|Property $guess
     */
    public function guess($object, string $name, $guess): void
    {
        if ('Y-m-d' === $this->dateFormat) {
            $guesses = [new ValidatorGuess(Date::class)];
        } else {
            // Symfony Date constraint only supports Y-m-d, use the DateTime
            // constraint for custom full-date formats
            $guesses = [new ValidatorGuess(DateTime::class, [
                'format' => $this->dateFormat,
            ])];
        }

        // Symfony date constraints consider empty strings valid, but JSON Schema requires
        // every string (including "") to match the format, so empty strings must be rejected.
        $guesses[] = new ValidatorGuess(NotBlank::class);

        foreach (RuntimeConstraintGuess::forStrings($object, $guesses, true) as $validatorGuess) {
            $guess->addValidatorGuess($validatorGuess);
        }
    }
}
