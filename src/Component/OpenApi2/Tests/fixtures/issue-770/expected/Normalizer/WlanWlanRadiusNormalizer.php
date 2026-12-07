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
class WlanWlanRadiusNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Jane\Component\OpenApi3\Tests\Expected\Issue770\Model\WlanWlanRadius::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Jane\Component\OpenApi3\Tests\Expected\Issue770\Model\WlanWlanRadius::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Jane\Component\OpenApi3\Tests\Expected\Issue770\Model\WlanWlanRadius();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Jane\Component\OpenApi3\Tests\Expected\Issue770\Model\WlanWlanRadius::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('singleSessionIdAcctEnabled', $data) && \is_int($data['singleSessionIdAcctEnabled'])) {
            $data['singleSessionIdAcctEnabled'] = (bool) $data['singleSessionIdAcctEnabled'];
        }
        if (\array_key_exists('nasIdType', $data)) {
            $object->nasIdType = $data['nasIdType'];
        }
        if (\array_key_exists('customizedNasId', $data)) {
            $object->customizedNasId = $data['customizedNasId'];
        }
        if (\array_key_exists('nasRequestTimeoutSec', $data)) {
            $object->nasRequestTimeoutSec = $data['nasRequestTimeoutSec'];
        }
        if (\array_key_exists('nasMaxRetry', $data)) {
            $object->nasMaxRetry = $data['nasMaxRetry'];
        }
        if (\array_key_exists('nasReconnectPrimaryMin', $data)) {
            $object->nasReconnectPrimaryMin = $data['nasReconnectPrimaryMin'];
        }
        if (\array_key_exists('calledStaIdType', $data)) {
            $object->calledStaIdType = $data['calledStaIdType'];
        }
        if (\array_key_exists('nasIpType', $data)) {
            $object->nasIpType = $data['nasIpType'];
        }
        if (\array_key_exists('nasIpUserDefined', $data)) {
            $object->nasIpUserDefined = $data['nasIpUserDefined'];
        }
        if (\array_key_exists('singleSessionIdAcctEnabled', $data)) {
            $object->singleSessionIdAcctEnabled = $data['singleSessionIdAcctEnabled'];
        }
        if (\array_key_exists('vendorSpecificAttributeProfileId', $data)) {
            $object->vendorSpecificAttributeProfileId = $data['vendorSpecificAttributeProfileId'];
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('nasIdType', get_object_vars($data)) && null !== ($data->nasIdType ?? null) && $data->nasIdType !== 'WLAN_BSSID') {
            $dataArray['nasIdType'] = $data->nasIdType;
        }
        if (array_key_exists('customizedNasId', get_object_vars($data)) && null !== ($data->customizedNasId ?? null)) {
            $dataArray['customizedNasId'] = $data->customizedNasId;
        }
        if (array_key_exists('nasRequestTimeoutSec', get_object_vars($data)) && null !== ($data->nasRequestTimeoutSec ?? null) && $data->nasRequestTimeoutSec !== 3) {
            $dataArray['nasRequestTimeoutSec'] = $data->nasRequestTimeoutSec;
        }
        if (array_key_exists('nasMaxRetry', get_object_vars($data)) && null !== ($data->nasMaxRetry ?? null) && $data->nasMaxRetry !== 2) {
            $dataArray['nasMaxRetry'] = $data->nasMaxRetry;
        }
        if (array_key_exists('nasReconnectPrimaryMin', get_object_vars($data)) && null !== ($data->nasReconnectPrimaryMin ?? null) && $data->nasReconnectPrimaryMin !== 5) {
            $dataArray['nasReconnectPrimaryMin'] = $data->nasReconnectPrimaryMin;
        }
        if (array_key_exists('calledStaIdType', get_object_vars($data)) && null !== ($data->calledStaIdType ?? null) && $data->calledStaIdType !== 'WLAN_BSSID') {
            $dataArray['calledStaIdType'] = $data->calledStaIdType;
        }
        if (array_key_exists('nasIpType', get_object_vars($data)) && null !== ($data->nasIpType ?? null) && $data->nasIpType !== 'disabled') {
            $dataArray['nasIpType'] = $data->nasIpType;
        }
        if (array_key_exists('nasIpUserDefined', get_object_vars($data)) && null !== ($data->nasIpUserDefined ?? null)) {
            $dataArray['nasIpUserDefined'] = $data->nasIpUserDefined;
        }
        if (array_key_exists('singleSessionIdAcctEnabled', get_object_vars($data)) && null !== ($data->singleSessionIdAcctEnabled ?? null) && $data->singleSessionIdAcctEnabled !== false) {
            $dataArray['singleSessionIdAcctEnabled'] = $data->singleSessionIdAcctEnabled;
        }
        if (array_key_exists('vendorSpecificAttributeProfileId', get_object_vars($data)) && null !== ($data->vendorSpecificAttributeProfileId ?? null)) {
            $dataArray['vendorSpecificAttributeProfileId'] = $data->vendorSpecificAttributeProfileId;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Jane\Component\OpenApi3\Tests\Expected\Issue770\Model\WlanWlanRadius::class => false];
    }
}