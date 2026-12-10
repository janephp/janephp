<?php

namespace Jane\Component\OpenApiCommon\Tests\Naming;

use Jane\Component\JsonSchema\Exception\InvalidOptionException;
use Jane\Component\OpenApiCommon\Naming\FetchModeResolver;
use PHPUnit\Framework\TestCase;

final class FetchModeResolverTest extends TestCase
{
    public function testTheDefaultFetchModeAppliesToAnOperationWithoutAttribute(): void
    {
        self::assertSame('eager', (new FetchModeResolver('eager'))->resolveFromObject(new \stdClass()));
        self::assertSame('lazy', (new FetchModeResolver())->resolveFromObject(new \stdClass()));
    }

    public function testAnUnknownDefaultFetchModeIsRejected(): void
    {
        $this->expectException(InvalidOptionException::class);
        $this->expectExceptionMessage('The "default-fetch-mode" option must be one of "lazy", "eager", "preload"; "bogus" given.');

        new FetchModeResolver('bogus');
    }
}
