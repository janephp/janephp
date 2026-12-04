<?php

namespace Jane\Component\OpenApi31\Tests\Expected\NamingCollisions\Model;

use Jane\Component\OpenApi31\Tests\Expected\NamingCollisions\Runtime\AdditionalAndPatternProperties;
use Jane\Component\OpenApi31\Tests\Expected\NamingCollisions\Runtime\AdditionalPropertiesInterface;
class FooBar implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var string
     */
    public string $a;
    public function definedProperties(): array
    {
        return ['a' => 'a'];
    }
}