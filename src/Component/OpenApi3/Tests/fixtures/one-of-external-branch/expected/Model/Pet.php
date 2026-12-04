<?php

namespace Jane\Component\OpenApi3\Tests\Expected\OneOfExternalBranch\Model;

use Jane\Component\OpenApi3\Tests\Expected\OneOfExternalBranch\Runtime\AdditionalAndPatternProperties;
use Jane\Component\OpenApi3\Tests\Expected\OneOfExternalBranch\Runtime\AdditionalPropertiesInterface;
class Pet implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var PetAnimalOneOf0|PetAnimalOneOf1
     */
    public $animal;
    public function definedProperties(): array
    {
        return ['animal' => 'animal'];
    }
}