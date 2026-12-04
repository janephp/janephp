<?php

namespace Jane\Component\OpenApi31\Tests\Expected\LazyRuntime\Model;

use Jane\Component\OpenApi31\Tests\Expected\LazyRuntime\Runtime\AdditionalAndPatternProperties;
use Jane\Component\OpenApi31\Tests\Expected\LazyRuntime\Runtime\AdditionalPropertiesInterface;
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