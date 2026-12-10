<?php

namespace Jane\Component\OpenApi31\Tests\NestedDefsExpected\Model;

use Jane\Component\OpenApi31\Tests\NestedDefsExpected\Runtime\AdditionalAndPatternProperties;
use Jane\Component\OpenApi31\Tests\NestedDefsExpected\Runtime\AdditionalPropertiesInterface;
class Baz implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var int
     */
    public int $size;
    public function definedProperties(): array
    {
        return ['size' => 'size'];
    }
}