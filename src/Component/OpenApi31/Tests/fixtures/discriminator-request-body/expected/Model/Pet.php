<?php

namespace Jane\Component\OpenApi31\Tests\DiscriminatorRequestBodyExpected\Model;

use Jane\Component\OpenApi31\Tests\DiscriminatorRequestBodyExpected\Runtime\AdditionalAndPatternProperties;
use Jane\Component\OpenApi31\Tests\DiscriminatorRequestBodyExpected\Runtime\AdditionalPropertiesInterface;
class Pet implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var string
     */
    public string $name;
    /**
     * @var string
     */
    public string $petType;
    public function definedProperties(): array
    {
        return ['name' => 'name', 'petType' => 'petType'];
    }
}