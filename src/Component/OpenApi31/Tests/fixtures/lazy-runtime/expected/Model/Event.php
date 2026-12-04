<?php

namespace Jane\Component\OpenApi31\Tests\Expected\LazyRuntime\Model;

use Jane\Component\OpenApi31\Tests\Expected\LazyRuntime\Runtime\AdditionalAndPatternProperties;
use Jane\Component\OpenApi31\Tests\Expected\LazyRuntime\Runtime\AdditionalPropertiesInterface;
class Event implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var string
     */
    public string $name;
    /**
     * @var \DateTime
     */
    public \DateTime $at;
    public function definedProperties(): array
    {
        return ['name' => 'name', 'at' => 'at'];
    }
}