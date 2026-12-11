<?php

namespace Jane\Component\OpenApi3\Tests;

use Jane\Component\OpenApiCommon\Tests\GeneratedFixtureClientTrait;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpClient\MockHttpClient;
use Symfony\Component\HttpClient\Response\MockResponse;
use Symfony\Component\Serializer\Encoder\JsonEncoder;
use Symfony\Component\Serializer\Exception\NotNormalizableValueException;
use Symfony\Component\Serializer\Normalizer\ArrayDenormalizer;
use Symfony\Component\Serializer\Serializer;

/**
 * OpenAPI 3.0 clients keep a null where the schema allows it: a nullable body, array item or map value stays null
 * instead of becoming an empty model or crashing, a schema without a type accepts null, a required nullable property
 * set to null is sent with skip-required-fields, and a null date round trips with strict: false.
 */
class NullHandlingRuntimeTest extends TestCase
{
    use GeneratedFixtureClientTrait;

    private const FIXTURE = __DIR__ . '/fixtures/null-handling';
    private const DEFAULT = 'Jane\Component\OpenApi3\Tests\NullHandlingRuntime\Defaults';
    private const SKIP_REQUIRED = 'Jane\Component\OpenApi3\Tests\NullHandlingRuntime\SkipRequired';
    private const SKIP_REQUIRED_NO_VALIDATION = 'Jane\Component\OpenApi3\Tests\NullHandlingRuntime\SkipRequiredNoValidation';
    private const NOT_STRICT = 'Jane\Component\OpenApi3\Tests\NullHandlingRuntime\NotStrict';
    private const NO_VALIDATION = 'Jane\Component\OpenApi3\Tests\NullHandlingRuntime\NoValidation';

    public static function setUpBeforeClass(): void
    {
        self::generateFixtureClient(self::FIXTURE, self::DEFAULT);
        self::generateFixtureClient(self::FIXTURE, self::SKIP_REQUIRED, ['skip-required-fields' => true]);
        self::generateFixtureClient(self::FIXTURE, self::SKIP_REQUIRED_NO_VALIDATION, ['skip-required-fields' => true, 'validation' => false]);
        self::generateFixtureClient(self::FIXTURE, self::NOT_STRICT, ['strict' => false, 'validation' => false]);
        self::generateFixtureClient(self::FIXTURE, self::NO_VALIDATION, ['validation' => false]);
    }

    public static function tearDownAfterClass(): void
    {
        self::removeGeneratedFixtureClients();
    }

    public function testANullBodyOfANullableModelStaysNull(): void
    {
        foreach ([self::DEFAULT, self::NO_VALIDATION] as $namespace) {
            $client = (self::fqcn($namespace, 'Client'))::create(new MockHttpClient(new MockResponse('null', ['response_headers' => ['content-type' => 'application/json']]), 'https://api.example.com'));

            self::assertNull($client->getNullableThing());
        }
    }

    public function testNullItemsAndMapValuesStayNull(): void
    {
        foreach ([self::DEFAULT, self::NO_VALIDATION] as $namespace) {
            $serializer = $this->serializer($namespace);
            $data = [
                'reqNullable' => 'a',
                'when' => '2024-01-01T10:00:00+00:00',
                'nullableThings' => [null, ['name' => 'Rex']],
                'lists' => [null, ['x']],
                'listMap' => ['none' => null, 'some' => ['y']],
                'aliasedPets' => [null, ['name' => 'Rex']],
                'aliasedPetMap' => ['none' => null, 'rex' => ['name' => 'Rex']],
            ];

            $thing = $serializer->denormalize($data, self::fqcn($namespace, 'Model\Thing'), 'json');

            self::assertNull($thing->nullableThings[0]);
            self::assertSame('Rex', $thing->nullableThings[1]->name);
            self::assertSame([null, ['x']], $thing->lists);
            self::assertNull($thing->listMap['none']);
            // {allOf: [$ref: Pet], nullable: true} items: a Pet, or null, never an empty Pet
            self::assertNull($thing->aliasedPets[0]);
            self::assertInstanceOf(self::fqcn($namespace, 'Model\Pet'), $thing->aliasedPets[1]);
            self::assertSame('Rex', $thing->aliasedPets[1]->name);
            self::assertNull($thing->aliasedPetMap['none']);
            self::assertInstanceOf(self::fqcn($namespace, 'Model\Pet'), $thing->aliasedPetMap['rex']);
            self::assertSame(json_encode($data), $serializer->serialize($thing, 'json'));
        }
    }

    public function testAListBodyOfNullableAllOfItemsIsDenormalizedAsModels(): void
    {
        foreach ([self::DEFAULT, self::NO_VALIDATION] as $namespace) {
            $client = (self::fqcn($namespace, 'Client'))::create(new MockHttpClient(new MockResponse('[{"name":"Rex"}]', ['response_headers' => ['content-type' => 'application/json']]), 'https://api.example.com'));

            $pets = $client->getAliasedPets();

            self::assertCount(1, $pets);
            self::assertInstanceOf(self::fqcn($namespace, 'Model\Pet'), $pets[0]);
            self::assertSame('Rex', $pets[0]->name);
        }
    }

    public function testASchemaWithoutTypeAcceptsNull(): void
    {
        $thing = $this->serializer(self::DEFAULT)->denormalize(['reqNullable' => null, 'when' => '2024-01-01T10:00:00+00:00', 'anything' => null], self::fqcn(self::DEFAULT, 'Model\Thing'), 'json');

        self::assertNull($thing->anything);
        self::assertNull($thing->reqNullable);
    }

    public function testAScalarWhereAModelIsExpectedThrows(): void
    {
        $this->expectException(NotNormalizableValueException::class);

        $this->serializer(self::NO_VALIDATION)->denormalize('Rex', self::fqcn(self::NO_VALIDATION, 'Model\Thing'), 'json');
    }

    public function testARequiredNullablePropertySetToNullIsSentWithSkipRequiredFields(): void
    {
        // set to null, it is sent, and the output validation accepts it
        $thing = new (self::fqcn(self::SKIP_REQUIRED, 'Model\Thing'))();
        $thing->reqNullable = null;
        $thing->when = new \DateTime('2024-01-01T10:00:00+00:00');

        self::assertSame(['reqNullable' => null, 'when' => '2024-01-01T10:00:00+00:00'], $this->serializer(self::SKIP_REQUIRED)->normalize($thing, 'json'));

        // never set, it is left out
        $serializer = $this->serializer(self::SKIP_REQUIRED_NO_VALIDATION);
        $thing = new (self::fqcn(self::SKIP_REQUIRED_NO_VALIDATION, 'Model\Thing'))();
        self::assertSame([], $serializer->normalize($thing, 'json'));

        $thing->reqNullable = null;
        self::assertSame(['reqNullable' => null], $serializer->normalize($thing, 'json'));
    }

    public function testANullRequiredDateRoundTripsWithoutStrictMode(): void
    {
        $serializer = $this->serializer(self::NOT_STRICT);

        $thing = $serializer->denormalize(['reqNullable' => null, 'when' => null], self::fqcn(self::NOT_STRICT, 'Model\Thing'), 'json');

        self::assertNull($thing->when);
        self::assertSame(['reqNullable' => null, 'when' => null], $serializer->normalize($thing, 'json'));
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
