<?php

namespace Jane\Component\OpenApi3\Tests\Expected\DiscriminatorRequestBody\Model;

class Dog extends Pet
{
    /**
     * @var int
     */
    public int $packSize;
    public function definedProperties(): array
    {
        return array_merge(parent::definedProperties(), ['packSize' => 'packSize']);
    }
}