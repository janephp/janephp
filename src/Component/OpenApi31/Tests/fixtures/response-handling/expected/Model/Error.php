<?php

namespace Jane\Component\OpenApi31\Tests\Expected\ResponseHandling\Model;

use Jane\Component\OpenApi31\Tests\Expected\ResponseHandling\Runtime\AdditionalAndPatternProperties;
use Jane\Component\OpenApi31\Tests\Expected\ResponseHandling\Runtime\AdditionalPropertiesInterface;
class Error implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var string
     */
    public string $message;
    public function definedProperties(): array
    {
        return ['message' => 'message'];
    }
}