<?php

namespace Jane\Component\OpenApi31\Tests\Expected\LazyRuntime\Model;

use Jane\Component\OpenApi31\Tests\Expected\LazyRuntime\Runtime\AdditionalAndPatternProperties;
use Jane\Component\OpenApi31\Tests\Expected\LazyRuntime\Runtime\AdditionalPropertiesInterface;
class Extras implements AdditionalPropertiesInterface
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