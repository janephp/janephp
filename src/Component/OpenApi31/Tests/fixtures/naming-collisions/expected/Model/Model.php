<?php

namespace Jane\Component\OpenApi31\Tests\Expected\NamingCollisions\Model;

use Jane\Component\OpenApi31\Tests\Expected\NamingCollisions\Runtime\AdditionalAndPatternProperties;
use Jane\Component\OpenApi31\Tests\Expected\NamingCollisions\Runtime\AdditionalPropertiesInterface;
class Model implements AdditionalPropertiesInterface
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