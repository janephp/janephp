<?php

namespace Jane\Component\OpenApi2\Tests\Expected\NamingCollisions\Model;

class Holder
{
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
     * @var Model
     */
    public Model $greek;
    /**
     * @var Holder2
     */
    public Holder2 $property;
}