<?php

namespace Jane\Component\OpenApi3\Tests\Expected\OneOfExternalBranch\Model;

use Jane\Component\OpenApi3\Tests\Expected\OneOfExternalBranch\Runtime\AdditionalAndPatternProperties;
use Jane\Component\OpenApi3\Tests\Expected\OneOfExternalBranch\Runtime\AdditionalPropertiesInterface;
class PetAnimalOneOf0 implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var bool
     */
    public bool $meows;
    public function definedProperties(): array
    {
        return ['meows' => 'meows'];
    }
}