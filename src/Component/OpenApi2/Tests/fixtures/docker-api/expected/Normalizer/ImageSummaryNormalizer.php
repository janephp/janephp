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
class ImageSummaryNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Docker\Api\Model\ImageSummary::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Docker\Api\Model\ImageSummary::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Docker\Api\Model\ImageSummary();
        if (null === $data || false === \is_array($data)) {
            if (!($context['skip_validation'] ?? false)) {
                $this->validate($data, $this->getValidationConstraint(\Docker\Api\Validator\ImageSummaryConstraint::class, static fn() => new \Docker\Api\Validator\ImageSummaryConstraint()));
            }
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Docker\Api\Model\ImageSummary::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (!($context['skip_validation'] ?? false)) {
            $this->validate($data, $this->getValidationConstraint(\Docker\Api\Validator\ImageSummaryConstraint::class, static fn() => new \Docker\Api\Validator\ImageSummaryConstraint()));
        }
        if (\array_key_exists('Id', $data)) {
            $object->id = $data['Id'];
        }
        if (\array_key_exists('ParentId', $data)) {
            $object->parentId = $data['ParentId'];
        }
        if (\array_key_exists('RepoTags', $data)) {
            $values = [];
            foreach ($data['RepoTags'] as $value) {
                $values[] = $value;
            }
            $object->repoTags = $values;
        }
        if (\array_key_exists('RepoDigests', $data)) {
            $values_1 = [];
            foreach ($data['RepoDigests'] as $value_1) {
                $values_1[] = $value_1;
            }
            $object->repoDigests = $values_1;
        }
        if (\array_key_exists('Created', $data)) {
            $object->created = $data['Created'];
        }
        if (\array_key_exists('Size', $data)) {
            $object->size = $data['Size'];
        }
        if (\array_key_exists('SharedSize', $data)) {
            $object->sharedSize = $data['SharedSize'];
        }
        if (\array_key_exists('VirtualSize', $data)) {
            $object->virtualSize = $data['VirtualSize'];
        }
        if (\array_key_exists('Labels', $data)) {
            $values_2 = new \Docker\Api\Runtime\JsonObject();
            foreach ($data['Labels'] as $key => $value_2) {
                $values_2[$key] = $value_2;
            }
            $object->labels = $values_2;
        }
        if (\array_key_exists('Containers', $data)) {
            $object->containers = $data['Containers'];
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (!array_key_exists('id', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Docker\Api\Model\ImageSummary::class, 'id');
        }
        $dataArray['Id'] = $data->id;
        if (!array_key_exists('parentId', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Docker\Api\Model\ImageSummary::class, 'parentId');
        }
        $dataArray['ParentId'] = $data->parentId;
        if (!array_key_exists('repoTags', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Docker\Api\Model\ImageSummary::class, 'repoTags');
        }
        $values = null;
        if (null !== $data->repoTags) {
            $values = [];
            foreach ($data->repoTags as $value) {
                $values[] = $value;
            }
        }
        $dataArray['RepoTags'] = $values;
        if (!array_key_exists('repoDigests', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Docker\Api\Model\ImageSummary::class, 'repoDigests');
        }
        $values_1 = null;
        if (null !== $data->repoDigests) {
            $values_1 = [];
            foreach ($data->repoDigests as $value_1) {
                $values_1[] = $value_1;
            }
        }
        $dataArray['RepoDigests'] = $values_1;
        if (!array_key_exists('created', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Docker\Api\Model\ImageSummary::class, 'created');
        }
        $dataArray['Created'] = $data->created;
        if (!array_key_exists('size', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Docker\Api\Model\ImageSummary::class, 'size');
        }
        $dataArray['Size'] = $data->size;
        if (!array_key_exists('sharedSize', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Docker\Api\Model\ImageSummary::class, 'sharedSize');
        }
        $dataArray['SharedSize'] = $data->sharedSize;
        if (!array_key_exists('virtualSize', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Docker\Api\Model\ImageSummary::class, 'virtualSize');
        }
        $dataArray['VirtualSize'] = $data->virtualSize;
        if (!array_key_exists('labels', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Docker\Api\Model\ImageSummary::class, 'labels');
        }
        $values_2 = null;
        if (null !== $data->labels) {
            $values_2 = new \Docker\Api\Runtime\JsonObject();
            foreach ($data->labels as $key => $value_2) {
                $values_2[$key] = $value_2;
            }
        }
        $dataArray['Labels'] = $values_2;
        if (!array_key_exists('containers', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Docker\Api\Model\ImageSummary::class, 'containers');
        }
        $dataArray['Containers'] = $data->containers;
        if (!($context['skip_validation'] ?? false)) {
            $this->validate($dataArray, $this->getValidationConstraint(\Docker\Api\Validator\ImageSummaryConstraint::class, static fn() => new \Docker\Api\Validator\ImageSummaryConstraint()));
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Docker\Api\Model\ImageSummary::class => false];
    }
}