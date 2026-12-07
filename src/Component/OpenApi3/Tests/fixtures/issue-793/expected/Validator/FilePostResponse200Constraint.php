<?php

namespace Jane\Component\OpenApi3\Tests\ExpectedIssue793\Validator;

class FilePostResponse200Constraint extends \Symfony\Component\Validator\Constraints\Compound
{
    protected function getConstraints($options): array
    {
        return [new \Symfony\Component\Validator\Constraints\NotNull(message: 'This value should not be null.'), new \Symfony\Component\Validator\Constraints\Type(type: ['array', 'ArrayAccess'], message: 'This value should be of type object.'), new \Jane\Component\OpenApi3\Tests\ExpectedIssue793\Runtime\Normalizer\OnlyForType(types: ['array', 'ArrayAccess'], constraints: [new \Symfony\Component\Validator\Constraints\Collection(fields: ['status_code' => new \Symfony\Component\Validator\Constraints\Optional([new \Symfony\Component\Validator\Constraints\Type(type: ['integer']), new \Symfony\Component\Validator\Constraints\NotNull(message: 'This value should not be null.')])], allowExtraFields: true)])];
    }
}