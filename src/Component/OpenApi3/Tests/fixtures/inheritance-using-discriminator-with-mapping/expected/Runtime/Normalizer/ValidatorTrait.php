<?php

namespace Jane\Component\OpenApi3\Tests\Expected\InheritanceUsingDiscriminatorWithMapping\Runtime\Normalizer;

use Symfony\Component\Validator\Constraint;
trait ValidatorTrait
{
    /** @var array<class-string<Constraint>, Constraint> */
    private array $validationConstraints = [];
    /**
     * @param class-string<Constraint> $constraintClass
     * @param callable(): Constraint   $factory
     */
    protected function getValidationConstraint(string $constraintClass, callable $factory): Constraint
    {
        return $this->validationConstraints[$constraintClass] ??= $factory();
    }
    protected function validate(mixed $data, Constraint $constraint): void
    {
        $violations = ValidatorRegistry::get()->validate($data, $constraint);
        if ($violations->count() > 0) {
            throw new ValidationException($violations);
        }
    }
}