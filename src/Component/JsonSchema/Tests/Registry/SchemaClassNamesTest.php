<?php

declare(strict_types=1);

namespace Jane\Component\JsonSchema\Tests\Registry;

use Jane\Component\JsonSchema\Guesser\Guess\ClassGuess;
use Jane\Component\JsonSchema\Registry\Schema;
use PHPUnit\Framework\TestCase;

/**
 * Two classes of a schema must never share a name, and so a file, unless they
 * describe the same model.
 */
final class SchemaClassNamesTest extends TestCase
{
    public function testDistinctNamesAreKept(): void
    {
        $schema = $this->schema(['#/definitions/Foo' => 'Foo', '#/definitions/Bar' => 'Bar']);

        $schema->deduplicateClassNames();

        self::assertSame(['Foo', 'Bar'], $this->names($schema));
    }

    public function testTheFirstClassKeepsACollidingName(): void
    {
        $schema = $this->schema([
            '#/definitions/Foo-Bar' => 'FooBar',
            '#/definitions/Foo_Bar' => 'FooBar',
            '#/definitions/foo.bar' => 'fooBar',
        ]);

        $schema->deduplicateClassNames();

        self::assertSame(['FooBar', 'FooBar2', 'fooBar3'], $this->names($schema));
    }

    public function testTheRootClassKeepsItsName(): void
    {
        $schema = $this->schema(['#/definitions/test' => 'Test', '#' => 'Test']);

        $schema->deduplicateClassNames();

        self::assertSame(['Test2', 'Test'], $this->names($schema));
    }

    public function testNamesAreUniquePerSubNamespace(): void
    {
        $schema = $this->schema(['#/definitions/a' => 'Foo', '#/definitions/b' => 'Foo', '#/definitions/c' => 'Foo']);
        $schema->getClass('/spec.json#/definitions/b')?->setSubNamespace(['Admin']);

        $schema->deduplicateClassNames();

        self::assertSame(['Foo', 'Foo', 'Foo2'], $this->names($schema));
    }

    public function testClassesDescribingTheSameModelShareTheirName(): void
    {
        $schema = $this->schema([
            '#/definitions/Foo' => 'Foo',
            '#/paths/~1foo/get/responses/200/schema' => 'Foo',
            '#/definitions/Other' => 'Foo',
        ]);

        $schema->deduplicateClassNames(static fn (ClassGuess $class): string => str_contains($class->getReference(), 'Other') ? 'other' : 'foo');

        self::assertSame(['Foo', 'Foo', 'Foo2'], $this->names($schema));
    }

    /**
     * @param array<string, string> $classes class names indexed by reference fragment, in guess order
     */
    private function schema(array $classes): Schema
    {
        $schema = new Schema('/spec.json', 'Ns', '/tmp', 'Test');

        foreach ($classes as $fragment => $name) {
            $schema->addClass('/spec.json' . $fragment, new ClassGuess(new \stdClass(), '/spec.json' . $fragment, $name));
        }

        return $schema;
    }

    /**
     * @return list<string>
     */
    private function names(Schema $schema): array
    {
        return array_values(array_map(static fn (ClassGuess $class): string => $class->getName(), $schema->getClasses()));
    }
}
