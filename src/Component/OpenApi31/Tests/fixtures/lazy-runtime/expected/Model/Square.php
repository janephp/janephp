<?php

namespace Jane\Component\OpenApi31\Tests\Expected\LazyRuntime\Model;

use Jane\Component\OpenApi31\Tests\Expected\LazyRuntime\Runtime\AdditionalAndPatternProperties;
use Jane\Component\OpenApi31\Tests\Expected\LazyRuntime\Runtime\AdditionalPropertiesInterface;
class Square implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var string
     */
    public string $kind;
    /**
     * @var float
     */
    public float $side;
    public function definedProperties(): array
    {
        return ['kind' => 'kind', 'side' => 'side'];
    }
}