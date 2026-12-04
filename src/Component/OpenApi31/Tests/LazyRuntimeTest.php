<?php

namespace Jane\Component\OpenApi31\Tests;

use Jane\Component\OpenApiCommon\Tests\LazyRuntimeTestCase;

class LazyRuntimeTest extends LazyRuntimeTestCase
{
    protected static function fixtureNamespace(): string
    {
        return 'Jane\Component\OpenApi31\Tests\Expected\LazyRuntime';
    }

    protected static function fixturesDirectory(): string
    {
        return __DIR__ . '/fixtures';
    }

    public function testADiscriminatorParentRunsEagerlyAndGivesTheSubclass(): void
    {
        self::assertNull(self::endpoint('GetPet', 'rex')->getTargetClass(), 'the denormalizer of a discriminator parent may give a subclass.');

        $dog = self::client(200, '{"name":"Rex","petType":"dog","packSize":3}')->getPet('rex');

        self::assertInstanceOf(self::model('Dog'), $dog);
        self::assertSame(3, $dog->packSize);
    }

    public function testAUnionResponseRunsEagerlyAndGivesTheBranch(): void
    {
        self::assertNull(self::endpoint('GetShape')->getTargetClass(), 'a union response gives the model of its branch, or the decoded JSON.');

        self::assertInstanceOf(self::model('Circle'), self::client(200, '{"kind":"circle","radius":1}')->getShape());

        $square = self::client(200, '{"kind":"square","side":2}')->getShape();
        self::assertInstanceOf(\stdClass::class, $square);
        self::assertSame(2, $square->side);
    }
}
