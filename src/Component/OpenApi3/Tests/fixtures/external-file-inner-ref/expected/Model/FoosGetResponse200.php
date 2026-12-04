<?php

namespace Jane\Component\OpenApi3\Tests\Expected\ExternalFileInnerRef\Model;

use Jane\Component\OpenApi3\Tests\Expected\ExternalFileInnerRef\Runtime\AdditionalAndPatternProperties;
use Jane\Component\OpenApi3\Tests\Expected\ExternalFileInnerRef\Runtime\AdditionalPropertiesInterface;
class FoosGetResponse200 implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var FoosGetResponse200Bar
     */
    public FoosGetResponse200Bar $bar;
    public function definedProperties(): array
    {
        return ['bar' => 'bar'];
    }
}