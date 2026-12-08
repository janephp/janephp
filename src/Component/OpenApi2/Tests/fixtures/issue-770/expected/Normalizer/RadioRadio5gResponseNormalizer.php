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
class RadioRadio5gResponseNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Jane\Component\OpenApi3\Tests\Expected\Issue770\Model\RadioRadio5gResponse::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Jane\Component\OpenApi3\Tests\Expected\Issue770\Model\RadioRadio5gResponse::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Jane\Component\OpenApi3\Tests\Expected\Issue770\Model\RadioRadio5gResponse();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Jane\Component\OpenApi3\Tests\Expected\Issue770\Model\RadioRadio5gResponse::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('autoCellSizing', $data) && \is_int($data['autoCellSizing'])) {
            $data['autoCellSizing'] = (bool) $data['autoCellSizing'];
        }
        if (\array_key_exists('dfsChannelEnabled', $data) && \is_int($data['dfsChannelEnabled'])) {
            $data['dfsChannelEnabled'] = (bool) $data['dfsChannelEnabled'];
        }
        if (\array_key_exists('cbandChannelEnabled', $data) && \is_int($data['cbandChannelEnabled'])) {
            $data['cbandChannelEnabled'] = (bool) $data['cbandChannelEnabled'];
        }
        if (\array_key_exists('cbandChannelLicenseEnabled', $data) && \is_int($data['cbandChannelLicenseEnabled'])) {
            $data['cbandChannelLicenseEnabled'] = (bool) $data['cbandChannelLicenseEnabled'];
        }
        if (\array_key_exists('channel144Enabled', $data) && \is_int($data['channel144Enabled'])) {
            $data['channel144Enabled'] = (bool) $data['channel144Enabled'];
        }
        if (\array_key_exists('channelModeEnabled', $data) && \is_int($data['channelModeEnabled'])) {
            $data['channelModeEnabled'] = (bool) $data['channelModeEnabled'];
        }
        if (\array_key_exists('autoCellSizing', $data)) {
            $object->autoCellSizing = $data['autoCellSizing'];
        }
        if (\array_key_exists('txPower', $data)) {
            $object->txPower = $data['txPower'];
        }
        if (\array_key_exists('channelWidth', $data)) {
            $object->channelWidth = $data['channelWidth'];
        }
        if (\array_key_exists('channel', $data)) {
            $object->channel = $data['channel'];
        }
        if (\array_key_exists('channelIndoor', $data)) {
            $object->channelIndoor = $data['channelIndoor'];
        }
        if (\array_key_exists('secondaryChannel', $data)) {
            $object->secondaryChannel = $data['secondaryChannel'];
        }
        if (\array_key_exists('secondaryChannelIndoor', $data)) {
            $object->secondaryChannelIndoor = $data['secondaryChannelIndoor'];
        }
        if (\array_key_exists('channelRange', $data)) {
            $values = [];
            foreach ($data['channelRange'] as $value) {
                $values[] = $value;
            }
            $object->channelRange = $values;
        }
        if (\array_key_exists('channelRangeIndoor', $data)) {
            $values_1 = [];
            foreach ($data['channelRangeIndoor'] as $value_1) {
                $values_1[] = $value_1;
            }
            $object->channelRangeIndoor = $values_1;
        }
        if (\array_key_exists('dfsChannelEnabled', $data)) {
            $object->dfsChannelEnabled = $data['dfsChannelEnabled'];
        }
        if (\array_key_exists('cbandChannelEnabled', $data)) {
            $object->cbandChannelEnabled = $data['cbandChannelEnabled'];
        }
        if (\array_key_exists('cbandChannelLicenseEnabled', $data)) {
            $object->cbandChannelLicenseEnabled = $data['cbandChannelLicenseEnabled'];
        }
        if (\array_key_exists('channel144Enabled', $data)) {
            $object->channel144Enabled = $data['channel144Enabled'];
        }
        if (\array_key_exists('channelModeEnabled', $data)) {
            $object->channelModeEnabled = $data['channelModeEnabled'];
        }
        if (\array_key_exists('availableChannelRange', $data)) {
            $values_2 = [];
            foreach ($data['availableChannelRange'] as $value_2) {
                $values_2[] = $value_2;
            }
            $object->availableChannelRange = $values_2;
        }
        if (\array_key_exists('availableChannelRangeIndoor', $data)) {
            $values_3 = [];
            foreach ($data['availableChannelRangeIndoor'] as $value_3) {
                $values_3[] = $value_3;
            }
            $object->availableChannelRangeIndoor = $values_3;
        }
        if (\array_key_exists('wlanGroupId', $data)) {
            $object->wlanGroupId = $data['wlanGroupId'];
        }
        if (\array_key_exists('protectionMode', $data)) {
            $object->protectionMode = $data['protectionMode'];
        }
        if (\array_key_exists('backgroundScanning', $data)) {
            $object->backgroundScanning = $this->denormalizer->denormalize($data['backgroundScanning'], \Jane\Component\OpenApi3\Tests\Expected\Issue770\Model\RadioBackgroundScanning::class, 'json', $context);
        }
        if (\array_key_exists('autoChannelSelection', $data)) {
            $object->autoChannelSelection = $this->denormalizer->denormalize($data['autoChannelSelection'], \Jane\Component\OpenApi3\Tests\Expected\Issue770\Model\RadioAutoChannelSelection::class, 'json', $context);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('autoCellSizing', get_object_vars($data)) && null !== ($data->autoCellSizing ?? null)) {
            $dataArray['autoCellSizing'] = $data->autoCellSizing;
        }
        if (array_key_exists('txPower', get_object_vars($data)) && null !== ($data->txPower ?? null) && $data->txPower !== 'Full') {
            $dataArray['txPower'] = $data->txPower;
        }
        if (array_key_exists('channelWidth', get_object_vars($data)) && null !== ($data->channelWidth ?? null) && $data->channelWidth !== 0) {
            $dataArray['channelWidth'] = $data->channelWidth;
        }
        if (array_key_exists('channel', get_object_vars($data)) && null !== ($data->channel ?? null)) {
            $dataArray['channel'] = $data->channel;
        }
        if (array_key_exists('channelIndoor', get_object_vars($data)) && null !== ($data->channelIndoor ?? null)) {
            $dataArray['channelIndoor'] = $data->channelIndoor;
        }
        if (array_key_exists('secondaryChannel', get_object_vars($data)) && null !== ($data->secondaryChannel ?? null)) {
            $dataArray['secondaryChannel'] = $data->secondaryChannel;
        }
        if (array_key_exists('secondaryChannelIndoor', get_object_vars($data)) && null !== ($data->secondaryChannelIndoor ?? null)) {
            $dataArray['secondaryChannelIndoor'] = $data->secondaryChannelIndoor;
        }
        if (array_key_exists('channelRange', get_object_vars($data)) && null !== ($data->channelRange ?? null)) {
            $values = [];
            foreach ($data->channelRange as $value) {
                $values[] = $value;
            }
            $dataArray['channelRange'] = $values;
        }
        if (array_key_exists('channelRangeIndoor', get_object_vars($data)) && null !== ($data->channelRangeIndoor ?? null)) {
            $values_1 = [];
            foreach ($data->channelRangeIndoor as $value_1) {
                $values_1[] = $value_1;
            }
            $dataArray['channelRangeIndoor'] = $values_1;
        }
        if (array_key_exists('dfsChannelEnabled', get_object_vars($data)) && null !== ($data->dfsChannelEnabled ?? null)) {
            $dataArray['dfsChannelEnabled'] = $data->dfsChannelEnabled;
        }
        if (array_key_exists('cbandChannelEnabled', get_object_vars($data)) && null !== ($data->cbandChannelEnabled ?? null)) {
            $dataArray['cbandChannelEnabled'] = $data->cbandChannelEnabled;
        }
        if (array_key_exists('cbandChannelLicenseEnabled', get_object_vars($data)) && null !== ($data->cbandChannelLicenseEnabled ?? null)) {
            $dataArray['cbandChannelLicenseEnabled'] = $data->cbandChannelLicenseEnabled;
        }
        if (array_key_exists('channel144Enabled', get_object_vars($data)) && null !== ($data->channel144Enabled ?? null)) {
            $dataArray['channel144Enabled'] = $data->channel144Enabled;
        }
        if (array_key_exists('channelModeEnabled', get_object_vars($data)) && null !== ($data->channelModeEnabled ?? null)) {
            $dataArray['channelModeEnabled'] = $data->channelModeEnabled;
        }
        if (array_key_exists('availableChannelRange', get_object_vars($data)) && null !== ($data->availableChannelRange ?? null)) {
            $values_2 = [];
            foreach ($data->availableChannelRange as $value_2) {
                $values_2[] = $value_2;
            }
            $dataArray['availableChannelRange'] = $values_2;
        }
        if (array_key_exists('availableChannelRangeIndoor', get_object_vars($data)) && null !== ($data->availableChannelRangeIndoor ?? null)) {
            $values_3 = [];
            foreach ($data->availableChannelRangeIndoor as $value_3) {
                $values_3[] = $value_3;
            }
            $dataArray['availableChannelRangeIndoor'] = $values_3;
        }
        if (array_key_exists('wlanGroupId', get_object_vars($data)) && null !== ($data->wlanGroupId ?? null)) {
            $dataArray['wlanGroupId'] = $data->wlanGroupId;
        }
        if (array_key_exists('protectionMode', get_object_vars($data)) && null !== ($data->protectionMode ?? null) && $data->protectionMode !== 'RTS_CTS') {
            $dataArray['protectionMode'] = $data->protectionMode;
        }
        if (array_key_exists('backgroundScanning', get_object_vars($data)) && null !== ($data->backgroundScanning ?? null)) {
            $normalized = $this->normalizer->normalize($data->backgroundScanning, 'json', $context);
            $dataArray['backgroundScanning'] = \is_iterable($normalized) ? new \Jane\Component\OpenApi3\Tests\Expected\Issue770\Runtime\JsonObject($normalized) : $normalized;
        }
        if (array_key_exists('autoChannelSelection', get_object_vars($data)) && null !== ($data->autoChannelSelection ?? null)) {
            $normalized_1 = $this->normalizer->normalize($data->autoChannelSelection, 'json', $context);
            $dataArray['autoChannelSelection'] = \is_iterable($normalized_1) ? new \Jane\Component\OpenApi3\Tests\Expected\Issue770\Runtime\JsonObject($normalized_1) : $normalized_1;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Jane\Component\OpenApi3\Tests\Expected\Issue770\Model\RadioRadio5gResponse::class => false];
    }
}