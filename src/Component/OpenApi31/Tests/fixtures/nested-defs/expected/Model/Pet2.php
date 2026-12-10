<?php

namespace Jane\Component\OpenApi31\Tests\NestedDefsExpected\Model;

use Jane\Component\OpenApi31\Tests\NestedDefsExpected\Runtime\AdditionalAndPatternProperties;
use Jane\Component\OpenApi31\Tests\NestedDefsExpected\Runtime\AdditionalPropertiesInterface;
class Pet2 implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var string
     */
    public string $nickname;
    public function definedProperties(): array
    {
        return ['nickname' => 'nickname'];
    }
}