<?php

namespace Jane\Component\JsonSchema\Tests\Expected\RefCycleTwoFiles\Model;

class _Parent
{
    /**
     * @var string
     */
    public string $name;
    /**
     * @var ParentChild
     */
    public ParentChild $child;
}