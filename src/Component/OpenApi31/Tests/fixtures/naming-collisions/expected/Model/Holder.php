<?php

namespace Jane\Component\OpenApi31\Tests\Expected\NamingCollisions\Model;

use Jane\Component\OpenApi31\Tests\Expected\NamingCollisions\Runtime\AdditionalAndPatternProperties;
use Jane\Component\OpenApi31\Tests\Expected\NamingCollisions\Runtime\AdditionalPropertiesInterface;
class Holder implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var HolderNestInner
     */
    public HolderNestInner $nestInner;
    /**
     * @var HolderNestInner2
     */
    public HolderNestInner2 $nestInner2;
    /**
     * @var FooBar2
     */
    public FooBar2 $fooBar;
    /**
     * @var Holder2
     */
    public Holder2 $property;
    /**
     * @var Model
     */
    public Model $greek;
    public function definedProperties(): array
    {
        return ['nestInner' => 'nest.inner', 'nestInner2' => 'nestInner', 'fooBar' => 'fooBar', 'property' => 'Ελληνικά', 'greek' => 'greek'];
    }
}