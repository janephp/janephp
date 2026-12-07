<?php

namespace Docker\Api\Validator;

class PluginSettingsConstraint extends \Symfony\Component\Validator\Constraints\Compound
{
    protected function getConstraints($options): array
    {
        return [new \Symfony\Component\Validator\Constraints\Type(type: ['array', 'ArrayAccess'], message: 'This value should be of type object.'), new \Docker\Api\Runtime\Normalizer\OnlyForType(types: ['array', 'ArrayAccess'], constraints: [new \Symfony\Component\Validator\Constraints\Collection(fields: ['Mounts' => new \Symfony\Component\Validator\Constraints\Required([new \Symfony\Component\Validator\Constraints\All(constraints: [new \Docker\Api\Runtime\Normalizer\ReferenceConstraint(class: \Docker\Api\Validator\PluginMountConstraint::class)]), new \Symfony\Component\Validator\Constraints\Type(type: ['array'])]), 'Env' => new \Symfony\Component\Validator\Constraints\Required([new \Symfony\Component\Validator\Constraints\All(constraints: [new \Symfony\Component\Validator\Constraints\Type(type: ['string'])]), new \Symfony\Component\Validator\Constraints\Type(type: ['array'])]), 'Args' => new \Symfony\Component\Validator\Constraints\Required([new \Symfony\Component\Validator\Constraints\All(constraints: [new \Symfony\Component\Validator\Constraints\Type(type: ['string'])]), new \Symfony\Component\Validator\Constraints\Type(type: ['array'])]), 'Devices' => new \Symfony\Component\Validator\Constraints\Required([new \Symfony\Component\Validator\Constraints\All(constraints: [new \Docker\Api\Runtime\Normalizer\ReferenceConstraint(class: \Docker\Api\Validator\PluginDeviceConstraint::class)]), new \Symfony\Component\Validator\Constraints\Type(type: ['array'])])], allowExtraFields: true)])];
    }
}