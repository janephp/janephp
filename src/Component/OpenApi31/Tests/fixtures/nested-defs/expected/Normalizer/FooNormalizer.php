<?php

namespace Jane\Component\OpenApi31\Tests\NestedDefsExpected\Normalizer;

use Jane\Component\JsonSchemaRuntime\Reference;
use Jane\Component\OpenApi31\Tests\NestedDefsExpected\Runtime\Normalizer\CheckArray;
use Jane\Component\OpenApi31\Tests\NestedDefsExpected\Runtime\Normalizer\ValidatorTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;
class FooNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Jane\Component\OpenApi31\Tests\NestedDefsExpected\Model\Foo::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Jane\Component\OpenApi31\Tests\NestedDefsExpected\Model\Foo::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Jane\Component\OpenApi31\Tests\NestedDefsExpected\Model\Foo();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Jane\Component\OpenApi31\Tests\NestedDefsExpected\Model\Foo::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('bar', $data)) {
            $object->bar = $this->denormalizer->denormalize($data['bar'], \Jane\Component\OpenApi31\Tests\NestedDefsExpected\Model\Bar::class, 'json', $context);
            unset($data['bar']);
        }
        if (\array_key_exists('bars', $data)) {
            $values = [];
            foreach ($data['bars'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \Jane\Component\OpenApi31\Tests\NestedDefsExpected\Model\Bar::class, 'json', $context);
            }
            $object->bars = $values;
            unset($data['bars']);
        }
        if (\array_key_exists('localPet', $data)) {
            $object->localPet = $this->denormalizer->denormalize($data['localPet'], \Jane\Component\OpenApi31\Tests\NestedDefsExpected\Model\Pet2::class, 'json', $context);
            unset($data['localPet']);
        }
        foreach ($data as $key => $value_1) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value_1;
            }
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('bar', get_object_vars($data)) && null !== ($data->bar ?? null)) {
            $normalized = $this->normalizer->normalize($data->bar, 'json', $context);
            $dataArray['bar'] = \is_iterable($normalized) ? new \Jane\Component\OpenApi31\Tests\NestedDefsExpected\Runtime\JsonObject($normalized) : $normalized;
        }
        if (array_key_exists('bars', get_object_vars($data)) && null !== ($data->bars ?? null)) {
            $values = [];
            foreach ($data->bars as $value) {
                $normalized_1 = $value === null ? null : $this->normalizer->normalize($value, 'json', $context);
                $values[] = \is_iterable($normalized_1) ? new \Jane\Component\OpenApi31\Tests\NestedDefsExpected\Runtime\JsonObject($normalized_1) : $normalized_1;
            }
            $dataArray['bars'] = $values;
        }
        if (array_key_exists('localPet', get_object_vars($data)) && null !== ($data->localPet ?? null)) {
            $normalized_2 = $this->normalizer->normalize($data->localPet, 'json', $context);
            $dataArray['localPet'] = \is_iterable($normalized_2) ? new \Jane\Component\OpenApi31\Tests\NestedDefsExpected\Runtime\JsonObject($normalized_2) : $normalized_2;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value_1) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_1;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Jane\Component\OpenApi31\Tests\NestedDefsExpected\Model\Foo::class => false];
    }
}