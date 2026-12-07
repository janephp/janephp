<?php

namespace Jane\Component\OpenApi3\Tests\Expected\Issue770\Normalizer;

use Jane\Component\JsonSchemaRuntime\Reference;
use Jane\Component\OpenApi3\Tests\Expected\Issue770\Runtime\Normalizer\CheckArray;
use Jane\Component\OpenApi3\Tests\Expected\Issue770\Runtime\Normalizer\ValidatorTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;
class CommonDhcpSiteConfigListRefNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Jane\Component\OpenApi3\Tests\Expected\Issue770\Model\CommonDhcpSiteConfigListRef::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Jane\Component\OpenApi3\Tests\Expected\Issue770\Model\CommonDhcpSiteConfigListRef::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Jane\Component\OpenApi3\Tests\Expected\Issue770\Model\CommonDhcpSiteConfigListRef();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Jane\Component\OpenApi3\Tests\Expected\Issue770\Model\CommonDhcpSiteConfigListRef::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('siteEnabled', $data) && \is_int($data['siteEnabled'])) {
            $data['siteEnabled'] = (bool) $data['siteEnabled'];
        }
        if (\array_key_exists('portSelectionEnabled', $data) && \is_int($data['portSelectionEnabled'])) {
            $data['portSelectionEnabled'] = (bool) $data['portSelectionEnabled'];
        }
        if (\array_key_exists('dwpdEnabled', $data) && \is_int($data['dwpdEnabled'])) {
            $data['dwpdEnabled'] = (bool) $data['dwpdEnabled'];
        }
        if (\array_key_exists('manualSelect', $data) && \is_int($data['manualSelect'])) {
            $data['manualSelect'] = (bool) $data['manualSelect'];
        }
        if (\array_key_exists('zoneName', $data)) {
            $object->zoneName = $data['zoneName'];
        }
        if (\array_key_exists('zoneId', $data)) {
            $object->zoneId = $data['zoneId'];
        }
        if (\array_key_exists('siteEnabled', $data)) {
            $object->siteEnabled = $data['siteEnabled'];
        }
        if (\array_key_exists('portSelectionEnabled', $data)) {
            $object->portSelectionEnabled = $data['portSelectionEnabled'];
        }
        if (\array_key_exists('dwpdEnabled', $data)) {
            $object->dwpdEnabled = $data['dwpdEnabled'];
        }
        if (\array_key_exists('manualSelect', $data)) {
            $object->manualSelect = $data['manualSelect'];
        }
        if (\array_key_exists('siteMode', $data)) {
            $object->siteMode = $data['siteMode'];
        }
        if (\array_key_exists('eth0ProfileId', $data)) {
            $object->eth0ProfileId = $data['eth0ProfileId'];
        }
        if (\array_key_exists('eth1ProfileId', $data)) {
            $object->eth1ProfileId = $data['eth1ProfileId'];
        }
        if (\array_key_exists('siteAps', $data)) {
            $values = [];
            foreach ($data['siteAps'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \Jane\Component\OpenApi3\Tests\Expected\Issue770\Model\CommonDhcpSiteConfigListRefSiteApsItem::class, 'json', $context);
            }
            $object->siteAps = $values;
        }
        if (\array_key_exists('siteProfiles', $data)) {
            $values_1 = [];
            foreach ($data['siteProfiles'] as $value_1) {
                $values_1[] = $this->denormalizer->denormalize($value_1, \Jane\Component\OpenApi3\Tests\Expected\Issue770\Model\CommonDhcpProfileRef::class, 'json', $context);
            }
            $object->siteProfiles = $values_1;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('zoneName', get_object_vars($data)) && null !== ($data->zoneName ?? null)) {
            $dataArray['zoneName'] = $data->zoneName;
        }
        if (array_key_exists('zoneId', get_object_vars($data)) && null !== ($data->zoneId ?? null)) {
            $dataArray['zoneId'] = $data->zoneId;
        }
        if (array_key_exists('siteEnabled', get_object_vars($data)) && null !== ($data->siteEnabled ?? null)) {
            $dataArray['siteEnabled'] = $data->siteEnabled;
        }
        if (array_key_exists('portSelectionEnabled', get_object_vars($data)) && null !== ($data->portSelectionEnabled ?? null)) {
            $dataArray['portSelectionEnabled'] = $data->portSelectionEnabled;
        }
        if (array_key_exists('dwpdEnabled', get_object_vars($data)) && null !== ($data->dwpdEnabled ?? null)) {
            $dataArray['dwpdEnabled'] = $data->dwpdEnabled;
        }
        if (array_key_exists('manualSelect', get_object_vars($data)) && null !== ($data->manualSelect ?? null)) {
            $dataArray['manualSelect'] = $data->manualSelect;
        }
        if (array_key_exists('siteMode', get_object_vars($data)) && null !== ($data->siteMode ?? null)) {
            $dataArray['siteMode'] = $data->siteMode;
        }
        if (array_key_exists('eth0ProfileId', get_object_vars($data)) && null !== ($data->eth0ProfileId ?? null)) {
            $dataArray['eth0ProfileId'] = $data->eth0ProfileId;
        }
        if (array_key_exists('eth1ProfileId', get_object_vars($data)) && null !== ($data->eth1ProfileId ?? null)) {
            $dataArray['eth1ProfileId'] = $data->eth1ProfileId;
        }
        if (array_key_exists('siteAps', get_object_vars($data)) && null !== ($data->siteAps ?? null)) {
            $values = [];
            foreach ($data->siteAps as $value) {
                $normalized = $value === null ? null : $this->normalizer->normalize($value, 'json', $context);
                $values[] = \is_iterable($normalized) ? new \Jane\Component\OpenApi3\Tests\Expected\Issue770\Runtime\JsonObject($normalized) : $normalized;
            }
            $dataArray['siteAps'] = $values;
        }
        if (array_key_exists('siteProfiles', get_object_vars($data)) && null !== ($data->siteProfiles ?? null)) {
            $values_1 = [];
            foreach ($data->siteProfiles as $value_1) {
                $normalized_1 = $value_1 === null ? null : $this->normalizer->normalize($value_1, 'json', $context);
                $values_1[] = \is_iterable($normalized_1) ? new \Jane\Component\OpenApi3\Tests\Expected\Issue770\Runtime\JsonObject($normalized_1) : $normalized_1;
            }
            $dataArray['siteProfiles'] = $values_1;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Jane\Component\OpenApi3\Tests\Expected\Issue770\Model\CommonDhcpSiteConfigListRef::class => false];
    }
}