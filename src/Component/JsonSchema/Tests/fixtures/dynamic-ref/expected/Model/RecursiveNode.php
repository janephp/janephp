<?php

namespace Jane\Component\JsonSchema\Tests\Expected\DynamicRef\Model;

class RecursiveNode
{
    /**
     * @var string
     */
    public string $name;
    /**
     * @var list<RecursiveNode>
     */
    public array $children;
}