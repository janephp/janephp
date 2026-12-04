<?php

declare(strict_types=1);

namespace Jane\Component\JsonSchemaRuntime\Normalizer;

use Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;

/**
 * Normalizes a free-form JSON object (a \stdClass, or a JsonObject which
 * extends it): the body of an operation whose schema is `type: object`
 * without a model, a `$ref` to such a schema, or a map.
 *
 * Each property goes through the serializer, so a model, a date or an enum
 * nested in it is normalized like anywhere else. A nested \stdClass, empty or
 * not, stays an object so that it encodes as a JSON object ('{}'), never as
 * an empty JSON array. normalize() itself returns an array, as every
 * normalizer of a generated library does (ADR 0001 and 0003): an empty body
 * is sent as '{}' by JsonPayload::encode().
 */
final class StdClassNormalizer implements NormalizerInterface, NormalizerAwareInterface
{
    use NormalizerAwareTrait;

    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return $data instanceof \stdClass;
    }

    /**
     * @return array<array-key, mixed>
     */
    public function normalize(mixed $data, ?string $format = null, array $context = []): array
    {
        if (!$data instanceof \stdClass) {
            throw new \InvalidArgumentException(\sprintf('%s only normalizes \stdClass objects, %s given.', self::class, get_debug_type($data)));
        }

        return $this->normalizeProperties($data, $format, $context);
    }

    public function getSupportedTypes(?string $format): array
    {
        return [\stdClass::class => true];
    }

    /**
     * @return array<array-key, mixed>
     */
    private function normalizeProperties(\stdClass $object, ?string $format, array $context): array
    {
        $values = [];

        foreach (get_object_vars($object) as $name => $value) {
            $values[$name] = $this->normalizeValue($value, $format, $context);
        }

        return $values;
    }

    private function normalizeValue(mixed $value, ?string $format, array $context): mixed
    {
        if (null === $value || \is_scalar($value)) {
            return $value;
        }

        if ($value instanceof \stdClass) {
            return (object) $this->normalizeProperties($value, $format, $context);
        }

        if (\is_array($value)) {
            return array_map(fn (mixed $item): mixed => $this->normalizeValue($item, $format, $context), $value);
        }

        return $this->normalizer->normalize($value, $format, $context);
    }
}
