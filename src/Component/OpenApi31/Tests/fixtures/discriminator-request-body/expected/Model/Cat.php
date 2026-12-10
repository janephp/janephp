<?php

namespace Jane\Component\OpenApi31\Tests\DiscriminatorRequestBodyExpected\Model;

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