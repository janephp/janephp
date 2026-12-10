<?php

namespace Jane\Component\OpenApi31\Tests\NestedDefsExpected\Model;

use Jane\Component\OpenApi31\Tests\NestedDefsExpected\Runtime\AdditionalAndPatternProperties;
use Jane\Component\OpenApi31\Tests\NestedDefsExpected\Runtime\AdditionalPropertiesInterface;
class Owner implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var Pet
     */
    public Pet $pet;
    public function definedProperties(): array
    {
        return ['pet' => 'pet'];
    }
}