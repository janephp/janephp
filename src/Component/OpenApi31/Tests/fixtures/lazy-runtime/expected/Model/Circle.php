<?php

namespace Jane\Component\OpenApi31\Tests\Expected\LazyRuntime\Model;

use Jane\Component\OpenApi31\Tests\Expected\LazyRuntime\Runtime\AdditionalAndPatternProperties;
use Jane\Component\OpenApi31\Tests\Expected\LazyRuntime\Runtime\AdditionalPropertiesInterface;
class Circle implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var string
     */
    public string $kind;
    /**
     * @var float
     */
    public float $radius;
    public function definedProperties(): array
    {
        return ['kind' => 'kind', 'radius' => 'radius'];
    }
}