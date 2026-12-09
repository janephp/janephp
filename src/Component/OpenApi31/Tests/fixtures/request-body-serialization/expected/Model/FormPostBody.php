<?php

namespace Jane\Component\OpenApi31\Tests\Expected\RequestBodySerialization\Model;

use Jane\Component\OpenApi31\Tests\Expected\RequestBodySerialization\Runtime\AdditionalAndPatternProperties;
use Jane\Component\OpenApi31\Tests\Expected\RequestBodySerialization\Runtime\AdditionalPropertiesInterface;
class FormPostBody implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var list<string>
     */
    public array $exploded;
    /**
     * @var list<int>
     */
    public array $piped;
    /**
     * @var FormPostBodyFilter
     */
    public FormPostBodyFilter $filter;
    /**
     * @var FormPostBodyMeta
     */
    public FormPostBodyMeta $meta;
    /**
     * @var list<string>
     */
    public array $plain;
    public function definedProperties(): array
    {
        return ['exploded' => 'exploded', 'piped' => 'piped', 'filter' => 'filter', 'meta' => 'meta', 'plain' => 'plain'];
    }
}