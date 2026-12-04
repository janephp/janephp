<?php

namespace Jane\Component\OpenApi31\Tests;

use Jane\Component\OpenApiCommon\Tests\NamingCollisionsTestCase;

final class NamingCollisionsTest extends NamingCollisionsTestCase
{
    protected static function fixtureDirectory(): string
    {
        return __DIR__ . '/fixtures/naming-collisions';
    }

    protected static function namespace(): string
    {
        return 'Jane\Component\OpenApi31\Tests\NamingCollisionsRuntime';
    }

    public function testParametersNamedLikeTheEndpointOwnNames(): void
    {
        // the property, the constructor variable or both are taken by the endpoint itself
        self::assertSame(['queryParameters2', 'headerParameters2', 'body', 'accept2', 'requestBody2', 'requestBody', 'queryParameters', 'headerParameters', 'accept'], $this->constructorParameters('PostReserved'));
        self::assertSame('/reserved/q/h/b/a/r', $this->endpoint('PostReserved', 'q', 'h', 'b', 'a', 'r')->getUri());

        // "accept" is only taken when the endpoint has several response content types
        self::assertSame(['accept'], $this->constructorParameters('GetAccept'));
        self::assertSame('/accept/a', $this->endpoint('GetAccept', 'a')->getUri());
    }

    public function testNonLatinSchemaName(): void
    {
        // used to crash the generation
        self::assertSame(['name'], $this->publicProperties('Model\Model'));
        self::assertSame(self::namespace() . '\Model\Model', (string) (new \ReflectionProperty(self::namespace() . '\Model\Holder', 'greek'))->getType());
    }
}
