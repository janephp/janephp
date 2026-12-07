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
class LogsinkVerboseNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Jane\Generated\DigitalOcean\Model\LogsinkVerbose::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Jane\Generated\DigitalOcean\Model\LogsinkVerbose::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Jane\Generated\DigitalOcean\Model\LogsinkVerbose();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Jane\Generated\DigitalOcean\Model\LogsinkVerbose::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('sink_id', $data)) {
            $object->sinkId = $data['sink_id'];
            unset($data['sink_id']);
        }
        if (\array_key_exists('sink_name', $data)) {
            $object->sinkName = $data['sink_name'];
            unset($data['sink_name']);
        }
        if (\array_key_exists('sink_type', $data)) {
            $object->sinkType = $data['sink_type'];
            unset($data['sink_type']);
        }
        if (\array_key_exists('config', $data)) {
            $value = $data['config'];
            if ((is_array($data['config']) and \array_key_exists('server', $data['config']) and \array_key_exists('port', $data['config']) and \array_key_exists('tls', $data['config']) and (\array_key_exists('format', $data['config']) and ($data['config']['format'] == 'rfc5424' or $data['config']['format'] == 'rfc3164' or $data['config']['format'] == 'custom'))) && ([] !== \array_intersect_key($data['config'], ['server' => true, 'port' => true, 'tls' => true, 'format' => true, 'logline' => true, 'sd' => true, 'key' => true, 'cert' => true]) && [] === \array_intersect_key($data['config'], ['site' => true, 'datadog_api_key' => true]))) {
                $value = $this->denormalizer->denormalize($data['config'], \Jane\Generated\DigitalOcean\Model\RsyslogLogsink::class, 'json', $context);
            } elseif ((is_array($data['config']) and \array_key_exists('site', $data['config']) and \array_key_exists('datadog_api_key', $data['config'])) && ([] !== \array_intersect_key($data['config'], ['site' => true, 'datadog_api_key' => true]) && [] === \array_intersect_key($data['config'], ['server' => true, 'port' => true, 'tls' => true, 'format' => true, 'logline' => true, 'sd' => true, 'key' => true, 'cert' => true]))) {
                $value = $this->denormalizer->denormalize($data['config'], \Jane\Generated\DigitalOcean\Model\DatadogLogsink::class, 'json', $context);
            } elseif ((is_array($data['config']) and \array_key_exists('url', $data['config']) and \array_key_exists('index_prefix', $data['config'])) && [] === \array_intersect_key($data['config'], ['server' => true, 'port' => true, 'tls' => true, 'format' => true, 'logline' => true, 'sd' => true, 'key' => true, 'cert' => true, 'site' => true, 'datadog_api_key' => true])) {
                $value = $this->denormalizer->denormalize($data['config'], \Jane\Generated\DigitalOcean\Model\ElasticsearchLogsink::class, 'json', $context);
            } elseif ((is_array($data['config']) and \array_key_exists('url', $data['config']) and \array_key_exists('index_prefix', $data['config'])) && [] === \array_intersect_key($data['config'], ['server' => true, 'port' => true, 'tls' => true, 'format' => true, 'logline' => true, 'sd' => true, 'key' => true, 'cert' => true, 'site' => true, 'datadog_api_key' => true])) {
                $value = $this->denormalizer->denormalize($data['config'], \Jane\Generated\DigitalOcean\Model\OpensearchLogsink::class, 'json', $context);
            }
            $object->config = $value;
            unset($data['config']);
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
        if (array_key_exists('sinkId', get_object_vars($data)) && null !== ($data->sinkId ?? null)) {
            $dataArray['sink_id'] = $data->sinkId;
        }
        if (array_key_exists('sinkName', get_object_vars($data)) && null !== ($data->sinkName ?? null)) {
            $dataArray['sink_name'] = $data->sinkName;
        }
        if (array_key_exists('sinkType', get_object_vars($data)) && null !== ($data->sinkType ?? null)) {
            $dataArray['sink_type'] = $data->sinkType;
        }
        if (array_key_exists('config', get_object_vars($data)) && null !== ($data->config ?? null)) {
            $value = $data->config;
            if (is_object($data->config)) {
                $normalized = $this->normalizer->normalize($data->config, 'json', $context);
                $value = \is_iterable($normalized) ? new \Jane\Generated\DigitalOcean\Runtime\JsonObject($normalized) : $normalized;
            } elseif (is_object($data->config)) {
                $normalized_1 = $this->normalizer->normalize($data->config, 'json', $context);
                $value = \is_iterable($normalized_1) ? new \Jane\Generated\DigitalOcean\Runtime\JsonObject($normalized_1) : $normalized_1;
            } elseif (is_object($data->config)) {
                $normalized_2 = $this->normalizer->normalize($data->config, 'json', $context);
                $value = \is_iterable($normalized_2) ? new \Jane\Generated\DigitalOcean\Runtime\JsonObject($normalized_2) : $normalized_2;
            } elseif (is_object($data->config)) {
                $normalized_3 = $this->normalizer->normalize($data->config, 'json', $context);
                $value = \is_iterable($normalized_3) ? new \Jane\Generated\DigitalOcean\Runtime\JsonObject($normalized_3) : $normalized_3;
            }
            $dataArray['config'] = $value;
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
        return [\Jane\Generated\DigitalOcean\Model\LogsinkVerbose::class => false];
    }
}