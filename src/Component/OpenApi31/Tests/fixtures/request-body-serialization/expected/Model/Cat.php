<?php

namespace Jane\Component\OpenApi31\Tests\Expected\RequestBodySerialization\Model;

use Jane\Component\OpenApi31\Tests\Expected\RequestBodySerialization\Runtime\AdditionalAndPatternProperties;
use Jane\Component\OpenApi31\Tests\Expected\RequestBodySerialization\Runtime\AdditionalPropertiesInterface;
class Cat implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var string
     */
    public string $meow;
    public function definedProperties(): array
    {
        return ['meow' => 'meow'];
    }
}