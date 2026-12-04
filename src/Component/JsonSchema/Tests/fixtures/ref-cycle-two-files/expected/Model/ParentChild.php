<?php

namespace Jane\Component\JsonSchema\Tests\Expected\RefCycleTwoFiles\Model;

class ParentChild
{
    /**
     * @var string
     */
    public string $name;
    /**
     * @var _Parent
     */
    public _Parent $parent;
}