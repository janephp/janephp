<?php

namespace Jane\Component\JsonSchema\Tests\Expected\Composition\Model;

class Test
{
    /**
     * @var TypelessMember
     */
    public TypelessMember $typeless;
    /**
     * @var InheritedRequired
     */
    public InheritedRequired $inherited;
    /**
     * A single reference wrapped in allOf
     *
     * @var Cat
     */
    public Cat $single;
    /**
     * @var list<Cat>|list<int>
     */
    public $lists;
    /**
     * @var list<string|int>
     */
    public array $mixedItems;
    /**
     * @var mixed
     */
    public $anything;
    /**
     * @var Conditional
     */
    public Conditional $conditional;
    /**
     * @var Unevaluated
     */
    public Unevaluated $unevaluated;
    /**
     * @var list<mixed>|iterable<string, mixed>
     */
    public $arrayOrObject;
    /**
     * @var array{0?: string, 1?: Cat, ...<int, int>}
     */
    public array $tuple;
    /**
     * @var array{0?: int, 1?: TestPrefixTupleItem1, ...}
     */
    public array $prefixTuple;
}