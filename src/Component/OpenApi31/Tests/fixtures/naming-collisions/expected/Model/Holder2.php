<?php

namespace Jane\Component\OpenApi31\Tests\Expected\NamingCollisions\Model;

use Jane\Component\OpenApi31\Tests\Expected\NamingCollisions\Runtime\AdditionalAndPatternProperties;
use Jane\Component\OpenApi31\Tests\Expected\NamingCollisions\Runtime\AdditionalPropertiesInterface;
class Holder2 implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var string
     */
    public string $property;
    /**
     * @var string
     */
    public string $property2;
    /**
     * @var string
     */
    public string $name;
    public function definedProperties(): array
    {
        return ['property' => 'όνομα', 'property2' => '名前', 'name' => 'name'];
    }
}