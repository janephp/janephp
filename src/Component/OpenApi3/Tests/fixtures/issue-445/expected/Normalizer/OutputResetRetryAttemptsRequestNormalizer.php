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
class OutputResetRetryAttemptsRequestNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \PicturePark\API\Model\OutputResetRetryAttemptsRequest::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \PicturePark\API\Model\OutputResetRetryAttemptsRequest::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \PicturePark\API\Model\OutputResetRetryAttemptsRequest();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \PicturePark\API\Model\OutputResetRetryAttemptsRequest::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('includeCompleted', $data) && \is_int($data['includeCompleted'])) {
            $data['includeCompleted'] = (bool) $data['includeCompleted'];
        }
        if (\array_key_exists('outputIds', $data) && $data['outputIds'] !== null) {
            $values = [];
            foreach ($data['outputIds'] as $value) {
                $values[] = $value;
            }
            $object->outputIds = $values;
        }
        elseif (\array_key_exists('outputIds', $data)) {
            $object->outputIds = null;
        }
        if (\array_key_exists('contentIds', $data) && $data['contentIds'] !== null) {
            $values_1 = [];
            foreach ($data['contentIds'] as $value_1) {
                $values_1[] = $value_1;
            }
            $object->contentIds = $values_1;
        }
        elseif (\array_key_exists('contentIds', $data)) {
            $object->contentIds = null;
        }
        if (\array_key_exists('fileExtensions', $data) && $data['fileExtensions'] !== null) {
            $values_2 = [];
            foreach ($data['fileExtensions'] as $value_2) {
                $values_2[] = $value_2;
            }
            $object->fileExtensions = $values_2;
        }
        elseif (\array_key_exists('fileExtensions', $data)) {
            $object->fileExtensions = null;
        }
        if (\array_key_exists('outputFormatIds', $data) && $data['outputFormatIds'] !== null) {
            $values_3 = [];
            foreach ($data['outputFormatIds'] as $value_3) {
                $values_3[] = $value_3;
            }
            $object->outputFormatIds = $values_3;
        }
        elseif (\array_key_exists('outputFormatIds', $data)) {
            $object->outputFormatIds = null;
        }
        if (\array_key_exists('includeCompleted', $data)) {
            $object->includeCompleted = $data['includeCompleted'];
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('outputIds', get_object_vars($data)) && null !== ($data->outputIds ?? null)) {
            $values = [];
            foreach ($data->outputIds as $value) {
                $values[] = $value;
            }
            $dataArray['outputIds'] = $values;
        }
        if (array_key_exists('contentIds', get_object_vars($data)) && null !== ($data->contentIds ?? null)) {
            $values_1 = [];
            foreach ($data->contentIds as $value_1) {
                $values_1[] = $value_1;
            }
            $dataArray['contentIds'] = $values_1;
        }
        if (array_key_exists('fileExtensions', get_object_vars($data)) && null !== ($data->fileExtensions ?? null)) {
            $values_2 = [];
            foreach ($data->fileExtensions as $value_2) {
                $values_2[] = $value_2;
            }
            $dataArray['fileExtensions'] = $values_2;
        }
        if (array_key_exists('outputFormatIds', get_object_vars($data)) && null !== ($data->outputFormatIds ?? null)) {
            $values_3 = [];
            foreach ($data->outputFormatIds as $value_3) {
                $values_3[] = $value_3;
            }
            $dataArray['outputFormatIds'] = $values_3;
        }
        if (!array_key_exists('includeCompleted', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\PicturePark\API\Model\OutputResetRetryAttemptsRequest::class, 'includeCompleted');
        }
        $dataArray['includeCompleted'] = $data->includeCompleted;
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\PicturePark\API\Model\OutputResetRetryAttemptsRequest::class => false];
    }
}