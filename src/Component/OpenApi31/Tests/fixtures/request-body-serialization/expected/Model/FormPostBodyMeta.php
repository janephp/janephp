<?php

namespace Jane\Component\OpenApi31\Tests\Expected\RequestBodySerialization\Model;

use Jane\Component\OpenApi31\Tests\Expected\RequestBodySerialization\Runtime\AdditionalAndPatternProperties;
use Jane\Component\OpenApi31\Tests\Expected\RequestBodySerialization\Runtime\AdditionalPropertiesInterface;
class FormPostBodyMeta implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var int
     */
    public int $a;
    public function definedProperties(): array
    {
        return ['a' => 'a'];
    }
}