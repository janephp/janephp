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
class AlertSummaryEventSummaryNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Jane\Component\OpenApi3\Tests\Expected\Issue770\Model\AlertSummaryEventSummary::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Jane\Component\OpenApi3\Tests\Expected\Issue770\Model\AlertSummaryEventSummary::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Jane\Component\OpenApi3\Tests\Expected\Issue770\Model\AlertSummaryEventSummary();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Jane\Component\OpenApi3\Tests\Expected\Issue770\Model\AlertSummaryEventSummary::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('criticalCount', $data)) {
            $object->criticalCount = $data['criticalCount'];
        }
        if (\array_key_exists('majorCount', $data)) {
            $object->majorCount = $data['majorCount'];
        }
        if (\array_key_exists('minorCount', $data)) {
            $object->minorCount = $data['minorCount'];
        }
        if (\array_key_exists('warningCount', $data)) {
            $object->warningCount = $data['warningCount'];
        }
        if (\array_key_exists('informationalCount', $data)) {
            $object->informationalCount = $data['informationalCount'];
        }
        if (\array_key_exists('debugCount', $data)) {
            $object->debugCount = $data['debugCount'];
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('criticalCount', get_object_vars($data)) && null !== ($data->criticalCount ?? null)) {
            $dataArray['criticalCount'] = $data->criticalCount;
        }
        if (array_key_exists('majorCount', get_object_vars($data)) && null !== ($data->majorCount ?? null)) {
            $dataArray['majorCount'] = $data->majorCount;
        }
        if (array_key_exists('minorCount', get_object_vars($data)) && null !== ($data->minorCount ?? null)) {
            $dataArray['minorCount'] = $data->minorCount;
        }
        if (array_key_exists('warningCount', get_object_vars($data)) && null !== ($data->warningCount ?? null)) {
            $dataArray['warningCount'] = $data->warningCount;
        }
        if (array_key_exists('informationalCount', get_object_vars($data)) && null !== ($data->informationalCount ?? null)) {
            $dataArray['informationalCount'] = $data->informationalCount;
        }
        if (array_key_exists('debugCount', get_object_vars($data)) && null !== ($data->debugCount ?? null)) {
            $dataArray['debugCount'] = $data->debugCount;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Jane\Component\OpenApi3\Tests\Expected\Issue770\Model\AlertSummaryEventSummary::class => false];
    }
}