<?php

namespace Jane\Component\OpenApi31\Tests\Expected\ParameterDefaults\Model;

use Jane\Component\OpenApi31\Tests\Expected\ParameterDefaults\Runtime\AdditionalAndPatternProperties;
use Jane\Component\OpenApi31\Tests\Expected\ParameterDefaults\Runtime\AdditionalPropertiesInterface;
class Item implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var string
     */
    public string $name = 'unnamed';
    /**
     * @var int
     */
    public int $quantity = 1;
    /**
     * @var bool
     */
    public bool $enabled = true;
    /**
     * @var list<string>
     */
    public array $tags = array();
    /**
     * @var string
     */
    public string $label;
    public function definedProperties(): array
    {
        return ['name' => 'name', 'quantity' => 'quantity', 'enabled' => 'enabled', 'tags' => 'tags', 'label' => 'label'];
    }
}