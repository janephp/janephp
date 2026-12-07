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
class AppComponentHealthNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Jane\Generated\DigitalOcean\Model\AppComponentHealth::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Jane\Generated\DigitalOcean\Model\AppComponentHealth::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Jane\Generated\DigitalOcean\Model\AppComponentHealth();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Jane\Generated\DigitalOcean\Model\AppComponentHealth::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('cpu_usage_percent', $data) && \is_int($data['cpu_usage_percent'])) {
            $data['cpu_usage_percent'] = (float) $data['cpu_usage_percent'];
        }
        if (\array_key_exists('memory_usage_percent', $data) && \is_int($data['memory_usage_percent'])) {
            $data['memory_usage_percent'] = (float) $data['memory_usage_percent'];
        }
        if (\array_key_exists('name', $data)) {
            $object->name = $data['name'];
            unset($data['name']);
        }
        if (\array_key_exists('cpu_usage_percent', $data)) {
            $object->cpuUsagePercent = $data['cpu_usage_percent'];
            unset($data['cpu_usage_percent']);
        }
        if (\array_key_exists('memory_usage_percent', $data)) {
            $object->memoryUsagePercent = $data['memory_usage_percent'];
            unset($data['memory_usage_percent']);
        }
        if (\array_key_exists('replicas_desired', $data)) {
            $object->replicasDesired = $data['replicas_desired'];
            unset($data['replicas_desired']);
        }
        if (\array_key_exists('replicas_ready', $data)) {
            $object->replicasReady = $data['replicas_ready'];
            unset($data['replicas_ready']);
        }
        if (\array_key_exists('state', $data)) {
            $object->state = $data['state'];
            unset($data['state']);
        }
        foreach ($data as $key => $value) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value;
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
        if (array_key_exists('cpuUsagePercent', get_object_vars($data)) && null !== ($data->cpuUsagePercent ?? null)) {
            $dataArray['cpu_usage_percent'] = $data->cpuUsagePercent;
        }
        if (array_key_exists('memoryUsagePercent', get_object_vars($data)) && null !== ($data->memoryUsagePercent ?? null)) {
            $dataArray['memory_usage_percent'] = $data->memoryUsagePercent;
        }
        if (array_key_exists('replicasDesired', get_object_vars($data)) && null !== ($data->replicasDesired ?? null)) {
            $dataArray['replicas_desired'] = $data->replicasDesired;
        }
        if (array_key_exists('replicasReady', get_object_vars($data)) && null !== ($data->replicasReady ?? null)) {
            $dataArray['replicas_ready'] = $data->replicasReady;
        }
        if (array_key_exists('state', get_object_vars($data)) && null !== ($data->state ?? null) && $data->state !== 'UNKNOWN') {
            $dataArray['state'] = $data->state;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Jane\Generated\DigitalOcean\Model\AppComponentHealth::class => false];
    }
}