<?php

namespace Jane\Component\JsonSchemaRuntime\Tests;

use Jane\Component\JsonSchemaRuntime\Normalizer\StdClassNormalizer;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Serializer\Encoder\JsonEncoder;
use Symfony\Component\Serializer\Normalizer\BackedEnumNormalizer;
use Symfony\Component\Serializer\Normalizer\DateTimeNormalizer;
use Symfony\Component\Serializer\Serializer;

class StdClassNormalizerTest extends TestCase
{
    private static function serializer(): Serializer
    {
        return new Serializer([new BackedEnumNormalizer(), new DateTimeNormalizer(), new StdClassNormalizer()], [new JsonEncoder()]);
    }

    public function testNestedObjectsStayJsonObjects(): void
    {
        $body = (object) [
            'name' => 'Rex',
            'empty' => new \stdClass(),
            'list' => [(object) [], 1, 'a'],
            'nested' => (object) ['deep' => (object) ['x' => null]],
        ];

        self::assertSame('{"name":"Rex","empty":{},"list":[{},1,"a"],"nested":{"deep":{"x":null}}}', self::serializer()->serialize($body, 'json'));
    }

    public function testValuesGoThroughTheSerializer(): void
    {
        $body = (object) [
            'status' => StdClassNormalizerTestStatus::Active,
            'at' => new \DateTimeImmutable('2024-01-01T10:00:00+00:00'),
        ];

        self::assertSame('{"status":"active","at":"2024-01-01T10:00:00+00:00"}', self::serializer()->serialize($body, 'json'));
    }

    public function testAnEmptyObjectNormalizesToAnEmptyArray(): void
    {
        // normalize() only returns arrays (ADR 0001 and 0003): the generated JsonPayload::encode()
        // sends an empty body as '{}'.
        self::assertSame([], self::serializer()->normalize(new \stdClass(), 'json'));
    }

    public function testSupportsOnlyStdClassObjects(): void
    {
        $normalizer = new StdClassNormalizer();

        self::assertTrue($normalizer->supportsNormalization(new \stdClass()));
        self::assertTrue($normalizer->supportsNormalization(new class() extends \stdClass {}));
        self::assertFalse($normalizer->supportsNormalization(new \ArrayIterator()));
        self::assertFalse($normalizer->supportsNormalization(['a' => 1]));
    }
}

enum StdClassNormalizerTestStatus: string
{
    case Active = 'active';
}
