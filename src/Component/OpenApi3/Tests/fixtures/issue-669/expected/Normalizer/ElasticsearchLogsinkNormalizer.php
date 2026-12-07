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
class ElasticsearchLogsinkNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Jane\Generated\DigitalOcean\Model\ElasticsearchLogsink::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Jane\Generated\DigitalOcean\Model\ElasticsearchLogsink::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Jane\Generated\DigitalOcean\Model\ElasticsearchLogsink();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Jane\Generated\DigitalOcean\Model\ElasticsearchLogsink::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('timeout', $data) && \is_int($data['timeout'])) {
            $data['timeout'] = (float) $data['timeout'];
        }
        if (\array_key_exists('url', $data)) {
            $object->url = $data['url'];
            unset($data['url']);
        }
        if (\array_key_exists('index_prefix', $data)) {
            $object->indexPrefix = $data['index_prefix'];
            unset($data['index_prefix']);
        }
        if (\array_key_exists('index_days_max', $data)) {
            $object->indexDaysMax = $data['index_days_max'];
            unset($data['index_days_max']);
        }
        if (\array_key_exists('timeout', $data)) {
            $object->timeout = $data['timeout'];
            unset($data['timeout']);
        }
        if (\array_key_exists('ca', $data)) {
            $object->ca = $data['ca'];
            unset($data['ca']);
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
        if (!array_key_exists('url', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Jane\Generated\DigitalOcean\Model\ElasticsearchLogsink::class, 'url');
        }
        $dataArray['url'] = $data->url;
        if (!array_key_exists('indexPrefix', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Jane\Generated\DigitalOcean\Model\ElasticsearchLogsink::class, 'indexPrefix');
        }
        $dataArray['index_prefix'] = $data->indexPrefix;
        if (array_key_exists('indexDaysMax', get_object_vars($data)) && null !== ($data->indexDaysMax ?? null) && $data->indexDaysMax !== 7) {
            $dataArray['index_days_max'] = $data->indexDaysMax;
        }
        if (array_key_exists('timeout', get_object_vars($data)) && null !== ($data->timeout ?? null) && $data->timeout !== 10.0) {
            $dataArray['timeout'] = $data->timeout;
        }
        if (array_key_exists('ca', get_object_vars($data)) && null !== ($data->ca ?? null)) {
            $dataArray['ca'] = $data->ca;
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
        return [\Jane\Generated\DigitalOcean\Model\ElasticsearchLogsink::class => false];
    }
}