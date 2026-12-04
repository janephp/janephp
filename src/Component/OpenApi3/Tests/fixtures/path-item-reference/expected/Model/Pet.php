<?php

namespace Jane\Component\OpenApi3\Tests\Expected\PathItemReference\Model;

use Jane\Component\OpenApi3\Tests\Expected\PathItemReference\Runtime\AdditionalAndPatternProperties;
use Jane\Component\OpenApi3\Tests\Expected\PathItemReference\Runtime\AdditionalPropertiesInterface;
class Pet implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var int
     */
    public int $id;
    /**
     * @var string
     */
    public string $name;
    public function definedProperties(): array
    {
        return ['id' => 'id', 'name' => 'name'];
    }
}