<?php

namespace Jane\Component\OpenApi31\Tests\Expected\Issue966\Validator;

class OrderConstraint extends \Symfony\Component\Validator\Constraints\Compound
{
    protected function getConstraints($options): array
    {
        return [new \Symfony\Component\Validator\Constraints\NotNull(message: 'This value should not be null.'), new \Symfony\Component\Validator\Constraints\Type(type: ['array', 'ArrayAccess'], message: 'This value should be of type object.'), new \Jane\Component\OpenApi31\Tests\Expected\Issue966\Runtime\Normalizer\OnlyForType(types: ['array', 'ArrayAccess'], constraints: [new \Symfony\Component\Validator\Constraints\Collection(fields: ['product_data' => new \Symfony\Component\Validator\Constraints\Optional([new \Jane\Component\OpenApi31\Tests\Expected\Issue966\Runtime\Normalizer\ReferenceConstraint(class: \Jane\Component\OpenApi31\Tests\Expected\Issue966\Validator\OrderProductDataConstraint::class)]), 'product' => new \Symfony\Component\Validator\Constraints\Optional([new \Jane\Component\OpenApi31\Tests\Expected\Issue966\Runtime\Normalizer\ReferenceConstraint(class: \Jane\Component\OpenApi31\Tests\Expected\Issue966\Validator\OrderProductConstraint::class)])], allowExtraFields: true)])];
    }
}