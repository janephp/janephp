<?php

namespace Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Model;

use Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Runtime\AdditionalAndPatternProperties;
use Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Runtime\AdditionalPropertiesInterface;
class TokenPostResponse400AnyOf1 implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var TokenPostResponse400AnyOf1Error
     */
    public TokenPostResponse400AnyOf1Error $error;
    /**
     * @var string
     */
    public string $errorDescription;
    public function definedProperties(): array
    {
        return ['error' => 'error', 'errorDescription' => 'error_description'];
    }
}