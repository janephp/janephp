<?php

namespace Jane\Component\OpenApi3\Tests\Expected\DiscriminatorRequestBody\Model;

class Cat extends Pet
{
    /**
     * @var string
     */
    public string $huntingSkill;
    public function definedProperties(): array
    {
        return array_merge(parent::definedProperties(), ['huntingSkill' => 'huntingSkill']);
    }
}