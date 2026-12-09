<?php

namespace Jane\Component\OpenApi3\Tests\Expected\RequestBodySerialization\Model;

use Jane\Component\OpenApi3\Tests\Expected\RequestBodySerialization\Runtime\AdditionalAndPatternProperties;
use Jane\Component\OpenApi3\Tests\Expected\RequestBodySerialization\Runtime\AdditionalPropertiesInterface;
class MultipartPostBody implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var float
     */
    public float $price;
    /**
     * @var bool
     */
    public bool $active;
    /**
     * @var list<string>
     */
    public array $tags;
    /**
     * @var list<string|resource|\Psr\Http\Message\StreamInterface>
     */
    public array $files;
    /**
     * @var MultipartPostBodyMeta
     */
    public MultipartPostBodyMeta $meta;
    /**
     * @var string|resource|\Psr\Http\Message\StreamInterface
     */
    public $avatar;
    public function definedProperties(): array
    {
        return ['price' => 'price', 'active' => 'active', 'tags' => 'tags', 'files' => 'files', 'meta' => 'meta', 'avatar' => 'avatar'];
    }
}