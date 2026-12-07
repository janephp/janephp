<?php

namespace Docker\Api\Validator;

class NodeDescriptionConstraint extends \Symfony\Component\Validator\Constraints\Compound
{
    protected function getConstraints($options): array
    {
        return [new \Symfony\Component\Validator\Constraints\NotNull(message: 'This value should not be null.'), new \Symfony\Component\Validator\Constraints\Type(type: ['array', 'ArrayAccess'], message: 'This value should be of type object.'), new \Docker\Api\Runtime\Normalizer\OnlyForType(types: ['array', 'ArrayAccess'], constraints: [new \Symfony\Component\Validator\Constraints\Collection(fields: ['Hostname' => new \Symfony\Component\Validator\Constraints\Optional([new \Symfony\Component\Validator\Constraints\Type(type: ['string']), new \Symfony\Component\Validator\Constraints\NotNull(message: 'This value should not be null.')]), 'Platform' => new \Symfony\Component\Validator\Constraints\Optional([new \Docker\Api\Runtime\Normalizer\ReferenceConstraint(class: \Docker\Api\Validator\PlatformConstraint::class)]), 'Resources' => new \Symfony\Component\Validator\Constraints\Optional([new \Docker\Api\Runtime\Normalizer\ReferenceConstraint(class: \Docker\Api\Validator\ResourceObjectConstraint::class)]), 'Engine' => new \Symfony\Component\Validator\Constraints\Optional([new \Docker\Api\Runtime\Normalizer\ReferenceConstraint(class: \Docker\Api\Validator\EngineDescriptionConstraint::class)]), 'TLSInfo' => new \Symfony\Component\Validator\Constraints\Optional([new \Docker\Api\Runtime\Normalizer\ReferenceConstraint(class: \Docker\Api\Validator\TLSInfoConstraint::class)])], allowExtraFields: true)])];
    }
}