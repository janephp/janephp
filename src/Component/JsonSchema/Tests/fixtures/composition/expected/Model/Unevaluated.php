<?php

namespace Jane\Component\JsonSchema\Tests\Expected\Composition\Model;

use Jane\Component\JsonSchema\Tests\Expected\Composition\Runtime\AdditionalAndPatternProperties;
use Jane\Component\JsonSchema\Tests\Expected\Composition\Runtime\AdditionalPropertiesInterface;
class Unevaluated implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var string
     */
    public string $known;
    public function definedProperties(): array
    {
        return ['known' => 'known'];
    }
}