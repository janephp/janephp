<?php

namespace Jane\Component\JsonSchema\Tests\Expected\RefAliasChain\Model;

class Test
{
    /**
     * @var Pet
     */
    public Pet $direct;
    /**
     * @var Pet
     */
    public Pet $alias;
    /**
     * @var Pet
     */
    public Pet $chain;
}