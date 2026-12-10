<?php

namespace Jane\Component\JsonSchema\Tests\Expected\DynamicRef\Model;

class Node
{
    /**
     * @var string
     */
    public string $name;
    /**
     * @var list<Node>
     */
    public array $children;
}