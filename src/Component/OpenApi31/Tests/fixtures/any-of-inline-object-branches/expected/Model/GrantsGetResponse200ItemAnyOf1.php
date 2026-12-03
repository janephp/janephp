<?php

namespace Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Model;

use Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Runtime\AdditionalAndPatternProperties;
use Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Runtime\AdditionalPropertiesInterface;
class GrantsGetResponse200ItemAnyOf1 implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var GrantsGetResponse200ItemAnyOf1TokenType
     */
    public GrantsGetResponse200ItemAnyOf1TokenType $tokenType;
    /**
     * @var string
     */
    public string $macKey;
    public function definedProperties(): array
    {
        return ['tokenType' => 'token_type', 'macKey' => 'mac_key'];
    }
}