<?php

namespace Jane\Component\OpenApi2\Tests;

use Jane\Component\OpenApi2\JaneOpenApi;
use Jane\Component\OpenApiCommon\Console\Loader\OpenApiMatcher;
use PHPUnit\Framework\TestCase;

/**
 * YAML reads an unquoted `swagger: 2.0` as the float 2.0, which PHP turns into "2": it is still a Swagger 2.0 document.
 */
class UnquotedSwaggerVersionTest extends TestCase
{
    private const FIXTURE = __DIR__ . '/fixtures/swagger-parity-server-base-path/swagger.yaml';

    public function testTheMatcherRecognizesAnUnquotedVersion(): void
    {
        self::assertSame(JaneOpenApi::class, (new OpenApiMatcher())->match(self::FIXTURE));
    }

    public function testTheParserReadsTheVersionAsAString(): void
    {
        $parser = new \Jane\Component\OpenApi2\SchemaParser\SchemaParser(JaneOpenApi::buildSerializer());

        self::assertSame('2.0', $parser->parseSchema(self::FIXTURE)->swagger);
    }
}
