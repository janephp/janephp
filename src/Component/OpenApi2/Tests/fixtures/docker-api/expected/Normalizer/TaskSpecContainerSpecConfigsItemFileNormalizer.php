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
class TaskSpecContainerSpecConfigsItemFileNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Docker\Api\Model\TaskSpecContainerSpecConfigsItemFile::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Docker\Api\Model\TaskSpecContainerSpecConfigsItemFile::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Docker\Api\Model\TaskSpecContainerSpecConfigsItemFile();
        if (null === $data || false === \is_array($data)) {
            if (!($context['skip_validation'] ?? false)) {
                $this->validate($data, $this->getValidationConstraint(\Docker\Api\Validator\TaskSpecContainerSpecConfigsItemFileConstraint::class, static fn() => new \Docker\Api\Validator\TaskSpecContainerSpecConfigsItemFileConstraint()));
            }
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Docker\Api\Model\TaskSpecContainerSpecConfigsItemFile::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (!($context['skip_validation'] ?? false)) {
            $this->validate($data, $this->getValidationConstraint(\Docker\Api\Validator\TaskSpecContainerSpecConfigsItemFileConstraint::class, static fn() => new \Docker\Api\Validator\TaskSpecContainerSpecConfigsItemFileConstraint()));
        }
        if (\array_key_exists('Name', $data)) {
            $object->name = $data['Name'];
        }
        if (\array_key_exists('UID', $data)) {
            $object->uID = $data['UID'];
        }
        if (\array_key_exists('GID', $data)) {
            $object->gID = $data['GID'];
        }
        if (\array_key_exists('Mode', $data)) {
            $object->mode = $data['Mode'];
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('name', get_object_vars($data)) && null !== ($data->name ?? null)) {
            $dataArray['Name'] = $data->name;
        }
        if (array_key_exists('uID', get_object_vars($data)) && null !== ($data->uID ?? null)) {
            $dataArray['UID'] = $data->uID;
        }
        if (array_key_exists('gID', get_object_vars($data)) && null !== ($data->gID ?? null)) {
            $dataArray['GID'] = $data->gID;
        }
        if (array_key_exists('mode', get_object_vars($data)) && null !== ($data->mode ?? null)) {
            $dataArray['Mode'] = $data->mode;
        }
        if (!($context['skip_validation'] ?? false)) {
            $this->validate($dataArray, $this->getValidationConstraint(\Docker\Api\Validator\TaskSpecContainerSpecConfigsItemFileConstraint::class, static fn() => new \Docker\Api\Validator\TaskSpecContainerSpecConfigsItemFileConstraint()));
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Docker\Api\Model\TaskSpecContainerSpecConfigsItemFile::class => false];
    }
}