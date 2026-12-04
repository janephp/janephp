<?php

namespace Jane\Component\OpenApi31\Tests;

use Jane\Component\OpenApiCommon\Tests\ParameterDefaultsTestCase;

class ParameterDefaultsTest extends ParameterDefaultsTestCase
{
    protected static function fixtureNamespace(): string
    {
        return 'Jane\Component\OpenApi31\Tests\Expected\ParameterDefaults';
    }

    protected static function fixturesDirectory(): string
    {
        return __DIR__ . '/fixtures';
    }

    protected function createPutItem(array $queryParameters = [], array $headerParameters = []): object
    {
        return new (self::fixtureNamespace() . '\Endpoint\PutItem')('abc', queryParameters: $queryParameters, headerParameters: $headerParameters);
    }

    public function testAnOptionalPathParameterIsExplicitlyNullableAndComesAfterTheRequiredOnes(): void
    {
        $parameters = (new \ReflectionMethod(self::fixtureNamespace() . '\Endpoint\PutItem', '__construct'))->getParameters();

        self::assertSame('id', $parameters[0]->getName());
        self::assertFalse($parameters[0]->isOptional());
        self::assertSame('version', $parameters[1]->getName());
        self::assertTrue($parameters[1]->isOptional());
        self::assertTrue($parameters[1]->allowsNull());
        self::assertNull($parameters[1]->getDefaultValue());

        self::assertSame('/items/v2/abc', (new (self::fixtureNamespace() . '\Endpoint\PutItem')('abc', 'v2'))->getUri());
        self::assertEndpointCompilesWithoutDeprecation('PutItem');
    }
}
