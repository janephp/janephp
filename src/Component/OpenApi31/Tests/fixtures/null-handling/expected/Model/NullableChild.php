<?php

namespace Jane\Component\OpenApi31\Tests\Expected\NullHandling\Model;

use Jane\Component\OpenApi31\Tests\Expected\NullHandling\Runtime\AdditionalAndPatternProperties;
use Jane\Component\OpenApi31\Tests\Expected\NullHandling\Runtime\AdditionalPropertiesInterface;
class NullableChild implements AdditionalPropertiesInterface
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