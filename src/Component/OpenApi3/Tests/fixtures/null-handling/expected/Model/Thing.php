<?php

namespace Jane\Component\OpenApi3\Tests\Expected\NullHandling\Model;

use Jane\Component\OpenApi3\Tests\Expected\NullHandling\Runtime\AdditionalAndPatternProperties;
use Jane\Component\OpenApi3\Tests\Expected\NullHandling\Runtime\AdditionalPropertiesInterface;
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
     * @var list<NullableThing|null>
     */
    public array $nullableThings;
    /**
     * @var list<list<string>|null>
     */
    public array $lists;
    /**
     * @var iterable<string, list<string>|null>
     */
    public iterable $listMap;
    /**
     * @var list<Pet|null>
     */
    public array $aliasedPets;
    /**
     * @var iterable<string, Pet|null>
     */
    public iterable $aliasedPetMap;
    /**
     * @var mixed
     */
    public $anything;
    public function definedProperties(): array
    {
        return ['reqNullable' => 'reqNullable', 'when' => 'when', 'nullableThings' => 'nullableThings', 'lists' => 'lists', 'listMap' => 'listMap', 'aliasedPets' => 'aliasedPets', 'aliasedPetMap' => 'aliasedPetMap', 'anything' => 'anything'];
    }
}