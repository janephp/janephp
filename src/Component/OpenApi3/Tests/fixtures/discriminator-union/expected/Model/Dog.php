<?php

namespace Jane\Component\OpenApi3\Tests\Expected\DiscriminatorUnion\Model;

class Dog extends Pet
{
    /**
     * @var string
     */
    public string $bark;
    public function definedProperties(): array
    {
        return array_merge(parent::definedProperties(), ['bark' => 'bark']);
    }
}