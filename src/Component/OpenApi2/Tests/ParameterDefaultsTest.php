<?php

namespace Jane\Component\OpenApi2\Tests;

use Jane\Component\OpenApiCommon\Tests\ParameterDefaultsTestCase;

/**
 * OpenAPI 2.0 requires a path parameter: only the query, header and body defaults apply.
 */
class ParameterDefaultsTest extends ParameterDefaultsTestCase
{
    protected static function fixtureNamespace(): string
    {
        return 'Jane\Component\OpenApi2\Tests\Expected\ParameterDefaults';
    }

    protected static function fixturesDirectory(): string
    {
        return __DIR__ . '/fixtures';
    }

    protected function createPutItem(array $queryParameters = [], array $headerParameters = []): object
    {
        return new (self::fixtureNamespace() . '\Endpoint\PutItem')('abc', new (self::fixtureNamespace() . '\Model\Item')(), $queryParameters, $headerParameters);
    }
}
