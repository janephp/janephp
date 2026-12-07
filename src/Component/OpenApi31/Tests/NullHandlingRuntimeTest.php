<?php

namespace Jane\Component\OpenApi31\Tests;

use Jane\Component\OpenApiCommon\Tests\GeneratedFixtureClientTrait;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpClient\MockHttpClient;
use Symfony\Component\HttpClient\Response\MockResponse;
use Symfony\Component\Serializer\Encoder\JsonEncoder;
use Symfony\Component\Serializer\Normalizer\ArrayDenormalizer;
use Symfony\Component\Serializer\Serializer;

/**
 * OpenAPI 3.1 clients accept null wherever the schema allows it, also without a `type` list (`oneOf`/`anyOf` with a
 * null branch, `{}`, an enum holding null), give a nullable enum its enum class, denormalize a nullable map, keep
 * a bare `type: object` an object, and keep null items null.
 */
class NullHandlingRuntimeTest extends TestCase
{
    use GeneratedFixtureClientTrait;

    private const FIXTURE = __DIR__ . '/fixtures/null-handling';
    private const DEFAULT = 'Jane\Component\OpenApi31\Tests\NullHandlingRuntime\Defaults';
    private const SKIP_REQUIRED = 'Jane\Component\OpenApi31\Tests\NullHandlingRuntime\SkipRequired';

    private const WHEN = '2024-01-01T10:00:00+00:00';

    public static function setUpBeforeClass(): void
    {
        self::generateFixtureClient(self::FIXTURE, self::DEFAULT);
        self::generateFixtureClient(self::FIXTURE, self::SKIP_REQUIRED, ['skip-required-fields' => true]);
    }

    public static function tearDownAfterClass(): void
    {
        self::removeGeneratedFixtureClients();
    }

    public function testNullIsAcceptedWhereTheSchemaAllowsItWithoutATypeList(): void
    {
        $serializer = $this->serializer(self::DEFAULT);
        $data = ['reqNullable' => null, 'when' => self::WHEN, 'oneOfChild' => null, 'anyOfChild' => null, 'anything' => null, 'enumWithNull' => null, 'nullableEnum' => null, 'nullableMap' => null];

        $thing = $serializer->denormalize($data, self::fqcn(self::DEFAULT, 'Model\Thing'), 'json');

        foreach (['oneOfChild', 'anyOfChild', 'anything', 'enumWithNull', 'nullableEnum', 'nullableMap'] as $property) {
            self::assertNull($thing->{$property}, $property);
        }
    }

    public function testATypedPropertyStillRefusesNull(): void
    {
        $exception = self::fqcn(self::DEFAULT, 'Runtime\Normalizer\ValidationException');

        $this->expectException($exception);

        $this->serializer(self::DEFAULT)->denormalize(['reqNullable' => null, 'when' => self::WHEN, 'bareObject' => null], self::fqcn(self::DEFAULT, 'Model\Thing'), 'json');
    }

    public function testANullableEnumGetsItsEnumClass(): void
    {
        $thing = $this->serializer(self::DEFAULT)->denormalize(['reqNullable' => null, 'when' => self::WHEN, 'nullableEnum' => 'a'], self::fqcn(self::DEFAULT, 'Model\Thing'), 'json');

        self::assertSame(\constant(self::fqcn(self::DEFAULT, 'Model\ThingNullableEnum::A')), $thing->nullableEnum);
        self::assertTrue((new \ReflectionProperty($thing, 'nullableEnum'))->getType()?->allowsNull());
    }

    public function testANullableMapIsDenormalized(): void
    {
        $serializer = $this->serializer(self::DEFAULT);
        $thing = $serializer->deserialize('{"reqNullable":null,"when":"2024-01-01T10:00:00+00:00","nullableMap":{"a":1,"b":2}}', self::fqcn(self::DEFAULT, 'Model\Thing'), 'json');

        self::assertInstanceOf(self::fqcn(self::DEFAULT, 'Runtime\JsonObject'), $thing->nullableMap);
        self::assertSame(1, $thing->nullableMap['a']);
        self::assertSame('{"reqNullable":null,"when":"2024-01-01T10:00:00+00:00","nullableMap":{"a":1,"b":2}}', $serializer->serialize($thing, 'json'));
    }

    public function testAnEmptyBareObjectStaysAnObject(): void
    {
        $serializer = $this->serializer(self::DEFAULT);
        $json = '{"reqNullable":null,"when":"2024-01-01T10:00:00+00:00","bareObject":{}}';

        self::assertSame($json, $serializer->serialize($serializer->deserialize($json, self::fqcn(self::DEFAULT, 'Model\Thing'), 'json'), 'json'));
    }

    public function testNullItemsStayNull(): void
    {
        $serializer = $this->serializer(self::DEFAULT);
        $data = ['reqNullable' => null, 'when' => self::WHEN, 'nullableChildren' => [null, ['name' => 'Rex']], 'lists' => [null, ['x']]];

        $thing = $serializer->denormalize($data, self::fqcn(self::DEFAULT, 'Model\Thing'), 'json');

        self::assertNull($thing->nullableChildren[0]);
        self::assertSame('Rex', $thing->nullableChildren[1]->name);
        self::assertSame([null, ['x']], $thing->lists);
        self::assertSame(json_encode($data), $serializer->serialize($thing, 'json'));
    }

    public function testANullBodyOfANullableModelStaysNull(): void
    {
        $client = (self::fqcn(self::DEFAULT, 'Client'))::create(new MockHttpClient(new MockResponse('null', ['response_headers' => ['content-type' => 'application/json']]), 'https://api.example.com'));

        self::assertNull($client->getNullableThing());
    }

    public function testARequiredNullablePropertySetToNullIsSentWithSkipRequiredFields(): void
    {
        $thing = new (self::fqcn(self::SKIP_REQUIRED, 'Model\Thing'))();
        $thing->reqNullable = null;
        $thing->when = new \DateTime(self::WHEN);

        self::assertSame(['reqNullable' => null, 'when' => self::WHEN], $this->serializer(self::SKIP_REQUIRED)->normalize($thing, 'json'));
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
