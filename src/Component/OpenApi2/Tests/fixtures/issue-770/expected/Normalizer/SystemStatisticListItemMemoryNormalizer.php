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
class SystemStatisticListItemMemoryNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Jane\Component\OpenApi3\Tests\Expected\Issue770\Model\SystemStatisticListItemMemory::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Jane\Component\OpenApi3\Tests\Expected\Issue770\Model\SystemStatisticListItemMemory::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Jane\Component\OpenApi3\Tests\Expected\Issue770\Model\SystemStatisticListItemMemory();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Jane\Component\OpenApi3\Tests\Expected\Issue770\Model\SystemStatisticListItemMemory::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('percent', $data) && \is_int($data['percent'])) {
            $data['percent'] = (float) $data['percent'];
        }
        if (\array_key_exists('maxPercent', $data) && \is_int($data['maxPercent'])) {
            $data['maxPercent'] = (float) $data['maxPercent'];
        }
        if (\array_key_exists('minPercent', $data) && \is_int($data['minPercent'])) {
            $data['minPercent'] = (float) $data['minPercent'];
        }
        if (\array_key_exists('percent', $data)) {
            $object->percent = $data['percent'];
        }
        if (\array_key_exists('maxPercent', $data)) {
            $object->maxPercent = $data['maxPercent'];
        }
        if (\array_key_exists('minPercent', $data)) {
            $object->minPercent = $data['minPercent'];
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('percent', get_object_vars($data)) && null !== ($data->percent ?? null)) {
            $dataArray['percent'] = $data->percent;
        }
        if (array_key_exists('maxPercent', get_object_vars($data)) && null !== ($data->maxPercent ?? null)) {
            $dataArray['maxPercent'] = $data->maxPercent;
        }
        if (array_key_exists('minPercent', get_object_vars($data)) && null !== ($data->minPercent ?? null)) {
            $dataArray['minPercent'] = $data->minPercent;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Jane\Component\OpenApi3\Tests\Expected\Issue770\Model\SystemStatisticListItemMemory::class => false];
    }
}