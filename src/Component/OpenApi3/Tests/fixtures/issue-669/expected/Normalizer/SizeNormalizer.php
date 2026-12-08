<?php

namespace Jane\Generated\DigitalOcean\Normalizer;

use Jane\Component\JsonSchemaRuntime\Reference;
use Jane\Generated\DigitalOcean\Runtime\Normalizer\CheckArray;
use Jane\Generated\DigitalOcean\Runtime\Normalizer\ValidatorTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;
class SizeNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Jane\Generated\DigitalOcean\Model\Size::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Jane\Generated\DigitalOcean\Model\Size::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Jane\Generated\DigitalOcean\Model\Size();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Jane\Generated\DigitalOcean\Model\Size::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('transfer', $data) && \is_int($data['transfer'])) {
            $data['transfer'] = (float) $data['transfer'];
        }
        if (\array_key_exists('price_monthly', $data) && \is_int($data['price_monthly'])) {
            $data['price_monthly'] = (float) $data['price_monthly'];
        }
        if (\array_key_exists('price_hourly', $data) && \is_int($data['price_hourly'])) {
            $data['price_hourly'] = (float) $data['price_hourly'];
        }
        if (\array_key_exists('available', $data) && \is_int($data['available'])) {
            $data['available'] = (bool) $data['available'];
        }
        if (\array_key_exists('slug', $data)) {
            $object->slug = $data['slug'];
            unset($data['slug']);
        }
        if (\array_key_exists('memory', $data)) {
            $object->memory = $data['memory'];
            unset($data['memory']);
        }
        if (\array_key_exists('vcpus', $data)) {
            $object->vcpus = $data['vcpus'];
            unset($data['vcpus']);
        }
        if (\array_key_exists('disk', $data)) {
            $object->disk = $data['disk'];
            unset($data['disk']);
        }
        if (\array_key_exists('transfer', $data)) {
            $object->transfer = $data['transfer'];
            unset($data['transfer']);
        }
        if (\array_key_exists('price_monthly', $data)) {
            $object->priceMonthly = $data['price_monthly'];
            unset($data['price_monthly']);
        }
        if (\array_key_exists('price_hourly', $data)) {
            $object->priceHourly = $data['price_hourly'];
            unset($data['price_hourly']);
        }
        if (\array_key_exists('regions', $data)) {
            $values = [];
            foreach ($data['regions'] as $value) {
                $values[] = $value;
            }
            $object->regions = $values;
            unset($data['regions']);
        }
        if (\array_key_exists('available', $data)) {
            $object->available = $data['available'];
            unset($data['available']);
        }
        if (\array_key_exists('description', $data)) {
            $object->description = $data['description'];
            unset($data['description']);
        }
        if (\array_key_exists('disk_info', $data)) {
            $values_1 = [];
            foreach ($data['disk_info'] as $value_1) {
                $values_1[] = $this->denormalizer->denormalize($value_1, \Jane\Generated\DigitalOcean\Model\DiskInfo::class, 'json', $context);
            }
            $object->diskInfo = $values_1;
            unset($data['disk_info']);
        }
        if (\array_key_exists('gpu_info', $data)) {
            $object->gpuInfo = $this->denormalizer->denormalize($data['gpu_info'], \Jane\Generated\DigitalOcean\Model\GpuInfo::class, 'json', $context);
            unset($data['gpu_info']);
        }
        foreach ($data as $key => $value_2) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value_2;
            }
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (!array_key_exists('slug', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Jane\Generated\DigitalOcean\Model\Size::class, 'slug');
        }
        $dataArray['slug'] = $data->slug;
        if (!array_key_exists('memory', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Jane\Generated\DigitalOcean\Model\Size::class, 'memory');
        }
        $dataArray['memory'] = $data->memory;
        if (!array_key_exists('vcpus', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Jane\Generated\DigitalOcean\Model\Size::class, 'vcpus');
        }
        $dataArray['vcpus'] = $data->vcpus;
        if (!array_key_exists('disk', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Jane\Generated\DigitalOcean\Model\Size::class, 'disk');
        }
        $dataArray['disk'] = $data->disk;
        if (!array_key_exists('transfer', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Jane\Generated\DigitalOcean\Model\Size::class, 'transfer');
        }
        $dataArray['transfer'] = $data->transfer;
        if (!array_key_exists('priceMonthly', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Jane\Generated\DigitalOcean\Model\Size::class, 'priceMonthly');
        }
        $dataArray['price_monthly'] = $data->priceMonthly;
        if (!array_key_exists('priceHourly', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Jane\Generated\DigitalOcean\Model\Size::class, 'priceHourly');
        }
        $dataArray['price_hourly'] = $data->priceHourly;
        if (!array_key_exists('regions', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Jane\Generated\DigitalOcean\Model\Size::class, 'regions');
        }
        $values = null;
        if (null !== $data->regions) {
            $values = [];
            foreach ($data->regions as $value) {
                $values[] = $value;
            }
        }
        $dataArray['regions'] = $values;
        if (!array_key_exists('available', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Jane\Generated\DigitalOcean\Model\Size::class, 'available');
        }
        $dataArray['available'] = $data->available;
        if (!array_key_exists('description', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Jane\Generated\DigitalOcean\Model\Size::class, 'description');
        }
        $dataArray['description'] = $data->description;
        if (array_key_exists('diskInfo', get_object_vars($data)) && null !== ($data->diskInfo ?? null)) {
            $values_1 = [];
            foreach ($data->diskInfo as $value_1) {
                $normalized = $value_1 === null ? null : $this->normalizer->normalize($value_1, 'json', $context);
                $values_1[] = \is_iterable($normalized) ? new \Jane\Generated\DigitalOcean\Runtime\JsonObject($normalized) : $normalized;
            }
            $dataArray['disk_info'] = $values_1;
        }
        if (array_key_exists('gpuInfo', get_object_vars($data)) && null !== ($data->gpuInfo ?? null)) {
            $normalized_1 = $this->normalizer->normalize($data->gpuInfo, 'json', $context);
            $dataArray['gpu_info'] = \is_iterable($normalized_1) ? new \Jane\Generated\DigitalOcean\Runtime\JsonObject($normalized_1) : $normalized_1;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value_2) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_2;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Jane\Generated\DigitalOcean\Model\Size::class => false];
    }
}