<?php

namespace Jane\Component\OpenApi31\Tests\NestedDefsExpected\Model;

use Jane\Component\OpenApi31\Tests\NestedDefsExpected\Runtime\AdditionalAndPatternProperties;
use Jane\Component\OpenApi31\Tests\NestedDefsExpected\Runtime\AdditionalPropertiesInterface;
class Scoped implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var Baz
     */
    public Baz $baz;
    public function definedProperties(): array
    {
        return ['baz' => 'baz'];
    }
}