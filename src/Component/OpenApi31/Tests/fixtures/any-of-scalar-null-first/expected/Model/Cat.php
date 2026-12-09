<?php

namespace Jane\Component\OpenApi31\Tests\Expected\AnyOfScalarNullFirst\Model;

use Jane\Component\OpenApi31\Tests\Expected\AnyOfScalarNullFirst\Runtime\AdditionalAndPatternProperties;
use Jane\Component\OpenApi31\Tests\Expected\AnyOfScalarNullFirst\Runtime\AdditionalPropertiesInterface;
class Cat implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var string
     */
    public string $petType;
    /**
     * @var string
     */
    public string $meow;
    public function definedProperties(): array
    {
        return ['petType' => 'petType', 'meow' => 'meow'];
    }
}