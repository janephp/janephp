<?php

namespace Jane\Component\OpenApi31\Tests\Expected\LazyRuntimeLenient\Model;

use Jane\Component\OpenApi31\Tests\Expected\LazyRuntimeLenient\Runtime\AdditionalAndPatternProperties;
use Jane\Component\OpenApi31\Tests\Expected\LazyRuntimeLenient\Runtime\AdditionalPropertiesInterface;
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