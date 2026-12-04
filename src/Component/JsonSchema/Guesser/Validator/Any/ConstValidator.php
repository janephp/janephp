<?php

namespace Jane\Component\JsonSchema\Guesser\Validator\Any;

use Jane\Component\JsonSchema\Guesser\Guess\ClassGuess;
use Jane\Component\JsonSchema\Guesser\Guess\Property;
use Jane\Component\JsonSchema\Guesser\Validator\ObjectCheckTrait;
use Jane\Component\JsonSchema\Guesser\Validator\RuntimeConstraintGuess;
use Jane\Component\JsonSchema\Guesser\Validator\ValidatorGuess;
use Jane\Component\JsonSchema\Guesser\Validator\ValidatorInterface;
use Jane\Component\JsonSchema\JsonSchema\Model\JsonSchema;
use Symfony\Component\Validator\Constraints\Choice;
use Symfony\Component\Validator\Constraints\IdenticalTo;

class ConstValidator implements ValidatorInterface
{
    use ObjectCheckTrait;

    public function supports($object): bool
    {
        // Whatever the type. A "const: null" cannot be told from a missing const: the model reads both as null.
        return $this->checkObject($object) && property_exists($object, 'const') && null !== ($object->const ?? null);
    }

    /**
     * @param JsonSchema          $object
     * @param ClassGuess|Property $guess
     */
    public function guess($object, string $name, $guess): void
    {
        $const = $object->const ?? null;

        // A JSON number equals the same number written as an integer or a float ("1" and "1.0"), never a string.
        $number = \is_int($const) || \is_float($const) ? (float) $const : null;
        if (null !== $number && is_finite($number) && floor($number) === $number && abs($number) < \PHP_INT_MAX) {
            $guess->addValidatorGuess(new ValidatorGuess(Choice::class, [
                'choices' => [(int) $const, (float) $const],
                'message' => \sprintf('This value should be equal to "%s".', (string) (int) $const),
            ]));

            return;
        }

        $arguments = [
            'value' => $const,
            'message' => 'This value should be equal to "{{ compared_value }}".',
        ];

        // Objects and arrays compare their members loosely, regardless of the order of the object keys.
        $guess->addValidatorGuess(\is_array($const) || \is_object($const)
            ? new RuntimeConstraintGuess(RuntimeConstraintGuess::JSON_EQUAL_TO, $arguments)
            : new ValidatorGuess(IdenticalTo::class, $arguments));
    }
}
