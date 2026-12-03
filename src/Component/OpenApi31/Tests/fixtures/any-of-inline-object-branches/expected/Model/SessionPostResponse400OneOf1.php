<?php

namespace Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Model;

use Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Runtime\AdditionalAndPatternProperties;
use Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Runtime\AdditionalPropertiesInterface;
class SessionPostResponse400OneOf1 implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var SessionPostResponse400OneOf1Error
     */
    public SessionPostResponse400OneOf1Error $error;
    /**
     * @var int
     */
    public int $interval;
    public function definedProperties(): array
    {
        return ['error' => 'error', 'interval' => 'interval'];
    }
}