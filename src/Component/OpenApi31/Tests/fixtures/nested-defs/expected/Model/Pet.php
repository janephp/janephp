<?php

namespace Jane\Component\OpenApi31\Tests\NestedDefsExpected\Model;

use Jane\Component\OpenApi31\Tests\NestedDefsExpected\Runtime\AdditionalAndPatternProperties;
use Jane\Component\OpenApi31\Tests\NestedDefsExpected\Runtime\AdditionalPropertiesInterface;
class Pet implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var string
     */
    public string $name;
    public function definedProperties(): array
    {
        return ['name' => 'name'];
    }
}