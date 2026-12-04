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
     * The OpenAPI 2.0 denormalizer of a model with a discriminator gives that model, never a
     * subclass: the endpoint stays lazy.
     */
    public function testADiscriminatorParentStaysLazy(): void
    {
        self::skipWithoutGhosts();
        self::assertSame(self::model('Pet'), self::endpoint('GetPet', 'rex')->getTargetClass());

        $pet = self::client(200, '{"name":"Rex","petType":"Dog","packSize":3}')->getPet('rex');

        self::assertSame(self::model('Pet'), $pet::class);
        self::assertSame('Rex', $pet->name);
    }
}
