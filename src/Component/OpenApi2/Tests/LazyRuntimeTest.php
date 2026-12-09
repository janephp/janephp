<?php

namespace Jane\Component\OpenApi2\Tests;

use Jane\Component\OpenApiCommon\Tests\LazyRuntimeTestCase;

class LazyRuntimeTest extends LazyRuntimeTestCase
{
    protected static function fixtureNamespace(): string
    {
        return 'Jane\Component\OpenApi2\Tests\Expected\LazyRuntime';
    }

    protected static function fixturesDirectory(): string
    {
        return __DIR__ . '/fixtures';
    }

    /**
     * A definition composing a discriminated one with allOf is its child (the standard OpenAPI 2.0 form): the
     * denormalizer of the parent may give the child, so the endpoint runs eagerly.
     */
    public function testADiscriminatorParentRunsEagerlyAndGivesTheSubclass(): void
    {
        self::assertNull(self::endpoint('GetPet', 'rex')->getTargetClass(), 'the denormalizer of a discriminator parent may give a subclass.');

        $dog = self::client(200, '{"name":"Rex","petType":"Dog","packSize":3}')->getPet('rex');

        self::assertInstanceOf(self::model('Dog'), $dog);
        self::assertSame(3, $dog->packSize);
    }
}
