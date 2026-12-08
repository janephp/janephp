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
class MduSegmentationProfileMduSegmentationProfileSummaryReviewDataNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Jane\Component\OpenApi3\Tests\Expected\Issue770\Model\MduSegmentationProfileMduSegmentationProfileSummaryReviewData::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Jane\Component\OpenApi3\Tests\Expected\Issue770\Model\MduSegmentationProfileMduSegmentationProfileSummaryReviewData::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Jane\Component\OpenApi3\Tests\Expected\Issue770\Model\MduSegmentationProfileMduSegmentationProfileSummaryReviewData();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Jane\Component\OpenApi3\Tests\Expected\Issue770\Model\MduSegmentationProfileMduSegmentationProfileSummaryReviewData::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('apGroupNameList', $data)) {
            $object->apGroupNameList = $data['apGroupNameList'];
        }
        if (\array_key_exists('ethernetProfileName', $data)) {
            $object->ethernetProfileName = $data['ethernetProfileName'];
        }
        if (\array_key_exists('apModelList', $data)) {
            $object->apModelList = $data['apModelList'];
        }
        if (\array_key_exists('wlanNameList', $data)) {
            $object->wlanNameList = $data['wlanNameList'];
        }
        if (\array_key_exists('wlanSsid', $data)) {
            $object->wlanSsid = $data['wlanSsid'];
        }
        if (\array_key_exists('status', $data)) {
            $object->status = $data['status'];
        }
        if (\array_key_exists('result', $data)) {
            $object->result = $data['result'];
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('apGroupNameList', get_object_vars($data)) && null !== ($data->apGroupNameList ?? null)) {
            $dataArray['apGroupNameList'] = $data->apGroupNameList;
        }
        if (array_key_exists('ethernetProfileName', get_object_vars($data)) && null !== ($data->ethernetProfileName ?? null)) {
            $dataArray['ethernetProfileName'] = $data->ethernetProfileName;
        }
        if (array_key_exists('apModelList', get_object_vars($data)) && null !== ($data->apModelList ?? null)) {
            $dataArray['apModelList'] = $data->apModelList;
        }
        if (array_key_exists('wlanNameList', get_object_vars($data)) && null !== ($data->wlanNameList ?? null)) {
            $dataArray['wlanNameList'] = $data->wlanNameList;
        }
        if (array_key_exists('wlanSsid', get_object_vars($data)) && null !== ($data->wlanSsid ?? null)) {
            $dataArray['wlanSsid'] = $data->wlanSsid;
        }
        if (array_key_exists('status', get_object_vars($data)) && null !== ($data->status ?? null)) {
            $dataArray['status'] = $data->status;
        }
        if (array_key_exists('result', get_object_vars($data)) && null !== ($data->result ?? null)) {
            $dataArray['result'] = $data->result;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Jane\Component\OpenApi3\Tests\Expected\Issue770\Model\MduSegmentationProfileMduSegmentationProfileSummaryReviewData::class => false];
    }
}