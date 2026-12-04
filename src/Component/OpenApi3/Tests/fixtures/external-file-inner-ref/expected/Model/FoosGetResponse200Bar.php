<?php

namespace Jane\Component\OpenApi3\Tests\Expected\ExternalFileInnerRef\Model;

use Jane\Component\OpenApi3\Tests\Expected\ExternalFileInnerRef\Runtime\AdditionalAndPatternProperties;
use Jane\Component\OpenApi3\Tests\Expected\ExternalFileInnerRef\Runtime\AdditionalPropertiesInterface;
class FoosGetResponse200Bar implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var string
     */
    public string $baz;
    public function definedProperties(): array
    {
        return ['baz' => 'baz'];
    }
}