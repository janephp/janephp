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
class AddonsDimensionWithPriceNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Jane\Generated\DigitalOcean\Model\AddonsDimensionWithPrice::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Jane\Generated\DigitalOcean\Model\AddonsDimensionWithPrice::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Jane\Generated\DigitalOcean\Model\AddonsDimensionWithPrice();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Jane\Generated\DigitalOcean\Model\AddonsDimensionWithPrice::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('id', $data)) {
            $object->id = $data['id'];
            unset($data['id']);
        }
        if (\array_key_exists('sku', $data)) {
            $object->sku = $data['sku'];
            unset($data['sku']);
        }
        if (\array_key_exists('slug', $data)) {
            $object->slug = $data['slug'];
            unset($data['slug']);
        }
        if (\array_key_exists('display_name', $data)) {
            $object->displayName = $data['display_name'];
            unset($data['display_name']);
        }
        if (\array_key_exists('feature_name', $data)) {
            $object->featureName = $data['feature_name'];
            unset($data['feature_name']);
        }
        if (\array_key_exists('volumes', $data)) {
            $values = [];
            foreach ($data['volumes'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \Jane\Generated\DigitalOcean\Model\AddonsDimensionVolumeWithPrice::class, 'json', $context);
            }
            $object->volumes = $values;
            unset($data['volumes']);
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
        if (!array_key_exists('id', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Jane\Generated\DigitalOcean\Model\AddonsDimensionWithPrice::class, 'id');
        }
        $dataArray['id'] = $data->id;
        if (!array_key_exists('sku', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Jane\Generated\DigitalOcean\Model\AddonsDimensionWithPrice::class, 'sku');
        }
        $dataArray['sku'] = $data->sku;
        if (!array_key_exists('slug', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Jane\Generated\DigitalOcean\Model\AddonsDimensionWithPrice::class, 'slug');
        }
        $dataArray['slug'] = $data->slug;
        if (!array_key_exists('displayName', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Jane\Generated\DigitalOcean\Model\AddonsDimensionWithPrice::class, 'displayName');
        }
        $dataArray['display_name'] = $data->displayName;
        if (!array_key_exists('featureName', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Jane\Generated\DigitalOcean\Model\AddonsDimensionWithPrice::class, 'featureName');
        }
        $dataArray['feature_name'] = $data->featureName;
        if (!array_key_exists('volumes', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Jane\Generated\DigitalOcean\Model\AddonsDimensionWithPrice::class, 'volumes');
        }
        $values = null;
        if (null !== $data->volumes) {
            $values = [];
            foreach ($data->volumes as $value) {
                $normalized = $value === null ? null : $this->normalizer->normalize($value, 'json', $context);
                $values[] = \is_iterable($normalized) ? new \Jane\Generated\DigitalOcean\Runtime\JsonObject($normalized) : $normalized;
            }
        }
        $dataArray['volumes'] = $values;
        foreach ($data->additionalPropertyEntries() as $key => $value_1) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_1;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Jane\Generated\DigitalOcean\Model\AddonsDimensionWithPrice::class => false];
    }
}