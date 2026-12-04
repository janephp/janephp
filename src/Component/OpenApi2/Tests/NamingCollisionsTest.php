<?php

namespace Jane\Component\OpenApi2\Tests;

use Jane\Component\OpenApiCommon\Tests\NamingCollisionsTestCase;

final class NamingCollisionsTest extends NamingCollisionsTestCase
{
    protected static function fixtureDirectory(): string
    {
        return __DIR__ . '/fixtures/naming-collisions';
    }

    protected static function namespace(): string
    {
        return 'Jane\Component\OpenApi2\Tests\NamingCollisionsRuntime';
    }

    public function testParametersNamedLikeTheEndpointOwnNames(): void
    {
        // the property, the constructor variable or both are taken by the endpoint itself
        self::assertSame(['queryParameters2', 'formParameters', 'headerParameters2', 'body', 'queryParameters', 'headerParameters'], $this->constructorParameters('GetReserved'));
        self::assertSame('/reserved/q/f/h/b', $this->endpoint('GetReserved', 'q', 'f', 'h', 'b')->getUri());
    }

    public function testBodyParameterNamedLikeAnotherParameter(): void
    {
        // the body comes after the other parameters, it is the one renamed
        self::assertSame(['queryParameters2', 'queryParameters'], $this->constructorParameters('PostBodyNamedQueryParameters'));
        self::assertSame(['id', 'id2'], $this->constructorParameters('PostBodyNamedLikePath'));

        $body = self::namespace() . '\Model\FooBar';
        self::assertSame('/bodies/x', $this->endpoint('PostBodyNamedLikePath', 'x', new $body())->getUri());
    }

    public function testNonLatinSchemaName(): void
    {
        self::assertSame(['name'], $this->publicProperties('Model\Model'));
        self::assertSame(self::namespace() . '\Model\Model', (string) (new \ReflectionProperty(self::namespace() . '\Model\Holder', 'greek'))->getType());
    }
}
