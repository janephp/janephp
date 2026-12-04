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
class ResponseRegistryOptionsResponseOptionsSubscriptionTiersItemNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Jane\Generated\DigitalOcean\Model\ResponseRegistryOptionsResponseOptionsSubscriptionTiersItem::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Jane\Generated\DigitalOcean\Model\ResponseRegistryOptionsResponseOptionsSubscriptionTiersItem::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Jane\Generated\DigitalOcean\Model\ResponseRegistryOptionsResponseOptionsSubscriptionTiersItem();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('allow_storage_overage', $data) && \is_int($data['allow_storage_overage'])) {
            $data['allow_storage_overage'] = (bool) $data['allow_storage_overage'];
        }
        if (\array_key_exists('eligible', $data) && \is_int($data['eligible'])) {
            $data['eligible'] = (bool) $data['eligible'];
        }
        if (\array_key_exists('name', $data)) {
            $object->name = $data['name'];
            unset($data['name']);
        }
        if (\array_key_exists('slug', $data)) {
            $object->slug = $data['slug'];
            unset($data['slug']);
        }
        if (\array_key_exists('included_repositories', $data)) {
            $object->includedRepositories = $data['included_repositories'];
            unset($data['included_repositories']);
        }
        if (\array_key_exists('included_storage_bytes', $data)) {
            $object->includedStorageBytes = $data['included_storage_bytes'];
            unset($data['included_storage_bytes']);
        }
        if (\array_key_exists('allow_storage_overage', $data)) {
            $object->allowStorageOverage = $data['allow_storage_overage'];
            unset($data['allow_storage_overage']);
        }
        if (\array_key_exists('included_bandwidth_bytes', $data)) {
            $object->includedBandwidthBytes = $data['included_bandwidth_bytes'];
            unset($data['included_bandwidth_bytes']);
        }
        if (\array_key_exists('monthly_price_in_cents', $data)) {
            $object->monthlyPriceInCents = $data['monthly_price_in_cents'];
            unset($data['monthly_price_in_cents']);
        }
        if (\array_key_exists('storage_overage_price_in_cents', $data)) {
            $object->storageOveragePriceInCents = $data['storage_overage_price_in_cents'];
            unset($data['storage_overage_price_in_cents']);
        }
        if (\array_key_exists('eligible', $data)) {
            $object->eligible = $data['eligible'];
            unset($data['eligible']);
        }
        if (\array_key_exists('eligibility_reasons', $data)) {
            $values = [];
            foreach ($data['eligibility_reasons'] as $value) {
                $values[] = $value;
            }
            $object->eligibilityReasons = $values;
            unset($data['eligibility_reasons']);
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
        if (array_key_exists('name', get_object_vars($data)) && null !== ($data->name ?? null)) {
            $dataArray['name'] = $data->name;
        }
        if (array_key_exists('slug', get_object_vars($data)) && null !== ($data->slug ?? null)) {
            $dataArray['slug'] = $data->slug;
        }
        if (array_key_exists('includedRepositories', get_object_vars($data)) && null !== ($data->includedRepositories ?? null)) {
            $dataArray['included_repositories'] = $data->includedRepositories;
        }
        if (array_key_exists('includedStorageBytes', get_object_vars($data)) && null !== ($data->includedStorageBytes ?? null)) {
            $dataArray['included_storage_bytes'] = $data->includedStorageBytes;
        }
        if (array_key_exists('allowStorageOverage', get_object_vars($data)) && null !== ($data->allowStorageOverage ?? null)) {
            $dataArray['allow_storage_overage'] = $data->allowStorageOverage;
        }
        if (array_key_exists('includedBandwidthBytes', get_object_vars($data)) && null !== ($data->includedBandwidthBytes ?? null)) {
            $dataArray['included_bandwidth_bytes'] = $data->includedBandwidthBytes;
        }
        if (array_key_exists('monthlyPriceInCents', get_object_vars($data)) && null !== ($data->monthlyPriceInCents ?? null)) {
            $dataArray['monthly_price_in_cents'] = $data->monthlyPriceInCents;
        }
        if (array_key_exists('storageOveragePriceInCents', get_object_vars($data)) && null !== ($data->storageOveragePriceInCents ?? null)) {
            $dataArray['storage_overage_price_in_cents'] = $data->storageOveragePriceInCents;
        }
        if (array_key_exists('eligible', get_object_vars($data)) && null !== ($data->eligible ?? null)) {
            $dataArray['eligible'] = $data->eligible;
        }
        if (array_key_exists('eligibilityReasons', get_object_vars($data)) && null !== ($data->eligibilityReasons ?? null)) {
            $values = [];
            foreach ($data->eligibilityReasons as $value) {
                $values[] = $value;
            }
            $dataArray['eligibility_reasons'] = $values;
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
        return [\Jane\Generated\DigitalOcean\Model\ResponseRegistryOptionsResponseOptionsSubscriptionTiersItem::class => false];
    }
}