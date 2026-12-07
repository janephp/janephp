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
class MongoAdvancedConfigNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Jane\Generated\DigitalOcean\Model\MongoAdvancedConfig::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Jane\Generated\DigitalOcean\Model\MongoAdvancedConfig::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Jane\Generated\DigitalOcean\Model\MongoAdvancedConfig();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Jane\Generated\DigitalOcean\Model\MongoAdvancedConfig::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('default_read_concern', $data)) {
            $object->defaultReadConcern = $data['default_read_concern'];
            unset($data['default_read_concern']);
        }
        if (\array_key_exists('default_write_concern', $data)) {
            $object->defaultWriteConcern = $data['default_write_concern'];
            unset($data['default_write_concern']);
        }
        if (\array_key_exists('transaction_lifetime_limit_seconds', $data)) {
            $object->transactionLifetimeLimitSeconds = $data['transaction_lifetime_limit_seconds'];
            unset($data['transaction_lifetime_limit_seconds']);
        }
        if (\array_key_exists('slow_op_threshold_ms', $data)) {
            $object->slowOpThresholdMs = $data['slow_op_threshold_ms'];
            unset($data['slow_op_threshold_ms']);
        }
        if (\array_key_exists('verbosity', $data)) {
            $object->verbosity = $data['verbosity'];
            unset($data['verbosity']);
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
        if (array_key_exists('defaultReadConcern', get_object_vars($data)) && null !== ($data->defaultReadConcern ?? null) && $data->defaultReadConcern !== 'local') {
            $dataArray['default_read_concern'] = $data->defaultReadConcern;
        }
        if (array_key_exists('defaultWriteConcern', get_object_vars($data)) && null !== ($data->defaultWriteConcern ?? null) && $data->defaultWriteConcern !== 'majority') {
            $dataArray['default_write_concern'] = $data->defaultWriteConcern;
        }
        if (array_key_exists('transactionLifetimeLimitSeconds', get_object_vars($data)) && null !== ($data->transactionLifetimeLimitSeconds ?? null) && $data->transactionLifetimeLimitSeconds !== 60) {
            $dataArray['transaction_lifetime_limit_seconds'] = $data->transactionLifetimeLimitSeconds;
        }
        if (array_key_exists('slowOpThresholdMs', get_object_vars($data)) && null !== ($data->slowOpThresholdMs ?? null) && $data->slowOpThresholdMs !== 100) {
            $dataArray['slow_op_threshold_ms'] = $data->slowOpThresholdMs;
        }
        if (array_key_exists('verbosity', get_object_vars($data)) && null !== ($data->verbosity ?? null) && $data->verbosity !== 0) {
            $dataArray['verbosity'] = $data->verbosity;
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
        return [\Jane\Generated\DigitalOcean\Model\MongoAdvancedConfig::class => false];
    }
}