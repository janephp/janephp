<?php

declare(strict_types=1);

namespace Jane\Component\JsonSchema\Tests\Generator;

use Jane\Component\JsonSchema\Generator\UniqueNameRegistry;
use PHPUnit\Framework\TestCase;

final class UniqueNameRegistryTest extends TestCase
{
    public function testTheFirstOwnerKeepsTheName(): void
    {
        $registry = new UniqueNameRegistry();

        self::assertSame('Foo', $registry->reserve('Foo', 'a'));
        self::assertSame('Foo2', $registry->reserve('Foo', 'b'));
        self::assertSame('Foo3', $registry->reserve('Foo', 'c'));
        self::assertSame('Bar', $registry->reserve('Bar', 'd'));
    }

    public function testAnOwnerGetsItsNameBack(): void
    {
        $registry = new UniqueNameRegistry();

        self::assertSame('Foo', $registry->reserve('Foo', 'a'));
        self::assertSame('Foo2', $registry->reserve('Foo', 'b'));
        self::assertSame('Foo', $registry->reserve('Foo', 'a'));
        self::assertSame('Foo2', $registry->reserve('Foo2', 'b'));
    }

    public function testTheSmallestFreeSuffixIsUsed(): void
    {
        $registry = new UniqueNameRegistry();

        self::assertSame('Foo2', $registry->reserve('Foo2', 'a'));
        self::assertSame('Foo', $registry->reserve('Foo', 'b'));
        self::assertSame('Foo3', $registry->reserve('Foo', 'c'));
    }

    public function testNamesAreCaseInsensitiveByDefault(): void
    {
        $registry = new UniqueNameRegistry();

        self::assertSame('Foo', $registry->reserve('Foo', 'a'));
        self::assertSame('foo2', $registry->reserve('foo', 'b'));
    }

    public function testNamesCanBeCaseSensitive(): void
    {
        $registry = new UniqueNameRegistry([], true);

        self::assertSame('userId', $registry->reserve('userId', 'a'));
        self::assertSame('userid', $registry->reserve('userid', 'b'));
        self::assertSame('userId2', $registry->reserve('userId', 'c'));
    }

    public function testReservedNamesAreNeverHandedOut(): void
    {
        $registry = new UniqueNameRegistry(['create', 'executeEndpoint']);

        self::assertSame('create2', $registry->reserve('create', 'a'));
        self::assertSame('ExecuteEndpoint2', $registry->reserve('ExecuteEndpoint', 'b'));
        self::assertFalse($registry->isAvailable('create', ''));
        self::assertTrue($registry->isAvailable('stream', 'c'));
    }
}
