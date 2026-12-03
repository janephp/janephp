<?php

namespace Jane\Component\OpenApi3\Tests\Expected\AnyOfMixedRequestBodyParameterType\Model;

use Jane\Component\OpenApi3\Tests\Expected\AnyOfMixedRequestBodyParameterType\Runtime\AdditionalAndPatternProperties;
use Jane\Component\OpenApi3\Tests\Expected\AnyOfMixedRequestBodyParameterType\Runtime\AdditionalPropertiesInterface;
class FooBarAnyOf0 implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var string
     */
    public string $title;
    public function definedProperties(): array
    {
        return ['title' => 'title'];
    }
}