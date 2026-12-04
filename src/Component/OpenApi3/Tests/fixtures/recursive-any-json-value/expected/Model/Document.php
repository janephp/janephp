<?php

namespace Jane\Component\OpenApi3\Tests\Expected\RecursiveAnyJsonValue\Model;

use Jane\Component\OpenApi3\Tests\Expected\RecursiveAnyJsonValue\Runtime\AdditionalAndPatternProperties;
use Jane\Component\OpenApi3\Tests\Expected\RecursiveAnyJsonValue\Runtime\AdditionalPropertiesInterface;
class Document implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var string|float|bool|list<mixed>|iterable<string, mixed>|null
     */
    public $data;
    public function definedProperties(): array
    {
        return ['data' => 'data'];
    }
}