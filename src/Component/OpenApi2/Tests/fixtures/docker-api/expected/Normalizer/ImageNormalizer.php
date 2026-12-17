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
class ImageNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Docker\Api\Model\Image::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Docker\Api\Model\Image::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Docker\Api\Model\Image();
        if (null === $data || false === \is_array($data)) {
            if (!($context['skip_validation'] ?? false)) {
                $this->validate($data, $this->getValidationConstraint(\Docker\Api\Validator\ImageConstraint::class, static fn() => new \Docker\Api\Validator\ImageConstraint()));
            }
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Docker\Api\Model\Image::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (!($context['skip_validation'] ?? false)) {
            $this->validate($data, $this->getValidationConstraint(\Docker\Api\Validator\ImageConstraint::class, static fn() => new \Docker\Api\Validator\ImageConstraint()));
        }
        $nestedContext = ['skip_validation' => true] + $context + ['caller_skip_validation' => $context['skip_validation'] ?? false];
        if (\array_key_exists('Id', $data)) {
            $object->id = $data['Id'];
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
        if (\array_key_exists('Parent', $data)) {
            $object->parent = $data['Parent'];
        }
        if (\array_key_exists('Comment', $data)) {
            $object->comment = $data['Comment'];
        }
        if (\array_key_exists('Created', $data)) {
            $object->created = $data['Created'];
        }
        if (\array_key_exists('Container', $data)) {
            $object->container = $data['Container'];
        }
        if (\array_key_exists('ContainerConfig', $data)) {
            $object->containerConfig = $this->denormalizer->denormalize($data['ContainerConfig'], \Docker\Api\Model\ContainerConfig::class, 'json', $nestedContext);
        }
        if (\array_key_exists('DockerVersion', $data)) {
            $object->dockerVersion = $data['DockerVersion'];
        }
        if (\array_key_exists('Author', $data)) {
            $object->author = $data['Author'];
        }
        if (\array_key_exists('Config', $data)) {
            $object->config = $this->denormalizer->denormalize($data['Config'], \Docker\Api\Model\ContainerConfig::class, 'json', $nestedContext);
        }
        if (\array_key_exists('Architecture', $data)) {
            $object->architecture = $data['Architecture'];
        }
        if (\array_key_exists('Os', $data)) {
            $object->os = $data['Os'];
        }
        if (\array_key_exists('OsVersion', $data)) {
            $object->osVersion = $data['OsVersion'];
        }
        if (\array_key_exists('Size', $data)) {
            $object->size = $data['Size'];
        }
        if (\array_key_exists('VirtualSize', $data)) {
            $object->virtualSize = $data['VirtualSize'];
        }
        if (\array_key_exists('GraphDriver', $data)) {
            $object->graphDriver = $this->denormalizer->denormalize($data['GraphDriver'], \Docker\Api\Model\GraphDriverData::class, 'json', $nestedContext);
        }
        if (\array_key_exists('RootFS', $data)) {
            $object->rootFS = $this->denormalizer->denormalize($data['RootFS'], \Docker\Api\Model\ImageRootFS::class, 'json', $nestedContext);
        }
        if (\array_key_exists('Metadata', $data)) {
            $object->metadata = $this->denormalizer->denormalize($data['Metadata'], \Docker\Api\Model\ImageMetadata::class, 'json', $nestedContext);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $nestedContext = ['skip_validation' => true] + $context + ['caller_skip_validation' => $context['skip_validation'] ?? false];
        if (!array_key_exists('id', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Docker\Api\Model\Image::class, 'id');
        }
        $dataArray['Id'] = $data->id;
        if (array_key_exists('repoTags', get_object_vars($data)) && null !== ($data->repoTags ?? null)) {
            $values = [];
            foreach ($data->repoTags as $value) {
                $values[] = $value;
            }
            $dataArray['RepoTags'] = $values;
        }
        if (array_key_exists('repoDigests', get_object_vars($data)) && null !== ($data->repoDigests ?? null)) {
            $values_1 = [];
            foreach ($data->repoDigests as $value_1) {
                $values_1[] = $value_1;
            }
            $dataArray['RepoDigests'] = $values_1;
        }
        if (!array_key_exists('parent', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Docker\Api\Model\Image::class, 'parent');
        }
        $dataArray['Parent'] = $data->parent;
        if (!array_key_exists('comment', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Docker\Api\Model\Image::class, 'comment');
        }
        $dataArray['Comment'] = $data->comment;
        if (!array_key_exists('created', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Docker\Api\Model\Image::class, 'created');
        }
        $dataArray['Created'] = $data->created;
        if (!array_key_exists('container', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Docker\Api\Model\Image::class, 'container');
        }
        $dataArray['Container'] = $data->container;
        if (array_key_exists('containerConfig', get_object_vars($data)) && null !== ($data->containerConfig ?? null)) {
            $normalized = $this->normalizer->normalize($data->containerConfig, 'json', $nestedContext);
            $dataArray['ContainerConfig'] = \is_iterable($normalized) ? new \Docker\Api\Runtime\JsonObject($normalized) : $normalized;
        }
        if (!array_key_exists('dockerVersion', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Docker\Api\Model\Image::class, 'dockerVersion');
        }
        $dataArray['DockerVersion'] = $data->dockerVersion;
        if (!array_key_exists('author', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Docker\Api\Model\Image::class, 'author');
        }
        $dataArray['Author'] = $data->author;
        if (array_key_exists('config', get_object_vars($data)) && null !== ($data->config ?? null)) {
            $normalized_1 = $this->normalizer->normalize($data->config, 'json', $nestedContext);
            $dataArray['Config'] = \is_iterable($normalized_1) ? new \Docker\Api\Runtime\JsonObject($normalized_1) : $normalized_1;
        }
        if (!array_key_exists('architecture', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Docker\Api\Model\Image::class, 'architecture');
        }
        $dataArray['Architecture'] = $data->architecture;
        if (!array_key_exists('os', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Docker\Api\Model\Image::class, 'os');
        }
        $dataArray['Os'] = $data->os;
        if (array_key_exists('osVersion', get_object_vars($data)) && null !== ($data->osVersion ?? null)) {
            $dataArray['OsVersion'] = $data->osVersion;
        }
        if (!array_key_exists('size', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Docker\Api\Model\Image::class, 'size');
        }
        $dataArray['Size'] = $data->size;
        if (!array_key_exists('virtualSize', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Docker\Api\Model\Image::class, 'virtualSize');
        }
        $dataArray['VirtualSize'] = $data->virtualSize;
        if (!array_key_exists('graphDriver', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Docker\Api\Model\Image::class, 'graphDriver');
        }
        $normalized_2 = $data->graphDriver === null ? null : $this->normalizer->normalize($data->graphDriver, 'json', $nestedContext);
        $dataArray['GraphDriver'] = \is_iterable($normalized_2) ? new \Docker\Api\Runtime\JsonObject($normalized_2) : $normalized_2;
        if (!array_key_exists('rootFS', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Docker\Api\Model\Image::class, 'rootFS');
        }
        $normalized_3 = $data->rootFS === null ? null : $this->normalizer->normalize($data->rootFS, 'json', $nestedContext);
        $dataArray['RootFS'] = \is_iterable($normalized_3) ? new \Docker\Api\Runtime\JsonObject($normalized_3) : $normalized_3;
        if (array_key_exists('metadata', get_object_vars($data)) && null !== ($data->metadata ?? null)) {
            $normalized_4 = $this->normalizer->normalize($data->metadata, 'json', $nestedContext);
            $dataArray['Metadata'] = \is_iterable($normalized_4) ? new \Docker\Api\Runtime\JsonObject($normalized_4) : $normalized_4;
        }
        if (!($context['skip_validation'] ?? false)) {
            $this->validate($dataArray, $this->getValidationConstraint(\Docker\Api\Validator\ImageConstraint::class, static fn() => new \Docker\Api\Validator\ImageConstraint()));
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Docker\Api\Model\Image::class => false];
    }
}