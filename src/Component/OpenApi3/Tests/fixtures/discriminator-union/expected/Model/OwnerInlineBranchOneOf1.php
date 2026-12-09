<?php

namespace Jane\Component\OpenApi3\Tests\Expected\DiscriminatorUnion\Model;

use Jane\Component\OpenApi3\Tests\Expected\DiscriminatorUnion\Runtime\AdditionalAndPatternProperties;
use Jane\Component\OpenApi3\Tests\Expected\DiscriminatorUnion\Runtime\AdditionalPropertiesInterface;
class OwnerInlineBranchOneOf1 implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var string
     */
    public string $petType;
    /**
     * @var int
     */
    public int $wings;
    public function definedProperties(): array
    {
        return ['petType' => 'petType', 'wings' => 'wings'];
    }
}