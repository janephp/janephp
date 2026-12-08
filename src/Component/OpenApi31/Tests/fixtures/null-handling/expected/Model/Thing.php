<?php

namespace Jane\Component\OpenApi31\Tests\Expected\NullHandling\Model;

use Jane\Component\OpenApi31\Tests\Expected\NullHandling\Runtime\AdditionalAndPatternProperties;
use Jane\Component\OpenApi31\Tests\Expected\NullHandling\Runtime\AdditionalPropertiesInterface;
class Thing implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var string|null
     */
    public ?string $reqNullable;
    /**
     * @var \DateTime
     */
    public \DateTime $when;
    /**
     * @var Child|null
     */
    public ?Child $oneOfChild;
    /**
     * @var Child|null
     */
    public ?Child $anyOfChild;
    /**
     * @var mixed
     */
    public $anything;
    /**
     * @var mixed
     */
    public $enumWithNull;
    /**
     * @var ThingNullableEnum|null
     */
    public ?ThingNullableEnum $nullableEnum;
    /**
     * @var iterable<string, int>|null
     */
    public ?iterable $nullableMap;
    /**
     * @var iterable<string, mixed>
     */
    public iterable $bareObject;
    /**
     * @var list<NullableChild|null>
     */
    public array $nullableChildren;
    /**
     * @var list<list<string>|null>
     */
    public array $lists;
    public function definedProperties(): array
    {
        return ['reqNullable' => 'reqNullable', 'when' => 'when', 'oneOfChild' => 'oneOfChild', 'anyOfChild' => 'anyOfChild', 'anything' => 'anything', 'enumWithNull' => 'enumWithNull', 'nullableEnum' => 'nullableEnum', 'nullableMap' => 'nullableMap', 'bareObject' => 'bareObject', 'nullableChildren' => 'nullableChildren', 'lists' => 'lists'];
    }
}