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
class PartnerAttachmentWritableNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Jane\Generated\DigitalOcean\Model\PartnerAttachmentWritable::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Jane\Generated\DigitalOcean\Model\PartnerAttachmentWritable::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Jane\Generated\DigitalOcean\Model\PartnerAttachmentWritable();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Jane\Generated\DigitalOcean\Model\PartnerAttachmentWritable::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('name', $data)) {
            $object->name = $data['name'];
            unset($data['name']);
        }
        if (\array_key_exists('connection_bandwidth_in_mbps', $data)) {
            $object->connectionBandwidthInMbps = $data['connection_bandwidth_in_mbps'];
            unset($data['connection_bandwidth_in_mbps']);
        }
        if (\array_key_exists('region', $data)) {
            $object->region = $data['region'];
            unset($data['region']);
        }
        if (\array_key_exists('naas_provider', $data)) {
            $object->naasProvider = $data['naas_provider'];
            unset($data['naas_provider']);
        }
        if (\array_key_exists('vpc_ids', $data)) {
            $values = [];
            foreach ($data['vpc_ids'] as $value) {
                $values[] = $value;
            }
            $object->vpcIds = $values;
            unset($data['vpc_ids']);
        }
        if (\array_key_exists('parent_uuid', $data)) {
            $object->parentUuid = $data['parent_uuid'];
            unset($data['parent_uuid']);
        }
        if (\array_key_exists('bgp', $data)) {
            $object->bgp = $this->denormalizer->denormalize($data['bgp'], \Jane\Generated\DigitalOcean\Model\PartnerAttachmentWritableBgp::class, 'json', $context);
            unset($data['bgp']);
        }
        if (\array_key_exists('redundancy_zone', $data)) {
            $object->redundancyZone = $data['redundancy_zone'];
            unset($data['redundancy_zone']);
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
        if (!array_key_exists('name', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Jane\Generated\DigitalOcean\Model\PartnerAttachmentWritable::class, 'name');
        }
        $dataArray['name'] = $data->name;
        if (!array_key_exists('connectionBandwidthInMbps', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Jane\Generated\DigitalOcean\Model\PartnerAttachmentWritable::class, 'connectionBandwidthInMbps');
        }
        $dataArray['connection_bandwidth_in_mbps'] = $data->connectionBandwidthInMbps;
        if (!array_key_exists('region', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Jane\Generated\DigitalOcean\Model\PartnerAttachmentWritable::class, 'region');
        }
        $dataArray['region'] = $data->region;
        if (!array_key_exists('naasProvider', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Jane\Generated\DigitalOcean\Model\PartnerAttachmentWritable::class, 'naasProvider');
        }
        $dataArray['naas_provider'] = $data->naasProvider;
        if (!array_key_exists('vpcIds', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Jane\Generated\DigitalOcean\Model\PartnerAttachmentWritable::class, 'vpcIds');
        }
        $values = null;
        if (null !== $data->vpcIds) {
            $values = [];
            foreach ($data->vpcIds as $value) {
                $values[] = $value;
            }
        }
        $dataArray['vpc_ids'] = $values;
        if (array_key_exists('parentUuid', get_object_vars($data)) && null !== ($data->parentUuid ?? null)) {
            $dataArray['parent_uuid'] = $data->parentUuid;
        }
        if (array_key_exists('bgp', get_object_vars($data)) && null !== ($data->bgp ?? null)) {
            $normalized = $this->normalizer->normalize($data->bgp, 'json', $context);
            $dataArray['bgp'] = \is_iterable($normalized) ? new \Jane\Generated\DigitalOcean\Runtime\JsonObject($normalized) : $normalized;
        }
        if (array_key_exists('redundancyZone', get_object_vars($data)) && null !== ($data->redundancyZone ?? null)) {
            $dataArray['redundancy_zone'] = $data->redundancyZone;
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
        return [\Jane\Generated\DigitalOcean\Model\PartnerAttachmentWritable::class => false];
    }
}