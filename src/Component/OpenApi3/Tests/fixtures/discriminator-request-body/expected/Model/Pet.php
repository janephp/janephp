<?php

namespace Jane\Component\OpenApi3\Tests\Expected\DiscriminatorRequestBody\Model;

use Jane\Component\OpenApi3\Tests\Expected\DiscriminatorRequestBody\Runtime\AdditionalAndPatternProperties;
use Jane\Component\OpenApi3\Tests\Expected\DiscriminatorRequestBody\Runtime\AdditionalPropertiesInterface;
class Pet implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var string
     */
    public string $name;
    /**
     * @var string
     */
    public string $petType;
    public function definedProperties(): array
    {
        return ['name' => 'name', 'petType' => 'petType'];
    }
}