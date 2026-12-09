<?php

namespace Jane\Component\OpenApi3\Tests\Expected\DiscriminatorUnion\Model;

class Cat extends Pet
{
    /**
     * @var string
     */
    public string $meow;
    public function definedProperties(): array
    {
        return array_merge(parent::definedProperties(), ['meow' => 'meow']);
    }
}