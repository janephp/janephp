<?php

namespace Jane\Component\OpenApi2\Tests;

use Jane\Component\OpenApiCommon\Tests\GeneratedFixtureClientTrait;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Serializer\Encoder\JsonEncoder;
use Symfony\Component\Serializer\Normalizer\ArrayDenormalizer;
use Symfony\Component\Serializer\Serializer;

/**
 * OpenAPI 2 validation accepts null on an `x-nullable: true` property and on a schema without type, refuses it on
 * any other typed property, and a required `x-nullable` property set to null is sent with skip-required-fields.
 */
class NullHandlingRuntimeTest extends TestCase
{
    use GeneratedFixtureClientTrait;

    private const FIXTURE = __DIR__ . '/fixtures/null-handling';
    private const DEFAULT = 'Jane\Component\OpenApi2\Tests\NullHandlingRuntime\Defaults';
    private const SKIP_REQUIRED = 'Jane\Component\OpenApi2\Tests\NullHandlingRuntime\SkipRequired';

    public static function setUpBeforeClass(): void
    {
        self::generateFixtureClient(self::FIXTURE, self::DEFAULT);
        self::generateFixtureClient(self::FIXTURE, self::SKIP_REQUIRED, ['skip-required-fields' => true]);
    }

    public static function tearDownAfterClass(): void
    {
        self::removeGeneratedFixtureClients();
    }

    public function testAnXNullablePropertyAcceptsNull(): void
    {
        $thing = $this->serializer(self::DEFAULT)->denormalize(['nickname' => null, 'name' => 'Rex', 'anything' => null, 'lists' => [null, ['x']]], self::fqcn(self::DEFAULT, 'Model\Thing'), 'json');

        self::assertNull($thing->nickname);
        self::assertNull($thing->anything);
        self::assertSame([null, ['x']], $thing->lists);
    }

    public function testAPropertyWithoutXNullableRefusesNull(): void
    {
        $this->expectException(self::fqcn(self::DEFAULT, 'Runtime\Normalizer\ValidationException'));

        $this->serializer(self::DEFAULT)->denormalize(['nickname' => 'R', 'name' => null], self::fqcn(self::DEFAULT, 'Model\Thing'), 'json');
    }

    public function testARequiredXNullablePropertySetToNullIsSentWithSkipRequiredFields(): void
    {
        $thing = new (self::fqcn(self::SKIP_REQUIRED, 'Model\Thing'))();
        $thing->nickname = null;
        $thing->name = 'Rex';

        self::assertSame(['nickname' => null, 'name' => 'Rex'], $this->serializer(self::SKIP_REQUIRED)->normalize($thing, 'json'));
    }

    private function serializer(string $namespace): Serializer
    {
        return new Serializer([new ArrayDenormalizer(), new (self::fqcn($namespace, 'Normalizer\JaneObjectNormalizer'))()], [new JsonEncoder()]);
    }

    /**
     * Name a class generated at runtime, which static analysis cannot know.
     */
    private static function fqcn(string $namespace, string $class): string
    {
        return $namespace . '\\' . $class;
    }
}
