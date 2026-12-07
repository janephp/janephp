<?php

use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;
use Symfony\Component\Validator\Constraints\Collection;
use Symfony\Component\Validator\Exception\UnexpectedTypeException;

class PropertiesConstraintValidator extends ConstraintValidator
{
    public function validate(mixed $value, Constraint $constraint): void
    {
        if (!$constraint instanceof PropertiesConstraint) {
            throw new UnexpectedTypeException($constraint, PropertiesConstraint::class);
        }

        // Anything but an object is reported by the type constraint of the model.
        if (!\is_iterable($value)) {
            return;
        }

        $declared = array_flip($constraint->declared);

        foreach ($value as $key => $item) {
            $key = (string) $key;
            $path = '[' . $key . ']';
            $matched = false;

            foreach ($constraint->patterns as $pattern => $constraints) {
                if (1 !== preg_match($pattern, $key)) {
                    continue;
                }

                $matched = true;

                if ([] !== $constraints) {
                    $this->context->getValidator()->inContext($this->context)->atPath($path)->validate($item, $constraints);
                }
            }

            if ($matched || isset($declared[$key]) || null === $constraint->additional) {
                continue;
            }

            if (false === $constraint->additional) {
                $this->context->buildViolation($constraint->message)
                    ->atPath($path)
                    ->setInvalidValue($item)
                    ->setCode(Collection::NO_SUCH_FIELD_ERROR)
                    ->addViolation();

                continue;
            }

            if ([] !== $constraint->additional) {
                $this->context->getValidator()->inContext($this->context)->atPath($path)->validate($item, $constraint->additional);
            }
        }
    }
}
