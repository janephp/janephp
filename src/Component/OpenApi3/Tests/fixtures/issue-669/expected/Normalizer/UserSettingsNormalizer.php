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
class UserSettingsNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Jane\Generated\DigitalOcean\Model\UserSettings::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Jane\Generated\DigitalOcean\Model\UserSettings::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Jane\Generated\DigitalOcean\Model\UserSettings();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Jane\Generated\DigitalOcean\Model\UserSettings::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('pg_allow_replication', $data) && \is_int($data['pg_allow_replication'])) {
            $data['pg_allow_replication'] = (bool) $data['pg_allow_replication'];
        }
        if (\array_key_exists('pg_allow_replication', $data)) {
            $object->pgAllowReplication = $data['pg_allow_replication'];
            unset($data['pg_allow_replication']);
        }
        if (\array_key_exists('opensearch_acl', $data)) {
            $values = [];
            foreach ($data['opensearch_acl'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \Jane\Generated\DigitalOcean\Model\UserSettingsOpensearchAclItem::class, 'json', $context);
            }
            $object->opensearchAcl = $values;
            unset($data['opensearch_acl']);
        }
        if (\array_key_exists('acl', $data)) {
            $values_1 = [];
            foreach ($data['acl'] as $value_1) {
                $values_1[] = $this->denormalizer->denormalize($value_1, \Jane\Generated\DigitalOcean\Model\UserSettingsAclItem::class, 'json', $context);
            }
            $object->acl = $values_1;
            unset($data['acl']);
        }
        if (\array_key_exists('mongo_user_settings', $data)) {
            $object->mongoUserSettings = $this->denormalizer->denormalize($data['mongo_user_settings'], \Jane\Generated\DigitalOcean\Model\UserSettingsMongoUserSettings::class, 'json', $context);
            unset($data['mongo_user_settings']);
        }
        foreach ($data as $key => $value_2) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value_2;
            }
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('pgAllowReplication', get_object_vars($data)) && null !== ($data->pgAllowReplication ?? null)) {
            $dataArray['pg_allow_replication'] = $data->pgAllowReplication;
        }
        if (array_key_exists('opensearchAcl', get_object_vars($data)) && null !== ($data->opensearchAcl ?? null)) {
            $values = [];
            foreach ($data->opensearchAcl as $value) {
                $normalized = $value === null ? null : $this->normalizer->normalize($value, 'json', $context);
                $values[] = \is_iterable($normalized) ? new \Jane\Generated\DigitalOcean\Runtime\JsonObject($normalized) : $normalized;
            }
            $dataArray['opensearch_acl'] = $values;
        }
        if (array_key_exists('acl', get_object_vars($data)) && null !== ($data->acl ?? null)) {
            $values_1 = [];
            foreach ($data->acl as $value_1) {
                $normalized_1 = $value_1 === null ? null : $this->normalizer->normalize($value_1, 'json', $context);
                $values_1[] = \is_iterable($normalized_1) ? new \Jane\Generated\DigitalOcean\Runtime\JsonObject($normalized_1) : $normalized_1;
            }
            $dataArray['acl'] = $values_1;
        }
        if (array_key_exists('mongoUserSettings', get_object_vars($data)) && null !== ($data->mongoUserSettings ?? null)) {
            $normalized_2 = $this->normalizer->normalize($data->mongoUserSettings, 'json', $context);
            $dataArray['mongo_user_settings'] = \is_iterable($normalized_2) ? new \Jane\Generated\DigitalOcean\Runtime\JsonObject($normalized_2) : $normalized_2;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value_2) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_2;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Jane\Generated\DigitalOcean\Model\UserSettings::class => false];
    }
}