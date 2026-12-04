<?php

namespace Jane\Component\OpenApi3\Tests\Expected\MultipartNestedObject\Runtime\Normalizer;

use Symfony\Component\Validator\Constraint;
/**
 * Applies its constraints only to the values of the given types (as returned by
 * get_debug_type(), or a class or interface the value is an instance of): a
 * string format or pattern says nothing about a number.
 */
class OnlyForType extends Constraint
{
    /**
     * @param list<string>     $types
     * @param list<Constraint> $constraints
     * @param string[]|null    $groups
     */
    public function __construct(public array $types = [], public array $constraints = [], ?array $groups = null, mixed $payload = null)
    {
        parent::__construct(null, $groups, $payload);
    }
}