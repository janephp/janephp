<?php

namespace Jane\Component\OpenApi31\Tests\NestedDefsExpected\Model;

use Jane\Component\OpenApi31\Tests\NestedDefsExpected\Runtime\AdditionalAndPatternProperties;
use Jane\Component\OpenApi31\Tests\NestedDefsExpected\Runtime\AdditionalPropertiesInterface;
class Foo implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var Bar
     */
    public Bar $bar;
    /**
     * @var list<Bar>
     */
    public array $bars;
    /**
     * @var Pet2
     */
    public Pet2 $localPet;
    public function definedProperties(): array
    {
        return ['bar' => 'bar', 'bars' => 'bars', 'localPet' => 'localPet'];
    }
}