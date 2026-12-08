<?php

declare(strict_types=1);

namespace Jane\Component\JsonSchema\Tests;

use Jane\Component\JsonSchema\Generator\Naming;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class NamingTest extends TestCase
{
    public static function provideReservedClassNames(): iterable
    {
        // PHP rejects these outright as class names ("Cannot use 'Parent' as class name as it is reserved")
        yield 'parent' => ['parent', '_Parent'];
        yield 'self' => ['self', '_Self'];
        yield 'static' => ['static', '_Static'];

        // type names ("Cannot use 'Object' as class name as it is reserved")
        yield 'object' => ['object', '_Object'];
        yield 'mixed' => ['mixed', '_Mixed'];
        yield 'null' => ['null', '_Null'];
        yield 'string' => ['string', '_String'];
        yield 'int' => ['int', '_Int'];
        yield 'float' => ['float', '_Float'];
        yield 'bool' => ['bool', '_Bool'];
        yield 'iterable' => ['iterable', '_Iterable'];
        yield 'void' => ['void', '_Void'];
        yield 'never' => ['never', '_Never'];
        yield 'true' => ['true', '_True'];
        yield 'false' => ['false', '_False'];

        // keywords
        yield 'finally' => ['finally', '_Finally'];
        yield 'fn' => ['fn', '_Fn'];
        yield 'match' => ['match', '_Match'];
        yield 'readonly' => ['readonly', '_Readonly'];
        yield 'yield' => ['yield', '_Yield'];
    }

    #[DataProvider('provideReservedClassNames')]
    public function testReservedClassNamesArePrefixed(string $name, string $expected): void
    {
        $naming = new Naming();

        self::assertSame($expected, $naming->getClassName($name));
    }

    public static function provideRegularClassNames(): iterable
    {
        yield 'simple' => ['foo', 'Foo'];
        yield 'contains reserved word' => ['parentChild', 'ParentChild'];
        yield 'keyword' => ['class', '_Class'];
        yield 'contains type name' => ['objectId', 'ObjectId'];
        // PHP accepts these as class names
        yield 'integer' => ['integer', 'Integer'];
        yield 'resource' => ['resource', 'Resource'];
        yield 'enum' => ['enum', 'Enum'];
    }

    #[DataProvider('provideRegularClassNames')]
    public function testRegularClassNames(string $name, string $expected): void
    {
        $naming = new Naming();

        self::assertSame($expected, $naming->getClassName($name));
    }

    public static function provideNamesCleanedToNothing(): iterable
    {
        // valid names, unchanged
        yield 'accented Latin' => ['café', 'Caf', 'caf', true];
        yield 'mixed scripts' => ['nameΌνομα', 'Name', 'name', true];
        yield 'separators' => ['foo-bar.baz', 'FooBarBaz', 'fooBarBaz', true];

        // nothing usable left: the generic fallback instead of an empty name
        yield 'Greek' => ['Ελληνικά', 'Model', 'property', false];
        yield 'Japanese' => ['名前', 'Model', 'property', false];
        yield 'symbols only' => ['$$$', 'Model', 'property', false];
        yield 'underscore only' => ['_', 'Model', 'property', false];
    }

    #[DataProvider('provideNamesCleanedToNothing')]
    public function testNamesCleanedToNothing(string $name, string $className, string $propertyName, bool $usable): void
    {
        $naming = new Naming();

        self::assertSame($className, $naming->getClassName($name));
        self::assertSame($propertyName, $naming->getPropertyName($name));
        self::assertSame($usable, $naming->hasUsableClassName($name));
    }

    public function testPropertyNamesCleanedToNothingAreDeduplicated(): void
    {
        $naming = new Naming();
        $names = [];

        self::assertSame('property', $naming->getDeduplicatedName('όνομα', $names));
        self::assertSame('property2', $naming->getDeduplicatedName('名前', $names));
        self::assertSame('name', $naming->getDeduplicatedName('name', $names));
    }
}
