<?php

namespace Jane\Component\OpenApi31\Tests\Expected\RequestBodySerialization\Model;

use Jane\Component\OpenApi31\Tests\Expected\RequestBodySerialization\Runtime\AdditionalAndPatternProperties;
use Jane\Component\OpenApi31\Tests\Expected\RequestBodySerialization\Runtime\AdditionalPropertiesInterface;
class Pet implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var string
     */
    public string $name;
    /**
     * @var list<string>
     */
    public array $tags;
    public function definedProperties(): array
    {
        return ['name' => 'name', 'tags' => 'tags'];
    }
}