<?php

namespace Docker\Api\Validator;

class PluginConstraint extends \Symfony\Component\Validator\Constraints\Compound
{
    protected function getConstraints($options): array
    {
        return [new \Symfony\Component\Validator\Constraints\Type(type: ['array', 'ArrayAccess'], message: 'This value should be of type object.'), new \Docker\Api\Runtime\Normalizer\OnlyForType(types: ['array', 'ArrayAccess'], constraints: [new \Symfony\Component\Validator\Constraints\Collection(fields: ['Id' => new \Symfony\Component\Validator\Constraints\Optional([new \Symfony\Component\Validator\Constraints\Type(type: ['string'])]), 'Name' => new \Symfony\Component\Validator\Constraints\Required([new \Symfony\Component\Validator\Constraints\Type(type: ['string'])]), 'Enabled' => new \Symfony\Component\Validator\Constraints\Required([new \Symfony\Component\Validator\Constraints\Type(type: ['bool'])]), 'Settings' => new \Symfony\Component\Validator\Constraints\Required([new \Docker\Api\Runtime\Normalizer\ReferenceConstraint(class: \Docker\Api\Validator\PluginSettingsConstraint::class)]), 'PluginReference' => new \Symfony\Component\Validator\Constraints\Optional([new \Symfony\Component\Validator\Constraints\Type(type: ['string'])]), 'Config' => new \Symfony\Component\Validator\Constraints\Required([new \Docker\Api\Runtime\Normalizer\ReferenceConstraint(class: \Docker\Api\Validator\PluginConfigConstraint::class)])], allowExtraFields: true)])];
    }
}