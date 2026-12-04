<?php

namespace Jane\Component\OpenApi3\Tests\Expected\ParameterReferenceChain\Model;

use Jane\Component\OpenApi3\Tests\Expected\ParameterReferenceChain\Runtime\AdditionalAndPatternProperties;
use Jane\Component\OpenApi3\Tests\Expected\ParameterReferenceChain\Runtime\AdditionalPropertiesInterface;
class Pet implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var string
     */
    public string $name;
    /**
     * @var Pet
     */
    public Pet $friend;
    public function definedProperties(): array
    {
        return ['name' => 'name', 'friend' => 'friend'];
    }
}