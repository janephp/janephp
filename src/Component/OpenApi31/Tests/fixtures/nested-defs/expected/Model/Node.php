<?php

namespace Jane\Component\OpenApi31\Tests\NestedDefsExpected\Model;

use Jane\Component\OpenApi31\Tests\NestedDefsExpected\Runtime\AdditionalAndPatternProperties;
use Jane\Component\OpenApi31\Tests\NestedDefsExpected\Runtime\AdditionalPropertiesInterface;
class Node implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var string
     */
    public string $name;
    /**
     * @var list<Node>
     */
    public array $children;
    public function definedProperties(): array
    {
        return ['name' => 'name', 'children' => 'children'];
    }
}