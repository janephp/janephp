<?php

namespace Jane\Component\OpenApi31\Tests;

use Jane\Component\OpenApiCommon\Tests\ResponseHandlingRuntimeTestCase;

/**
 * @see ResponseHandlingRuntimeTestCase
 */
class ResponseHandlingRuntimeTest extends ResponseHandlingRuntimeTestCase
{
    protected static function fixtureDirectory(): string
    {
        return __DIR__ . '/fixtures/response-handling';
    }

    protected static function namespace(): string
    {
        return 'Jane\Component\OpenApi31\Tests\ResponseHandlingRuntime';
    }
}
