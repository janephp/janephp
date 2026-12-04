<?php

namespace Jane\Component\OpenApi31\Tests\Expected\ComponentsPathItems\Model;

use Jane\Component\OpenApi31\Tests\Expected\ComponentsPathItems\Runtime\AdditionalAndPatternProperties;
use Jane\Component\OpenApi31\Tests\Expected\ComponentsPathItems\Runtime\AdditionalPropertiesInterface;
class Owner implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var string
     */
    public string $email;
    public function definedProperties(): array
    {
        return ['email' => 'email'];
    }
}