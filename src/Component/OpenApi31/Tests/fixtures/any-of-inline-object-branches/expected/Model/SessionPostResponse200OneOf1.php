<?php

namespace Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Model;

use Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Runtime\AdditionalAndPatternProperties;
use Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Runtime\AdditionalPropertiesInterface;
class SessionPostResponse200OneOf1 implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var SessionPostResponse200OneOf1Status
     */
    public SessionPostResponse200OneOf1Status $status;
    /**
     * @var int
     */
    public int $retryAfter;
    public function definedProperties(): array
    {
        return ['status' => 'status', 'retryAfter' => 'retry_after'];
    }
}