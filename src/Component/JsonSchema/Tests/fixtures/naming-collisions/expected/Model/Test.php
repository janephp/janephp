<?php

namespace Jane\Component\JsonSchema\Tests\Expected\NamingCollisions\Model;

class Test
{
    /**
     * @var TestNestInner
     */
    public TestNestInner $nestInner;
    /**
     * @var TestNestInner2
     */
    public TestNestInner2 $nestInner2;
    /**
     * @var FooBar2
     */
    public FooBar2 $fooBar;
    /**
     * @var Test3
     */
    public Test3 $test;
    /**
     * @var Test2
     */
    public Test2 $property;
    /**
     * @var Keyword
     */
    public Keyword $keyword;
    /**
     * @var Stacked
     */
    public Stacked $stacked;
}