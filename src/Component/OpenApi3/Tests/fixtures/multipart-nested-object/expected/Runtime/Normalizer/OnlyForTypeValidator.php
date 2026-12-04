<?php

namespace Jane\Component\OpenApi3\Tests\Expected\MultipartNestedObject\Runtime\Normalizer;

use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;
use Symfony\Component\Validator\Exception\UnexpectedTypeException;
class OnlyForTypeValidator extends ConstraintValidator
{
    public function validate(mixed $value, Constraint $constraint): void
    {
        if (!$constraint instanceof OnlyForType) {
            throw new UnexpectedTypeException($constraint, OnlyForType::class);
        }
        if ([] === $constraint->constraints || !$this->hasType($value, $constraint->types)) {
            return;
        }
        $this->context->getValidator()->inContext($this->context)->validate($value, $constraint->constraints);
    }
    /**
     * @param list<string> $types
     */
    private function hasType(mixed $value, array $types): bool
    {
        $valueType = get_debug_type($value);
        foreach ($types as $type) {
            if ($type === $valueType || $value instanceof $type) {
                return true;
            }
        }
        return false;
    }
}