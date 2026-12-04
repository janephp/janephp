<?php

namespace PicturePark\API\Normalizer;

use Jane\Component\JsonSchemaRuntime\Reference;
use PicturePark\API\Runtime\Normalizer\CheckArray;
use PicturePark\API\Runtime\Normalizer\ValidatorTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;
class UserRoleAssignManyRequestNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \PicturePark\API\Model\UserRoleAssignManyRequest::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \PicturePark\API\Model\UserRoleAssignManyRequest::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \PicturePark\API\Model\UserRoleAssignManyRequest();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('userIds', $data)) {
            $values = [];
            foreach ($data['userIds'] as $value) {
                $values[] = $value;
            }
            $object->userIds = $values;
            unset($data['userIds']);
        }
        if (\array_key_exists('userRoleIds', $data)) {
            $values_1 = [];
            foreach ($data['userRoleIds'] as $value_1) {
                $values_1[] = $value_1;
            }
            $object->userRoleIds = $values_1;
            unset($data['userRoleIds']);
        }
        if (\array_key_exists('operation', $data)) {
            $value_2 = $data['operation'];
            if (is_string($data['operation'])) {
                $value_2 = $data['operation'];
            }
            $object->operation = $value_2;
            unset($data['operation']);
        }
        foreach ($data as $key => $value_3) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value_3;
            }
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (!array_key_exists('userIds', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\PicturePark\API\Model\UserRoleAssignManyRequest::class, 'userIds');
        }
        $values = null;
        if (null !== $data->userIds) {
            $values = [];
            foreach ($data->userIds as $value) {
                $values[] = $value;
            }
        }
        $dataArray['userIds'] = $values;
        if (!array_key_exists('userRoleIds', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\PicturePark\API\Model\UserRoleAssignManyRequest::class, 'userRoleIds');
        }
        $values_1 = null;
        if (null !== $data->userRoleIds) {
            $values_1 = [];
            foreach ($data->userRoleIds as $value_1) {
                $values_1[] = $value_1;
            }
        }
        $dataArray['userRoleIds'] = $values_1;
        if (!array_key_exists('operation', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\PicturePark\API\Model\UserRoleAssignManyRequest::class, 'operation');
        }
        $value_2 = $data->operation;
        if (is_string($data->operation)) {
            $value_2 = $data->operation;
        }
        $dataArray['operation'] = $value_2;
        foreach ($data->additionalPropertyEntries() as $key => $value_3) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_3;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\PicturePark\API\Model\UserRoleAssignManyRequest::class => false];
    }
}