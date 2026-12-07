<?php

namespace Docker\Api\Validator;

class SystemDfGetResponse200Constraint extends \Symfony\Component\Validator\Constraints\Compound
{
    protected function getConstraints($options): array
    {
        return [new \Symfony\Component\Validator\Constraints\Type(type: ['array', 'ArrayAccess'], message: 'This value should be of type object.'), new \Docker\Api\Runtime\Normalizer\OnlyForType(types: ['array', 'ArrayAccess'], constraints: [new \Symfony\Component\Validator\Constraints\Collection(fields: ['LayersSize' => new \Symfony\Component\Validator\Constraints\Optional([new \Symfony\Component\Validator\Constraints\Type(type: ['integer'])]), 'Images' => new \Symfony\Component\Validator\Constraints\Optional([new \Symfony\Component\Validator\Constraints\All(constraints: [new \Docker\Api\Runtime\Normalizer\ReferenceConstraint(class: \Docker\Api\Validator\ImageSummaryConstraint::class)]), new \Symfony\Component\Validator\Constraints\Type(type: ['array'])]), 'Containers' => new \Symfony\Component\Validator\Constraints\Optional([new \Symfony\Component\Validator\Constraints\All(constraints: [new \Docker\Api\Runtime\Normalizer\ReferenceConstraint(class: \Docker\Api\Validator\ContainerSummaryConstraint::class)]), new \Symfony\Component\Validator\Constraints\Type(type: ['array'])]), 'Volumes' => new \Symfony\Component\Validator\Constraints\Optional([new \Symfony\Component\Validator\Constraints\All(constraints: [new \Docker\Api\Runtime\Normalizer\ReferenceConstraint(class: \Docker\Api\Validator\VolumeConstraint::class)]), new \Symfony\Component\Validator\Constraints\Type(type: ['array'])]), 'BuildCache' => new \Symfony\Component\Validator\Constraints\Optional([new \Symfony\Component\Validator\Constraints\All(constraints: [new \Docker\Api\Runtime\Normalizer\ReferenceConstraint(class: \Docker\Api\Validator\BuildCacheConstraint::class)]), new \Symfony\Component\Validator\Constraints\Type(type: ['array'])])], allowExtraFields: true)])];
    }
}