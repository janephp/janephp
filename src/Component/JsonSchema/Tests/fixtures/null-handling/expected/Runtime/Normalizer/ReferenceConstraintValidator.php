<?php

namespace Jane\Component\JsonSchema\Tests\Expected\NullHandling\Runtime\Normalizer;

use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;
use Symfony\Component\Validator\Exception\UnexpectedTypeException;
class ReferenceConstraintValidator extends ConstraintValidator
{
    /** @var array<class-string<Constraint>, Constraint> */
    private static array $constraints = [];
    public function validate(mixed $value, Constraint $constraint): void
    {
        if (!$constraint instanceof ReferenceConstraint) {
            throw new UnexpectedTypeException($constraint, ReferenceConstraint::class);
        }
        $class = $constraint->class;
        // A generated constraint is a Compound built without arguments.
        /** @mago-expect analysis:unsafe-instantiation */
        $referenced = self::$constraints[$class] ??= new $class();
        // Validated in the current context, so the violations keep the path of the parent.
        $this->context->getValidator()->inContext($this->context)->validate($value, $referenced);
    }
}