<?php

namespace Jane\Component\OpenApi3\Tests\Expected\OneOfExternalBranch\Model;

use Jane\Component\OpenApi3\Tests\Expected\OneOfExternalBranch\Runtime\AdditionalAndPatternProperties;
use Jane\Component\OpenApi3\Tests\Expected\OneOfExternalBranch\Runtime\AdditionalPropertiesInterface;
class PetAnimalOneOf1 implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var bool
     */
    public bool $barks;
    public function definedProperties(): array
    {
        return ['barks' => 'barks'];
    }
}