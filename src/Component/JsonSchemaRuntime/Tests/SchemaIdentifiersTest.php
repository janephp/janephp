<?php

namespace Jane\Component\JsonSchemaRuntime\Tests;

use Jane\Component\JsonSchemaRuntime\Exception\ReferencePointerException;
use Jane\Component\JsonSchemaRuntime\Reference;
use Jane\Component\JsonSchemaRuntime\ReferenceResolver;
use Jane\Component\JsonSchemaRuntime\SchemaIdentifiers;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class SchemaIdentifiersTest extends TestCase
{
    private const ROOT = __DIR__ . '/identifiers/root.json';

    private ReferenceResolver $resolver;

    protected function setUp(): void
    {
        $this->resolver = new ReferenceResolver();
    }

    public function testARelativeIdReferenceReachesTheSchemaCarryingTheId(): void
    {
        self::assertSame(['$ref' => '#/$defs/Item'], $this->resolve('#/properties/relative'));
        self::assertSame(['name' => ['type' => 'string']], $this->resolve('#/$defs/Item/properties'));
    }

    public function testAnAbsoluteIdReferenceKeepsItsPointer(): void
    {
        self::assertSame(['$ref' => '#/$defs/Item/properties/name'], $this->resolve('#/properties/absolute'));
    }

    public function testAnAnchorReferenceReachesTheSchemaCarryingTheAnchor(): void
    {
        self::assertSame(['$ref' => '#/$defs/Pet'], $this->resolve('#/properties/anchored'));
    }

    public function testAnAnchorOfAnotherDocumentIsFound(): void
    {
        self::assertSame(['$ref' => __DIR__ . '/identifiers/other.json#/$defs/Owner'], $this->resolve('#/properties/external'));

        $owner = (new Reference('other.json#owner', self::ROOT, $this->resolver))->resolve();

        self::assertSame(['fullName' => ['type' => 'string']], $owner['properties']);
    }

    public function testAnUnknownIdFallsBackToThePhysicalFile(): void
    {
        self::assertSame(['$ref' => 'plain.json'], $this->resolve('#/properties/unknownId'));
        self::assertSame(['plain' => ['type' => 'boolean']], (new Reference('plain.json#/properties', self::ROOT, $this->resolver))->resolve());
    }

    public function testAnUnknownAnchorIsReportedClearly(): void
    {
        self::assertSame(['$ref' => '#missing'], $this->resolve('#/properties/unknownAnchor'));

        $this->expectException(ReferencePointerException::class);
        $this->expectExceptionMessage('Unable to resolve anchor "missing" in reference document "' . self::ROOT . '": no "$anchor", "$dynamicAnchor" or "$id" declares it.');

        (new Reference('#missing', self::ROOT, $this->resolver))->resolve();
    }

    public function testInstanceDataIsLeftUntouched(): void
    {
        $data = [
            '$anchor' => 'self',
            'enum' => [['$id' => '#data', '$ref' => '#self']],
            'const' => ['$ref' => '#self'],
            'default' => ['$dynamicRef' => '#self'],
            'examples' => [['$anchor' => 'example']],
            'properties' => [
                // a property named like a data keyword is a schema
                'enum' => ['$ref' => '#self'],
            ],
        ];

        $processed = (new SchemaIdentifiers($this->resolver))->process($data, '/schemas/data.json');

        self::assertSame($data['enum'], $processed['enum']);
        self::assertSame($data['const'], $processed['const']);
        self::assertSame($data['default'], $processed['default']);
        self::assertSame(['$ref' => '#'], $processed['properties']['enum']);
        self::assertNull($this->resolver->resolveIdentifier('/schemas/data.json#data'));
        self::assertNull($this->resolver->resolveIdentifier('/schemas/data.json#example'));
    }

    public function testADynamicRefIsResolvedToItsDynamicAnchor(): void
    {
        $data = [
            '$dynamicAnchor' => 'node',
            'properties' => [
                'children' => ['items' => ['$dynamicRef' => '#node']],
                'withRef' => ['$ref' => '#/properties/children', '$dynamicRef' => '#node'],
            ],
        ];

        $processed = (new SchemaIdentifiers($this->resolver))->process($data, '/schemas/tree.json');

        self::assertSame(['$ref' => '#'], $processed['properties']['children']['items']);
        // a sibling $ref is kept, the $dynamicRef only resolved
        self::assertSame(['$ref' => '#/properties/children', '$dynamicRef' => '#'], $processed['properties']['withRef']);
    }

    public function testADraft07PlainNameIdIsAnAnchor(): void
    {
        $data = [
            'definitions' => ['Legacy' => ['$id' => '#legacy']],
            'properties' => ['legacy' => ['$ref' => '#legacy']],
        ];

        $processed = (new SchemaIdentifiers($this->resolver))->process($data, '/schemas/legacy.json');

        self::assertSame(['$ref' => '#/definitions/Legacy'], $processed['properties']['legacy']);
    }

    public function testAJsonDocumentWithoutIdentifiersIsReturnedAsIs(): void
    {
        $contents = '{"properties": {"a": {"$ref": "#/definitions/A"}}, "definitions": {"A": {}}}';

        self::assertSame($contents, (new SchemaIdentifiers($this->resolver))->processJson($contents, '/schemas/plain.json'));
    }

    public function testEmptyObjectsSurviveARewrite(): void
    {
        $contents = '{"$anchor": "root", "properties": {"a": {"$ref": "#root"}, "b": {}}}';

        self::assertSame('{"$anchor":"root","properties":{"a":{"$ref":"#"},"b":{}}}', (new SchemaIdentifiers($this->resolver))->processJson($contents, '/schemas/empty.json'));
    }

    public function testClearingTheCachesForgetsTheIdentifiers(): void
    {
        (new SchemaIdentifiers($this->resolver))->index(['$id' => 'https://example.com/a.json'], '/schemas/a.json');

        self::assertSame('/schemas/a.json#', $this->resolver->resolveIdentifier('https://example.com/a.json'));

        $this->resolver->applyOptions([]);

        self::assertNull($this->resolver->resolveIdentifier('https://example.com/a.json'));
        self::assertFalse($this->resolver->hasIndexedIdentifiers('/schemas/a.json'));
    }

    #[DataProvider('resolveUriProvider')]
    public function testResolveUri(string $base, string $reference, string $expected): void
    {
        self::assertSame($expected, SchemaIdentifiers::resolveUri($base, $reference));
    }

    public static function resolveUriProvider(): iterable
    {
        yield 'relative' => ['https://example.com/schemas/root.json', 'item.json', 'https://example.com/schemas/item.json'];
        yield 'parent' => ['https://example.com/schemas/a/root.json', '../item.json#/x', 'https://example.com/schemas/item.json#/x'];
        yield 'absolute path' => ['https://example.com/schemas/root.json', '/item.json', 'https://example.com/item.json'];
        yield 'fragment only' => ['https://example.com/schemas/root.json', '#pet', 'https://example.com/schemas/root.json#pet'];
        yield 'absolute' => ['https://example.com/schemas/root.json', 'urn:example:item', 'urn:example:item'];
        yield 'file path' => ['/schemas/root.json', 'other.json#owner', '/schemas/other.json#owner'];
        yield 'relative file path' => ['schemas/root.json', '../other.json', 'other.json'];
        yield 'leading parent' => ['../schemas/root.json', '../../other.json', '../../other.json'];
    }

    private function resolve(string $reference): mixed
    {
        return (new Reference($reference, self::ROOT, $this->resolver))->resolve();
    }
}
