<?php

namespace Jane\Component\JsonSchema\Tests\Expected\RootRefWithDefs\Model;

class Pet
{
    /**
     * @var string
     */
    public string $name;
    /**
     * @var Owner
     */
    public Owner $owner;
}