<?php

namespace Jane\Component\OpenApi31\Tests\Expected\ParameterSerialization\Model;

use Jane\Component\OpenApi31\Tests\Expected\ParameterSerialization\Runtime\AdditionalAndPatternProperties;
use Jane\Component\OpenApi31\Tests\Expected\ParameterSerialization\Runtime\AdditionalPropertiesInterface;
class Filter implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var int
     */
    public int $a;
    /**
     * @var list<string>
     */
    public array $tags;
    public function definedProperties(): array
    {
        return ['a' => 'a', 'tags' => 'tags'];
    }
}