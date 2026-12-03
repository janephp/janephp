<?php

namespace Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Model;

use Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Runtime\AdditionalAndPatternProperties;
use Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Runtime\AdditionalPropertiesInterface;
class SessionPostResponse400OneOf0 implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var SessionPostResponse400OneOf0Error
     */
    public SessionPostResponse400OneOf0Error $error;
    /**
     * @var string
     */
    public string $errorDescription;
    public function definedProperties(): array
    {
        return ['error' => 'error', 'errorDescription' => 'error_description'];
    }
}