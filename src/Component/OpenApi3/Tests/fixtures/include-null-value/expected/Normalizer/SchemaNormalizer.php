<?php

namespace Jane\Component\OpenApi3\Tests\Expected\IncludeNullValue\Normalizer;

use Jane\Component\JsonSchemaRuntime\Reference;
use Jane\Component\OpenApi3\Tests\Expected\IncludeNullValue\Runtime\Normalizer\CheckArray;
use Jane\Component\OpenApi3\Tests\Expected\IncludeNullValue\Runtime\Normalizer\ValidatorTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;
class SchemaNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Jane\Component\OpenApi3\Tests\Expected\IncludeNullValue\Model\Schema::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Jane\Component\OpenApi3\Tests\Expected\IncludeNullValue\Model\Schema::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Jane\Component\OpenApi3\Tests\Expected\IncludeNullValue\Model\Schema();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Jane\Component\OpenApi3\Tests\Expected\IncludeNullValue\Model\Schema::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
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
        if (\array_key_exists('attribute1', $data)) {
            $object->attribute1 = $data['attribute1'];
            unset($data['attribute1']);
        }
        if (\array_key_exists('attribute2', $data) && $data['attribute2'] !== null) {
            $object->attribute2 = $data['attribute2'];
            unset($data['attribute2']);
        }
        elseif (\array_key_exists('attribute2', $data)) {
            $object->attribute2 = null;
            unset($data['attribute2']);
        }
        if (\array_key_exists('attribute3', $data)) {
            $object->attribute3 = $data['attribute3'];
            unset($data['attribute3']);
        }
        if (\array_key_exists('attribute4', $data) && $data['attribute4'] !== null) {
            $object->attribute4 = $data['attribute4'];
            unset($data['attribute4']);
        }
        elseif (\array_key_exists('attribute4', $data)) {
            $object->attribute4 = null;
            unset($data['attribute4']);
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
                        throw new \Jane\Component\OpenApi3\Tests\Expected\IncludeNullValue\Runtime\Normalizer\InvalidDateException($data['dateProperty'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Jane\Component\OpenApi3\Tests\Expected\IncludeNullValue\Runtime\Normalizer\InvalidDateException($data['dateProperty'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->dateProperty = $date;
            unset($data['dateProperty']);
        }
        if (\array_key_exists('dateNullableProperty', $data) && $data['dateNullableProperty'] !== null) {
            $date_1 = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['dateNullableProperty']);
            if (false === $date_1) {
                if (is_string($data['dateNullableProperty']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['dateNullableProperty'])) {
                    try {
                        $date_1 = new \DateTime($data['dateNullableProperty']);
                    } catch (\Exception) {
                        throw new \Jane\Component\OpenApi3\Tests\Expected\IncludeNullValue\Runtime\Normalizer\InvalidDateException($data['dateNullableProperty'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Jane\Component\OpenApi3\Tests\Expected\IncludeNullValue\Runtime\Normalizer\InvalidDateException($data['dateNullableProperty'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->dateNullableProperty = $date_1;
            unset($data['dateNullableProperty']);
        }
        elseif (\array_key_exists('dateNullableProperty', $data)) {
            $object->dateNullableProperty = null;
            unset($data['dateNullableProperty']);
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
            $values_1 = new \Jane\Component\OpenApi3\Tests\Expected\IncludeNullValue\Runtime\JsonObject();
            foreach ($data['mapProperty'] as $key => $value_1) {
                $values_1[$key] = $value_1;
            }
            $object->mapProperty = $values_1;
            unset($data['mapProperty']);
        }
        if (\array_key_exists('objectProperty', $data)) {
            $object->objectProperty = $this->denormalizer->denormalize($data['objectProperty'], \Jane\Component\OpenApi3\Tests\Expected\IncludeNullValue\Model\SchemaObjectProperty::class, 'json', $context);
            unset($data['objectProperty']);
        }
        if (\array_key_exists('objectRefProperty', $data)) {
            $object->objectRefProperty = $this->denormalizer->denormalize($data['objectRefProperty'], \Jane\Component\OpenApi3\Tests\Expected\IncludeNullValue\Model\Schema::class, 'json', $context);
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
        if (!array_key_exists('attribute1', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Jane\Component\OpenApi3\Tests\Expected\IncludeNullValue\Model\Schema::class, 'attribute1');
        }
        $dataArray['attribute1'] = $data->attribute1;
        if (!array_key_exists('attribute2', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Jane\Component\OpenApi3\Tests\Expected\IncludeNullValue\Model\Schema::class, 'attribute2');
        }
        $dataArray['attribute2'] = $data->attribute2;
        if (array_key_exists('attribute3', get_object_vars($data))) {
            $dataArray['attribute3'] = $data->attribute3;
        }
        if (array_key_exists('attribute4', get_object_vars($data))) {
            $dataArray['attribute4'] = $data->attribute4;
        }
        if (array_key_exists('stringProperty', get_object_vars($data))) {
            $dataArray['stringProperty'] = $data->stringProperty;
        }
        if (array_key_exists('dateProperty', get_object_vars($data))) {
            $dataArray['dateProperty'] = $data->dateProperty->format('000000' === $data->dateProperty->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (array_key_exists('dateNullableProperty', get_object_vars($data))) {
            $dataArray['dateNullableProperty'] = $data->dateNullableProperty?->format('000000' === $data->dateNullableProperty?->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (array_key_exists('integerProperty', get_object_vars($data))) {
            $dataArray['integerProperty'] = $data->integerProperty;
        }
        if (array_key_exists('floatProperty', get_object_vars($data))) {
            $dataArray['floatProperty'] = $data->floatProperty;
        }
        if (array_key_exists('arrayProperty', get_object_vars($data))) {
            $values = null;
            if (null !== $data->arrayProperty) {
                $values = [];
                foreach ($data->arrayProperty as $value) {
                    $values[] = $value;
                }
            }
            $dataArray['arrayProperty'] = $values;
        }
        if (array_key_exists('mapProperty', get_object_vars($data))) {
            $values_1 = null;
            if (null !== $data->mapProperty) {
                $values_1 = new \Jane\Component\OpenApi3\Tests\Expected\IncludeNullValue\Runtime\JsonObject();
                foreach ($data->mapProperty as $key => $value_1) {
                    $values_1[$key] = $value_1;
                }
            }
            $dataArray['mapProperty'] = $values_1;
        }
        if (array_key_exists('objectProperty', get_object_vars($data))) {
            $normalized = $data->objectProperty === null ? null : $this->normalizer->normalize($data->objectProperty, 'json', $context);
            $dataArray['objectProperty'] = \is_iterable($normalized) ? new \Jane\Component\OpenApi3\Tests\Expected\IncludeNullValue\Runtime\JsonObject($normalized) : $normalized;
        }
        if (array_key_exists('objectRefProperty', get_object_vars($data))) {
            $normalized_1 = $data->objectRefProperty === null ? null : $this->normalizer->normalize($data->objectRefProperty, 'json', $context);
            $dataArray['objectRefProperty'] = \is_iterable($normalized_1) ? new \Jane\Component\OpenApi3\Tests\Expected\IncludeNullValue\Runtime\JsonObject($normalized_1) : $normalized_1;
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
        return [\Jane\Component\OpenApi3\Tests\Expected\IncludeNullValue\Model\Schema::class => false];
    }
}