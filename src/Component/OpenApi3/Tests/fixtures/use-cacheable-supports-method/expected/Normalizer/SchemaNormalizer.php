<?php

namespace Jane\Component\OpenApi3\Tests\Expected\UseCacheableSupportsMethod\Normalizer;

use Jane\Component\JsonSchemaRuntime\Reference;
use Jane\Component\OpenApi3\Tests\Expected\UseCacheableSupportsMethod\Runtime\Normalizer\CheckArray;
use Jane\Component\OpenApi3\Tests\Expected\UseCacheableSupportsMethod\Runtime\Normalizer\ValidatorTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;
use Symfony\Component\Serializer\Normalizer\CacheableSupportsMethodInterface;
class SchemaNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Jane\Component\OpenApi3\Tests\Expected\UseCacheableSupportsMethod\Model\Schema::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Jane\Component\OpenApi3\Tests\Expected\UseCacheableSupportsMethod\Model\Schema::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Jane\Component\OpenApi3\Tests\Expected\UseCacheableSupportsMethod\Model\Schema();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Jane\Component\OpenApi3\Tests\Expected\UseCacheableSupportsMethod\Model\Schema::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('floatProperty', $data) && \is_int($data['floatProperty'])) {
            $data['floatProperty'] = (float) $data['floatProperty'];
        }
        if (\array_key_exists('stringProperty', $data)) {
            $object->stringProperty = $data['stringProperty'];
            unset($data['stringProperty']);
        }
        if (\array_key_exists('dateProperty', $data)) {
            $date = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['dateProperty']);
            if (false === $date) {
                if (is_string($data['dateProperty']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['dateProperty'])) {
                    try {
                        $date = new \DateTime($data['dateProperty']);
                    } catch (\Exception) {
                        throw new \Jane\Component\OpenApi3\Tests\Expected\UseCacheableSupportsMethod\Runtime\Normalizer\InvalidDateException($data['dateProperty'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Jane\Component\OpenApi3\Tests\Expected\UseCacheableSupportsMethod\Runtime\Normalizer\InvalidDateException($data['dateProperty'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->dateProperty = $date;
            unset($data['dateProperty']);
        }
        if (\array_key_exists('integerProperty', $data)) {
            $object->integerProperty = $data['integerProperty'];
            unset($data['integerProperty']);
        }
        if (\array_key_exists('floatProperty', $data)) {
            $object->floatProperty = $data['floatProperty'];
            unset($data['floatProperty']);
        }
        if (\array_key_exists('arrayProperty', $data)) {
            $values = [];
            foreach ($data['arrayProperty'] as $value) {
                $values[] = $value;
            }
            $object->arrayProperty = $values;
            unset($data['arrayProperty']);
        }
        if (\array_key_exists('mapProperty', $data)) {
            $values_1 = new \Jane\Component\OpenApi3\Tests\Expected\UseCacheableSupportsMethod\Runtime\JsonObject();
            foreach ($data['mapProperty'] as $key => $value_1) {
                $values_1[$key] = $value_1;
            }
            $object->mapProperty = $values_1;
            unset($data['mapProperty']);
        }
        if (\array_key_exists('objectProperty', $data)) {
            $object->objectProperty = $this->denormalizer->denormalize($data['objectProperty'], \Jane\Component\OpenApi3\Tests\Expected\UseCacheableSupportsMethod\Model\SchemaObjectProperty::class, 'json', $context);
            unset($data['objectProperty']);
        }
        if (\array_key_exists('objectRefProperty', $data)) {
            $object->objectRefProperty = $this->denormalizer->denormalize($data['objectRefProperty'], \Jane\Component\OpenApi3\Tests\Expected\UseCacheableSupportsMethod\Model\Schema::class, 'json', $context);
            unset($data['objectRefProperty']);
        }
        foreach ($data as $key_1 => $value_2) {
            if (preg_match('/.*/', (string) $key_1)) {
                $object[$key_1] = $value_2;
            }
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('stringProperty', get_object_vars($data)) && null !== ($data->stringProperty ?? null)) {
            $dataArray['stringProperty'] = $data->stringProperty;
        }
        if (array_key_exists('dateProperty', get_object_vars($data)) && null !== ($data->dateProperty ?? null)) {
            $dataArray['dateProperty'] = $data->dateProperty->format('000000' === $data->dateProperty->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (array_key_exists('integerProperty', get_object_vars($data)) && null !== ($data->integerProperty ?? null)) {
            $dataArray['integerProperty'] = $data->integerProperty;
        }
        if (array_key_exists('floatProperty', get_object_vars($data)) && null !== ($data->floatProperty ?? null)) {
            $dataArray['floatProperty'] = $data->floatProperty;
        }
        if (array_key_exists('arrayProperty', get_object_vars($data)) && null !== ($data->arrayProperty ?? null)) {
            $values = [];
            foreach ($data->arrayProperty as $value) {
                $values[] = $value;
            }
            $dataArray['arrayProperty'] = $values;
        }
        if (array_key_exists('mapProperty', get_object_vars($data)) && null !== ($data->mapProperty ?? null)) {
            $values_1 = new \Jane\Component\OpenApi3\Tests\Expected\UseCacheableSupportsMethod\Runtime\JsonObject();
            foreach ($data->mapProperty as $key => $value_1) {
                $values_1[$key] = $value_1;
            }
            $dataArray['mapProperty'] = $values_1;
        }
        if (array_key_exists('objectProperty', get_object_vars($data)) && null !== ($data->objectProperty ?? null)) {
            $normalized = $this->normalizer->normalize($data->objectProperty, 'json', $context);
            $dataArray['objectProperty'] = \is_iterable($normalized) ? new \Jane\Component\OpenApi3\Tests\Expected\UseCacheableSupportsMethod\Runtime\JsonObject($normalized) : $normalized;
        }
        if (array_key_exists('objectRefProperty', get_object_vars($data)) && null !== ($data->objectRefProperty ?? null)) {
            $normalized_1 = $this->normalizer->normalize($data->objectRefProperty, 'json', $context);
            $dataArray['objectRefProperty'] = \is_iterable($normalized_1) ? new \Jane\Component\OpenApi3\Tests\Expected\UseCacheableSupportsMethod\Runtime\JsonObject($normalized_1) : $normalized_1;
        }
        foreach ($data->additionalPropertyEntries() as $key_1 => $value_2) {
            if (preg_match('/.*/', (string) $key_1)) {
                $dataArray[$key_1] = $value_2;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Jane\Component\OpenApi3\Tests\Expected\UseCacheableSupportsMethod\Model\Schema::class => true];
    }
    public function hasCacheableSupportsMethod(): bool
    {
        return true;
    }
}