<?php

namespace Jane\Component\OpenApi31\Tests\Expected\ScalarGalaxy\Validator;

class PaginatedResourceConstraint extends \Symfony\Component\Validator\Constraints\Compound
{
    protected function getConstraints($options): array
    {
        return [new \Symfony\Component\Validator\Constraints\NotNull(message: 'This value should not be null.'), new \Symfony\Component\Validator\Constraints\Type(type: ['array', 'ArrayAccess'], message: 'This value should be of type object.'), new \Jane\Component\OpenApi31\Tests\Expected\ScalarGalaxy\Runtime\Normalizer\OnlyForType(types: ['array', 'ArrayAccess'], constraints: [new \Symfony\Component\Validator\Constraints\Collection(fields: ['meta' => new \Symfony\Component\Validator\Constraints\Optional([new \Jane\Component\OpenApi31\Tests\Expected\ScalarGalaxy\Runtime\Normalizer\ReferenceConstraint(class: \Jane\Component\OpenApi31\Tests\Expected\ScalarGalaxy\Validator\PaginatedResourceMetaConstraint::class)])], allowExtraFields: true)])];
    }
}