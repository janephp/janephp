<?php

namespace Jane\Component\OpenApi31\Tests\Expected\RequestBodySerialization\Model;

use Jane\Component\OpenApi31\Tests\Expected\RequestBodySerialization\Runtime\AdditionalAndPatternProperties;
use Jane\Component\OpenApi31\Tests\Expected\RequestBodySerialization\Runtime\AdditionalPropertiesInterface;
class FormPostBodyFilter implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var string
     */
    public string $color;
    public function definedProperties(): array
    {
        return ['color' => 'color'];
    }
}