<?php

namespace Jane\Component\OpenApi31\Tests\Expected\NamingCollisions\Model;

use Jane\Component\OpenApi31\Tests\Expected\NamingCollisions\Runtime\AdditionalAndPatternProperties;
use Jane\Component\OpenApi31\Tests\Expected\NamingCollisions\Runtime\AdditionalPropertiesInterface;
class FooBar3 implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var bool
     */
    public bool $c;
    public function definedProperties(): array
    {
        return ['c' => 'c'];
    }
}