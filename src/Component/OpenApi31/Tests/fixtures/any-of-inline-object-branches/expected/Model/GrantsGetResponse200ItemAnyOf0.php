<?php

namespace Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Model;

use Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Runtime\AdditionalAndPatternProperties;
use Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Runtime\AdditionalPropertiesInterface;
class GrantsGetResponse200ItemAnyOf0 implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var GrantsGetResponse200ItemAnyOf0TokenType
     */
    public GrantsGetResponse200ItemAnyOf0TokenType $tokenType;
    /**
     * @var string
     */
    public string $accessToken;
    public function definedProperties(): array
    {
        return ['tokenType' => 'token_type', 'accessToken' => 'access_token'];
    }
}