<?php

namespace Docker\Api\Normalizer;

use Jane\Component\JsonSchemaRuntime\Reference;
use Docker\Api\Runtime\Normalizer\CheckArray;
use Docker\Api\Runtime\Normalizer\ValidatorTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;
class VolumeNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Docker\Api\Model\Volume::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Docker\Api\Model\Volume::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Docker\Api\Model\Volume();
        if (null === $data || false === \is_array($data)) {
            if (!($context['skip_validation'] ?? false)) {
                $this->validate($data, $this->getValidationConstraint(\Docker\Api\Validator\VolumeConstraint::class, static fn() => new \Docker\Api\Validator\VolumeConstraint()));
            }
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Docker\Api\Model\Volume::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (!($context['skip_validation'] ?? false)) {
            $this->validate($data, $this->getValidationConstraint(\Docker\Api\Validator\VolumeConstraint::class, static fn() => new \Docker\Api\Validator\VolumeConstraint()));
        }
        $nestedContext = ['skip_validation' => true] + $context + ['caller_skip_validation' => $context['skip_validation'] ?? false];
        if (\array_key_exists('Name', $data)) {
            $object->name = $data['Name'];
        }
        if (\array_key_exists('Driver', $data)) {
            $object->driver = $data['Driver'];
        }
        if (\array_key_exists('Mountpoint', $data)) {
            $object->mountpoint = $data['Mountpoint'];
        }
        if (\array_key_exists('CreatedAt', $data)) {
            $object->createdAt = $data['CreatedAt'];
        }
        if (\array_key_exists('Status', $data)) {
            $values = new \Docker\Api\Runtime\JsonObject();
            foreach ($data['Status'] as $key => $value) {
                $values[$key] = $value;
            }
            $object->status = $values;
        }
        if (\array_key_exists('Labels', $data)) {
            $values_1 = new \Docker\Api\Runtime\JsonObject();
            foreach ($data['Labels'] as $key_1 => $value_1) {
                $values_1[$key_1] = $value_1;
            }
            $object->labels = $values_1;
        }
        if (\array_key_exists('Scope', $data)) {
            $object->scope = $data['Scope'];
        }
        if (\array_key_exists('Options', $data)) {
            $values_2 = new \Docker\Api\Runtime\JsonObject();
            foreach ($data['Options'] as $key_2 => $value_2) {
                $values_2[$key_2] = $value_2;
            }
            $object->options = $values_2;
        }
        if (\array_key_exists('UsageData', $data) && $data['UsageData'] !== null) {
            $object->usageData = $this->denormalizer->denormalize($data['UsageData'], \Docker\Api\Model\VolumeUsageData::class, 'json', $nestedContext);
        }
        elseif (\array_key_exists('UsageData', $data)) {
            $object->usageData = null;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $nestedContext = ['skip_validation' => true] + $context + ['caller_skip_validation' => $context['skip_validation'] ?? false];
        if (!array_key_exists('name', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Docker\Api\Model\Volume::class, 'name');
        }
        $dataArray['Name'] = $data->name;
        if (!array_key_exists('driver', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Docker\Api\Model\Volume::class, 'driver');
        }
        $dataArray['Driver'] = $data->driver;
        if (!array_key_exists('mountpoint', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Docker\Api\Model\Volume::class, 'mountpoint');
        }
        $dataArray['Mountpoint'] = $data->mountpoint;
        if (array_key_exists('createdAt', get_object_vars($data)) && null !== ($data->createdAt ?? null)) {
            $dataArray['CreatedAt'] = $data->createdAt;
        }
        if (array_key_exists('status', get_object_vars($data)) && null !== ($data->status ?? null)) {
            $values = new \Docker\Api\Runtime\JsonObject();
            foreach ($data->status as $key => $value) {
                $values[$key] = $value;
            }
            $dataArray['Status'] = $values;
        }
        if (!array_key_exists('labels', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Docker\Api\Model\Volume::class, 'labels');
        }
        $values_1 = null;
        if (null !== $data->labels) {
            $values_1 = new \Docker\Api\Runtime\JsonObject();
            foreach ($data->labels as $key_1 => $value_1) {
                $values_1[$key_1] = $value_1;
            }
        }
        $dataArray['Labels'] = $values_1;
        if (!array_key_exists('scope', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Docker\Api\Model\Volume::class, 'scope');
        }
        $dataArray['Scope'] = $data->scope;
        if (!array_key_exists('options', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Docker\Api\Model\Volume::class, 'options');
        }
        $values_2 = null;
        if (null !== $data->options) {
            $values_2 = new \Docker\Api\Runtime\JsonObject();
            foreach ($data->options as $key_2 => $value_2) {
                $values_2[$key_2] = $value_2;
            }
        }
        $dataArray['Options'] = $values_2;
        if (array_key_exists('usageData', get_object_vars($data)) && null !== ($data->usageData ?? null)) {
            $normalized = $this->normalizer->normalize($data->usageData, 'json', $nestedContext);
            $dataArray['UsageData'] = \is_iterable($normalized) ? new \Docker\Api\Runtime\JsonObject($normalized) : $normalized;
        }
        if (!($context['skip_validation'] ?? false)) {
            $this->validate($dataArray, $this->getValidationConstraint(\Docker\Api\Validator\VolumeConstraint::class, static fn() => new \Docker\Api\Validator\VolumeConstraint()));
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Docker\Api\Model\Volume::class => false];
    }
}