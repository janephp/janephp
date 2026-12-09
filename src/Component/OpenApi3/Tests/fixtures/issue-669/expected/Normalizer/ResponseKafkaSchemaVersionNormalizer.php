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
class ResponseKafkaSchemaVersionNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Jane\Generated\DigitalOcean\Model\ResponseKafkaSchemaVersion::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Jane\Generated\DigitalOcean\Model\ResponseKafkaSchemaVersion::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Jane\Generated\DigitalOcean\Model\ResponseKafkaSchemaVersion();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('schema_id', $data)) {
            $object->schemaId = $data['schema_id'];
            unset($data['schema_id']);
        }
        if (\array_key_exists('version', $data)) {
            $object->version = $data['version'];
            unset($data['version']);
        }
        if (\array_key_exists('subject_name', $data)) {
            $object->subjectName = $data['subject_name'];
            unset($data['subject_name']);
        }
        if (\array_key_exists('schema_type', $data)) {
            $object->schemaType = $data['schema_type'];
            unset($data['schema_type']);
        }
        if (\array_key_exists('schema', $data)) {
            $object->schema = $data['schema'];
            unset($data['schema']);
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
        if (!array_key_exists('schemaId', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Jane\Generated\DigitalOcean\Model\ResponseKafkaSchemaVersion::class, 'schemaId');
        }
        $dataArray['schema_id'] = $data->schemaId;
        if (!array_key_exists('version', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Jane\Generated\DigitalOcean\Model\ResponseKafkaSchemaVersion::class, 'version');
        }
        $dataArray['version'] = $data->version;
        if (!array_key_exists('subjectName', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Jane\Generated\DigitalOcean\Model\ResponseKafkaSchemaVersion::class, 'subjectName');
        }
        $dataArray['subject_name'] = $data->subjectName;
        if (!array_key_exists('schemaType', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Jane\Generated\DigitalOcean\Model\ResponseKafkaSchemaVersion::class, 'schemaType');
        }
        $dataArray['schema_type'] = $data->schemaType;
        if (!array_key_exists('schema', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Jane\Generated\DigitalOcean\Model\ResponseKafkaSchemaVersion::class, 'schema');
        }
        $dataArray['schema'] = $data->schema;
        foreach ($data->additionalPropertyEntries() as $key => $value) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Jane\Generated\DigitalOcean\Model\ResponseKafkaSchemaVersion::class => false];
    }
}