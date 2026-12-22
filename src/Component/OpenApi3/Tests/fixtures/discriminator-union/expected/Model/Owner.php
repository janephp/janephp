<?php

namespace Jane\Component\OpenApi3\Tests\Expected\DiscriminatorUnion\Model;

use Jane\Component\OpenApi3\Tests\Expected\DiscriminatorUnion\Runtime\AdditionalAndPatternProperties;
use Jane\Component\OpenApi3\Tests\Expected\DiscriminatorUnion\Runtime\AdditionalPropertiesInterface;
class Owner implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var Cat|Dog
     */
    public $bareNameMapping;
    /**
     * @var Cat|Dog
     */
    public $severalValuesMapping;
    /**
     * @var Cat|Dog
     */
    public $integerValuesMapping;
    /**
     * @var Cat|Dog
     */
    public $noMapping;
    /**
     * @var Cat|OwnerInlineBranchOneOf1
     */
    public $inlineBranch;
    /**
     * @var Cat|null
     */
    public ?Cat $nullablePet;
    /**
     * A single reference wrapped in allOf
     *
     * @var Dog
     */
    public Dog $singleReference;
    /**
     * @var Pet
     */
    public Pet $pet;
    public function definedProperties(): array
    {
        return ['bareNameMapping' => 'bareNameMapping', 'severalValuesMapping' => 'severalValuesMapping', 'integerValuesMapping' => 'integerValuesMapping', 'noMapping' => 'noMapping', 'inlineBranch' => 'inlineBranch', 'nullablePet' => 'nullablePet', 'singleReference' => 'singleReference', 'pet' => 'pet'];
    }
}