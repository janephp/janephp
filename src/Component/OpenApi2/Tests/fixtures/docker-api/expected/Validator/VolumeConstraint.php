<?php

namespace Docker\Api\Validator;

class VolumeConstraint extends \Symfony\Component\Validator\Constraints\Compound
{
    protected function getConstraints($options): array
    {
        return [new \Symfony\Component\Validator\Constraints\Type(type: ['array', 'ArrayAccess'], message: 'This value should be of type object.'), new \Docker\Api\Runtime\Normalizer\OnlyForType(types: ['array', 'ArrayAccess'], constraints: [new \Symfony\Component\Validator\Constraints\Collection(fields: ['Name' => new \Symfony\Component\Validator\Constraints\Required([new \Symfony\Component\Validator\Constraints\Type(type: ['string'])]), 'Driver' => new \Symfony\Component\Validator\Constraints\Required([new \Symfony\Component\Validator\Constraints\Type(type: ['string'])]), 'Mountpoint' => new \Symfony\Component\Validator\Constraints\Required([new \Symfony\Component\Validator\Constraints\Type(type: ['string'])]), 'CreatedAt' => new \Symfony\Component\Validator\Constraints\Optional([new \Symfony\Component\Validator\Constraints\Type(type: ['string'])]), 'Status' => new \Symfony\Component\Validator\Constraints\Optional([]), 'Labels' => new \Symfony\Component\Validator\Constraints\Required([]), 'Scope' => new \Symfony\Component\Validator\Constraints\Required([new \Symfony\Component\Validator\Constraints\Type(type: ['string']), new \Symfony\Component\Validator\Constraints\Choice(choices: ['local', 'global'], message: '"{{ value }}" is not part of the set of possible choices for this field: "{{ choices }}".')]), 'Options' => new \Symfony\Component\Validator\Constraints\Required([]), 'UsageData' => new \Symfony\Component\Validator\Constraints\Optional([new \Docker\Api\Runtime\Normalizer\ReferenceConstraint(class: \Docker\Api\Validator\VolumeUsageDataConstraint::class)])], allowExtraFields: true)])];
    }
}