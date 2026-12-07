<?php

namespace Jane\Component\JsonSchema\Tests\Expected\NullHandling\Model;

class Test
{
    /**
     * @var \DateTime
     */
    public \DateTime $when;
    /**
     * @var Child
     */
    public Child $child;
    /**
     * @var Child|null
     */
    public ?Child $oneOfChild;
    /**
     * @var mixed
     */
    public $anything;
    /**
     * @var mixed
     */
    public $enumWithNull;
    /**
     * @var TestNullableEnum|null
     */
    public ?TestNullableEnum $nullableEnum;
    /**
     * @var iterable<string, int>|null
     */
    public ?iterable $nullableMap;
    /**
     * @var iterable<string, mixed>
     */
    public iterable $bareObject;
    /**
     * @var list<list<string>>|list<null|null>
     */
    public array $lists;
}