<?php

namespace Jane\Component\OpenApi2\Tests\Expected\ParameterDefaults\Model;

class Item
{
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
}