<?php

namespace Jane\Component\OpenApi3\Tests\Expected\NamingCollisions\Model;

use Jane\Component\OpenApi3\Tests\Expected\NamingCollisions\Runtime\AdditionalAndPatternProperties;
use Jane\Component\OpenApi3\Tests\Expected\NamingCollisions\Runtime\AdditionalPropertiesInterface;
class HolderNestInner implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var string
     */
    public string $x;
    public function definedProperties(): array
    {
        return ['x' => 'x'];
    }
}