<?php

namespace Docker\Api\Validator;

class TaskSpecContainerSpecPrivilegesConstraint extends \Symfony\Component\Validator\Constraints\Compound
{
    protected function getConstraints($options): array
    {
        return [new \Symfony\Component\Validator\Constraints\Type(type: ['array', 'ArrayAccess'], message: 'This value should be of type object.'), new \Docker\Api\Runtime\Normalizer\OnlyForType(types: ['array', 'ArrayAccess'], constraints: [new \Symfony\Component\Validator\Constraints\Collection(fields: ['CredentialSpec' => new \Symfony\Component\Validator\Constraints\Optional([]), 'SELinuxContext' => new \Symfony\Component\Validator\Constraints\Optional([])], allowExtraFields: true)])];
    }
}