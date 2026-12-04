<?php

namespace Jane\Component\JsonSchema\Tests\Expected\RefWithSiblings\Model;

class Test
{
    /**
     * @var Pet
     */
    public Pet $pet;
    /**
     * @var Pet|null
     */
    public ?Pet $nullablePet;
}