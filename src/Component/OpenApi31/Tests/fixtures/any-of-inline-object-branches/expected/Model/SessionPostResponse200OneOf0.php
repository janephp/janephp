<?php

namespace Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Model;

use Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Runtime\AdditionalAndPatternProperties;
use Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Runtime\AdditionalPropertiesInterface;
class SessionPostResponse200OneOf0 implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var SessionPostResponse200OneOf0Status
     */
    public SessionPostResponse200OneOf0Status $status;
    /**
     * @var int
     */
    public int $expiresIn;
    public function definedProperties(): array
    {
        return ['status' => 'status', 'expiresIn' => 'expires_in'];
    }
}