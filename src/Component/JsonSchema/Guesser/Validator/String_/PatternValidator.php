<?php

namespace Jane\Component\JsonSchema\Guesser\Validator\String_;

use Jane\Component\JsonSchema\Guesser\Guess\ClassGuess;
use Jane\Component\JsonSchema\Guesser\Guess\Property;
use Jane\Component\JsonSchema\Guesser\Validator\ObjectCheckTrait;
use Jane\Component\JsonSchema\Guesser\Validator\RuntimeConstraintGuess;
use Jane\Component\JsonSchema\Guesser\Validator\ValidatorGuess;
use Jane\Component\JsonSchema\Guesser\Validator\ValidatorInterface;
use Jane\Component\JsonSchema\JsonSchema\Model\JsonSchema;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Constraints\Regex;

class PatternValidator implements ValidatorInterface
{
    use ObjectCheckTrait;

    public function supports($object): bool
    {
        return $this->checkObject($object) && ((\is_array($object->type ?? null) ? \in_array('string', $object->type ?? null) : 'string' === ($object->type ?? null)) || null === ($object->type ?? null)) && null !== ($object->pattern ?? null);
    }

    /**
     * The PHP regex of a JSON Schema pattern: "#" is the delimiter, so an
     * unescaped "#" in the pattern is escaped, and the "u" modifier matches
     * characters instead of bytes, as ECMA-262 does.
     */
    public static function toRegex(string $pattern): string
    {
        return '#' . preg_replace('/(?<!\\\\)((?:\\\\\\\\)*)#/', '$1\\#', $pattern) . '#u';
    }

    /**
     * @param JsonSchema          $object
     * @param ClassGuess|Property $guess
     */
    public function guess($object, string $name, $guess): void
    {
        $regex = self::toRegex((string) ($object->pattern ?? null));
        $guesses = [new ValidatorGuess(Regex::class, [
            'pattern' => $regex,
            'message' => 'This value is not valid.',
        ])];

        // The Symfony Regex constraint considers empty strings valid, but JSON Schema requires
        // every string (including "") to match the pattern: refuse them unless the pattern accepts "".
        if (1 !== @preg_match($regex, '')) {
            $options = [];
            if ($this->isNullable($object)) {
                // Mago invalid-argument: NotBlank::$allowNull expects bool|null, emit
                // a real boolean. generateConstraintArgument() supports it.
                $options = ['allowNull' => true];
            }
            $guesses[] = new ValidatorGuess(NotBlank::class, $options);
        }

        foreach (RuntimeConstraintGuess::forStrings($object, $guesses) as $validatorGuess) {
            $guess->addValidatorGuess($validatorGuess);
        }
    }
}
