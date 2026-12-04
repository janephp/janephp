<?php

namespace Jane\Component\JsonSchema\Tests;

use Jane\Component\JsonSchema\Tests\Expected\SerializerRuntime\Model\Event;
use Jane\Component\JsonSchema\Tests\Expected\SerializerRuntime\Model\Location;
use Jane\Component\JsonSchema\Tests\Expected\SerializerRuntime\Normalizer\EventNormalizer;
use Jane\Component\JsonSchema\Tests\Expected\SerializerRuntime\Normalizer\JaneObjectNormalizer;
use Jane\Component\JsonSchema\Tests\Expected\SerializerRuntime\Normalizer\LocationNormalizer;
use Jane\Component\JsonSchemaRuntime\Exception\JaneExceptionInterface;
use Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Serializer\Encoder\JsonEncoder;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;
use Symfony\Component\Serializer\Serializer;

/**
 * Runtime coverage of the code generated for the `serializer-runtime` fixture.
 */
class SerializerRuntimeTest extends TestCase
{
    public static function setUpBeforeClass(): void
    {
        spl_autoload_register(static function (string $class): void {
            $prefix = 'Jane\Component\JsonSchema\Tests\Expected\SerializerRuntime\\';

            if (str_starts_with($class, $prefix)) {
                $file = __DIR__ . '/fixtures/serializer-runtime/expected/' . str_replace('\\', '/', substr($class, \strlen($prefix))) . '.php';
                if (is_file($file)) {
                    require_once $file;
                }
            }
        });
    }

    private static function event(): Event
    {
        $location = new Location();
        $location->city = 'Lille';
        $event = new Event();
        $event->name = 'launch';
        $event->at = new \DateTime('2024-01-01T10:00:00+00:00');
        $event->location = $location;

        return $event;
    }

    public function testOneJaneObjectNormalizerCanServeTwoSerializers(): void
    {
        $normalizer = new JaneObjectNormalizer();
        $first = new Serializer([$normalizer], [new JsonEncoder()]);

        self::assertSame('{"name":"launch","at":"2024-01-01T10:00:00+00:00","location":{"city":"Lille"}}', $first->serialize(self::event(), 'json'));

        // The second serializer normalizes a Location its own way: the nested Location of an
        // Event must go through it, not through the first serializer the child normalizers
        // were wired with.
        $second = new Serializer([new SpyLocationNormalizer(), $normalizer], [new JsonEncoder()]);

        self::assertSame('{"name":"launch","at":"2024-01-01T10:00:00+00:00","location":{"city":"spied"}}', $second->serialize(self::event(), 'json'));
    }

    public function testGeneratedNormalizersWorkWithoutTheJaneObjectNormalizer(): void
    {
        $serializer = new Serializer([new EventNormalizer(), new LocationNormalizer()], [new JsonEncoder()]);

        $event = $serializer->deserialize('{"name":"launch","at":"2024-01-01T10:00:00+00:00","location":{"city":"Lille"}}', Event::class, 'json');

        self::assertInstanceOf(Location::class, $event->location);
        self::assertSame('Lille', $event->location->city);
        self::assertSame('{"name":"launch","at":"2024-01-01T10:00:00+00:00","location":{"city":"Lille"}}', $serializer->serialize($event, 'json'));
    }

    public function testAnUninitializedRequiredPropertyThrowsAJaneException(): void
    {
        $serializer = new Serializer([new JaneObjectNormalizer()], [new JsonEncoder()]);
        $event = new Event();
        $event->name = 'launch';

        try {
            $serializer->serialize($event, 'json');
            self::fail('Expected an UninitializedPropertyException.');
        } catch (UninitializedPropertyException $exception) {
            self::assertInstanceOf(JaneExceptionInterface::class, $exception);
            self::assertSame(Event::class, $exception->getClass());
            self::assertSame('at', $exception->getProperty());
        }
    }

    public function testDatesRoundTripWithFractionalSecondsAndLowercaseDesignators(): void
    {
        $serializer = new Serializer([new JaneObjectNormalizer()], [new JsonEncoder()]);

        $event = $serializer->deserialize('{"name":"launch","at":"2024-01-01T10:00:00.123456+00:00"}', Event::class, 'json');
        self::assertSame('{"name":"launch","at":"2024-01-01T10:00:00.123456+00:00"}', $serializer->serialize($event, 'json'));

        $event = $serializer->deserialize('{"name":"launch","at":"2024-01-01t10:00:00z"}', Event::class, 'json');
        self::assertSame('{"name":"launch","at":"2024-01-01T10:00:00+00:00"}', $serializer->serialize($event, 'json'));
    }
}

final class SpyLocationNormalizer implements NormalizerInterface
{
    public function normalize(mixed $data, ?string $format = null, array $context = []): array
    {
        return ['city' => 'spied'];
    }

    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return $data instanceof Location;
    }

    public function getSupportedTypes(?string $format): array
    {
        return [Location::class => true];
    }
}
