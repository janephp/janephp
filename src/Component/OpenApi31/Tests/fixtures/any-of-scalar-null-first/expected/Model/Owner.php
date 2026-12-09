<?php

namespace Jane\Component\OpenApi31\Tests\Expected\AnyOfScalarNullFirst\Model;

use Jane\Component\OpenApi31\Tests\Expected\AnyOfScalarNullFirst\Runtime\AdditionalAndPatternProperties;
use Jane\Component\OpenApi31\Tests\Expected\AnyOfScalarNullFirst\Runtime\AdditionalPropertiesInterface;
class Owner implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var string|int
     */
    public $scalar;
    /**
     * @var null|Cat
     */
    public ?Cat $nullFirst;
    /**
     * @var Cat|Dog
     */
    public $bareNameMapping;
    /**
     * @var Cat|Dog
     */
    public $noMapping;
    public function definedProperties(): array
    {
        return ['scalar' => 'scalar', 'nullFirst' => 'nullFirst', 'bareNameMapping' => 'bareNameMapping', 'noMapping' => 'noMapping'];
    }
}