<?php

namespace Jane\Component\OpenApi2\Tests\Expected\NullHandling\Model;

class Thing
{
    /**
     * @var string|null
     */
    public ?string $nickname;
    /**
     * @var string
     */
    public string $name;
    /**
     * @var mixed
     */
    public $anything;
    /**
     * @var list<list<string>|null>
     */
    public array $lists;
}