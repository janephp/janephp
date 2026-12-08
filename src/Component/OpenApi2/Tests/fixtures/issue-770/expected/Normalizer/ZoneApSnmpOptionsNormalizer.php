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
class ZoneApSnmpOptionsNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Jane\Component\OpenApi3\Tests\Expected\Issue770\Model\ZoneApSnmpOptions::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Jane\Component\OpenApi3\Tests\Expected\Issue770\Model\ZoneApSnmpOptions::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Jane\Component\OpenApi3\Tests\Expected\Issue770\Model\ZoneApSnmpOptions();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Jane\Component\OpenApi3\Tests\Expected\Issue770\Model\ZoneApSnmpOptions::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('apSnmpEnabled', $data) && \is_int($data['apSnmpEnabled'])) {
            $data['apSnmpEnabled'] = (bool) $data['apSnmpEnabled'];
        }
        if (\array_key_exists('apSnmpEnabled', $data)) {
            $object->apSnmpEnabled = $data['apSnmpEnabled'];
        }
        if (\array_key_exists('snmpConfigType', $data)) {
            $object->snmpConfigType = $data['snmpConfigType'];
        }
        if (\array_key_exists('apSnmpAgentProfileId', $data)) {
            $object->apSnmpAgentProfileId = $data['apSnmpAgentProfileId'];
        }
        if (\array_key_exists('snmpV2Agent', $data)) {
            $values = [];
            foreach ($data['snmpV2Agent'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \Jane\Component\OpenApi3\Tests\Expected\Issue770\Model\CommonSnmpCommunity::class, 'json', $context);
            }
            $object->snmpV2Agent = $values;
        }
        if (\array_key_exists('snmpV3Agent', $data)) {
            $values_1 = [];
            foreach ($data['snmpV3Agent'] as $value_1) {
                $values_1[] = $this->denormalizer->denormalize($value_1, \Jane\Component\OpenApi3\Tests\Expected\Issue770\Model\ZoneSnmpUser::class, 'json', $context);
            }
            $object->snmpV3Agent = $values_1;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('apSnmpEnabled', get_object_vars($data)) && null !== ($data->apSnmpEnabled ?? null)) {
            $dataArray['apSnmpEnabled'] = $data->apSnmpEnabled;
        }
        if (array_key_exists('snmpConfigType', get_object_vars($data)) && null !== ($data->snmpConfigType ?? null) && $data->snmpConfigType !== 'CUSTOM') {
            $dataArray['snmpConfigType'] = $data->snmpConfigType;
        }
        if (array_key_exists('apSnmpAgentProfileId', get_object_vars($data)) && null !== ($data->apSnmpAgentProfileId ?? null)) {
            $dataArray['apSnmpAgentProfileId'] = $data->apSnmpAgentProfileId;
        }
        if (array_key_exists('snmpV2Agent', get_object_vars($data)) && null !== ($data->snmpV2Agent ?? null)) {
            $values = [];
            foreach ($data->snmpV2Agent as $value) {
                $normalized = $value === null ? null : $this->normalizer->normalize($value, 'json', $context);
                $values[] = \is_iterable($normalized) ? new \Jane\Component\OpenApi3\Tests\Expected\Issue770\Runtime\JsonObject($normalized) : $normalized;
            }
            $dataArray['snmpV2Agent'] = $values;
        }
        if (array_key_exists('snmpV3Agent', get_object_vars($data)) && null !== ($data->snmpV3Agent ?? null)) {
            $values_1 = [];
            foreach ($data->snmpV3Agent as $value_1) {
                $normalized_1 = $value_1 === null ? null : $this->normalizer->normalize($value_1, 'json', $context);
                $values_1[] = \is_iterable($normalized_1) ? new \Jane\Component\OpenApi3\Tests\Expected\Issue770\Runtime\JsonObject($normalized_1) : $normalized_1;
            }
            $dataArray['snmpV3Agent'] = $values_1;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Jane\Component\OpenApi3\Tests\Expected\Issue770\Model\ZoneApSnmpOptions::class => false];
    }
}