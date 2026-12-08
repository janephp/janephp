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
class ListItemDetailNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \PicturePark\API\Model\ListItemDetail::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \PicturePark\API\Model\ListItemDetail::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \PicturePark\API\Model\ListItemDetail();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \PicturePark\API\Model\ListItemDetail::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('id', $data)) {
            $object->id = $data['id'];
        }
        if (\array_key_exists('contentSchemaId', $data)) {
            $object->contentSchemaId = $data['contentSchemaId'];
        }
        if (\array_key_exists('content', $data) && $data['content'] !== null) {
            $values = new \PicturePark\API\Runtime\JsonObject();
            foreach ($data['content'] as $key => $value) {
                $values[$key] = $value;
            }
            $object->content = $values;
        }
        elseif (\array_key_exists('content', $data)) {
            $object->content = null;
        }
        if (\array_key_exists('displayValues', $data) && $data['displayValues'] !== null) {
            $value_1 = $data['displayValues'];
            if (is_array($data['displayValues'])) {
                $values_1 = new \PicturePark\API\Runtime\JsonObject();
                foreach ($data['displayValues'] as $key_1 => $value_2) {
                    $values_1[$key_1] = $value_2;
                }
                $value_1 = $values_1;
            }
            $object->displayValues = $value_1;
        }
        elseif (\array_key_exists('displayValues', $data)) {
            $object->displayValues = null;
        }
        if (\array_key_exists('brokenReferenceIds', $data) && $data['brokenReferenceIds'] !== null) {
            $values_2 = [];
            foreach ($data['brokenReferenceIds'] as $value_3) {
                $values_2[] = $value_3;
            }
            $object->brokenReferenceIds = $values_2;
        }
        elseif (\array_key_exists('brokenReferenceIds', $data)) {
            $object->brokenReferenceIds = null;
        }
        if (\array_key_exists('brokenRelationTargetIds', $data) && $data['brokenRelationTargetIds'] !== null) {
            $values_3 = [];
            foreach ($data['brokenRelationTargetIds'] as $value_4) {
                $values_3[] = $value_4;
            }
            $object->brokenRelationTargetIds = $values_3;
        }
        elseif (\array_key_exists('brokenRelationTargetIds', $data)) {
            $object->brokenRelationTargetIds = null;
        }
        if (\array_key_exists('brokenIndirectReferenceIds', $data) && $data['brokenIndirectReferenceIds'] !== null) {
            $values_4 = [];
            foreach ($data['brokenIndirectReferenceIds'] as $value_5) {
                $values_4[] = $value_5;
            }
            $object->brokenIndirectReferenceIds = $values_4;
        }
        elseif (\array_key_exists('brokenIndirectReferenceIds', $data)) {
            $object->brokenIndirectReferenceIds = null;
        }
        if (\array_key_exists('audit', $data) && $data['audit'] !== null) {
            $value_6 = $data['audit'];
            if (is_array($data['audit']) and \array_key_exists('creationDate', $data['audit']) and \array_key_exists('modificationDate', $data['audit'])) {
                $value_6 = $this->denormalizer->denormalize($data['audit'], \PicturePark\API\Model\UserAuditDetail::class, 'json', $context);
            }
            $object->audit = $value_6;
        }
        elseif (\array_key_exists('audit', $data)) {
            $object->audit = null;
        }
        if (\array_key_exists('activity', $data) && $data['activity'] !== null) {
            $value_7 = $data['activity'];
            if (is_array($data['activity'])) {
                $value_7 = $this->denormalizer->denormalize($data['activity'], \PicturePark\API\Model\Activity::class, 'json', $context);
            }
            $object->activity = $value_7;
        }
        elseif (\array_key_exists('activity', $data)) {
            $object->activity = null;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (!array_key_exists('id', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\PicturePark\API\Model\ListItemDetail::class, 'id');
        }
        $dataArray['id'] = $data->id;
        if (!array_key_exists('contentSchemaId', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\PicturePark\API\Model\ListItemDetail::class, 'contentSchemaId');
        }
        $dataArray['contentSchemaId'] = $data->contentSchemaId;
        if (array_key_exists('content', get_object_vars($data)) && null !== ($data->content ?? null)) {
            $values = new \PicturePark\API\Runtime\JsonObject();
            foreach ($data->content as $key => $value) {
                $values[$key] = $value;
            }
            $dataArray['content'] = $values;
        }
        if (array_key_exists('displayValues', get_object_vars($data)) && null !== ($data->displayValues ?? null)) {
            $value_1 = $data->displayValues;
            if (is_iterable($data->displayValues)) {
                $values_1 = new \PicturePark\API\Runtime\JsonObject();
                foreach ($data->displayValues as $key_1 => $value_2) {
                    $values_1[$key_1] = $value_2;
                }
                $value_1 = $values_1;
            }
            $dataArray['displayValues'] = $value_1;
        }
        if (array_key_exists('brokenReferenceIds', get_object_vars($data)) && null !== ($data->brokenReferenceIds ?? null)) {
            $values_2 = [];
            foreach ($data->brokenReferenceIds as $value_3) {
                $values_2[] = $value_3;
            }
            $dataArray['brokenReferenceIds'] = $values_2;
        }
        if (array_key_exists('brokenRelationTargetIds', get_object_vars($data)) && null !== ($data->brokenRelationTargetIds ?? null)) {
            $values_3 = [];
            foreach ($data->brokenRelationTargetIds as $value_4) {
                $values_3[] = $value_4;
            }
            $dataArray['brokenRelationTargetIds'] = $values_3;
        }
        if (array_key_exists('brokenIndirectReferenceIds', get_object_vars($data)) && null !== ($data->brokenIndirectReferenceIds ?? null)) {
            $values_4 = [];
            foreach ($data->brokenIndirectReferenceIds as $value_5) {
                $values_4[] = $value_5;
            }
            $dataArray['brokenIndirectReferenceIds'] = $values_4;
        }
        if (array_key_exists('audit', get_object_vars($data)) && null !== ($data->audit ?? null)) {
            $value_6 = $data->audit;
            if (is_object($data->audit)) {
                $normalized = $this->normalizer->normalize($data->audit, 'json', $context);
                $value_6 = \is_iterable($normalized) ? new \PicturePark\API\Runtime\JsonObject($normalized) : $normalized;
            }
            $dataArray['audit'] = $value_6;
        }
        if (array_key_exists('activity', get_object_vars($data)) && null !== ($data->activity ?? null)) {
            $value_7 = $data->activity;
            if (is_object($data->activity)) {
                $normalized_1 = $this->normalizer->normalize($data->activity, 'json', $context);
                $value_7 = \is_iterable($normalized_1) ? new \PicturePark\API\Runtime\JsonObject($normalized_1) : $normalized_1;
            }
            $dataArray['activity'] = $value_7;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\PicturePark\API\Model\ListItemDetail::class => false];
    }
}