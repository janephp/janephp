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
class FieldMultiRelationNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \PicturePark\API\Model\FieldMultiRelation::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \PicturePark\API\Model\FieldMultiRelation::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \PicturePark\API\Model\FieldMultiRelation();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('required', $data) && \is_int($data['required'])) {
            $data['required'] = (bool) $data['required'];
        }
        if (\array_key_exists('fixed', $data) && \is_int($data['fixed'])) {
            $data['fixed'] = (bool) $data['fixed'];
        }
        if (\array_key_exists('index', $data) && \is_int($data['index'])) {
            $data['index'] = (bool) $data['index'];
        }
        if (\array_key_exists('simpleSearch', $data) && \is_int($data['simpleSearch'])) {
            $data['simpleSearch'] = (bool) $data['simpleSearch'];
        }
        if (\array_key_exists('sortable', $data) && \is_int($data['sortable'])) {
            $data['sortable'] = (bool) $data['sortable'];
        }
        if (\array_key_exists('id', $data)) {
            $object->id = $data['id'];
            unset($data['id']);
        }
        if (\array_key_exists('indexId', $data) && $data['indexId'] !== null) {
            $object->indexId = $data['indexId'];
            unset($data['indexId']);
        }
        elseif (\array_key_exists('indexId', $data)) {
            $object->indexId = null;
            unset($data['indexId']);
        }
        if (\array_key_exists('fieldNamespace', $data) && $data['fieldNamespace'] !== null) {
            $object->fieldNamespace = $data['fieldNamespace'];
            unset($data['fieldNamespace']);
        }
        elseif (\array_key_exists('fieldNamespace', $data)) {
            $object->fieldNamespace = null;
            unset($data['fieldNamespace']);
        }
        if (\array_key_exists('names', $data) && $data['names'] !== null) {
            $value = $data['names'];
            if (is_array($data['names']) && $this->isOnlyNumericKeys($data['names'])) {
                $values = new \PicturePark\API\Runtime\JsonObject();
                foreach ($data['names'] as $key => $value_1) {
                    $values[$key] = $value_1;
                }
                $value = $values;
            }
            $object->names = $value;
            unset($data['names']);
        }
        elseif (\array_key_exists('names', $data)) {
            $object->names = null;
            unset($data['names']);
        }
        if (\array_key_exists('descriptions', $data) && $data['descriptions'] !== null) {
            $value_2 = $data['descriptions'];
            if (is_array($data['descriptions']) && $this->isOnlyNumericKeys($data['descriptions'])) {
                $values_1 = new \PicturePark\API\Runtime\JsonObject();
                foreach ($data['descriptions'] as $key_1 => $value_3) {
                    $values_1[$key_1] = $value_3;
                }
                $value_2 = $values_1;
            }
            $object->descriptions = $value_2;
            unset($data['descriptions']);
        }
        elseif (\array_key_exists('descriptions', $data)) {
            $object->descriptions = null;
            unset($data['descriptions']);
        }
        if (\array_key_exists('required', $data)) {
            $object->required = $data['required'];
            unset($data['required']);
        }
        if (\array_key_exists('fixed', $data)) {
            $object->fixed = $data['fixed'];
            unset($data['fixed']);
        }
        if (\array_key_exists('index', $data)) {
            $object->index = $data['index'];
            unset($data['index']);
        }
        if (\array_key_exists('simpleSearch', $data)) {
            $object->simpleSearch = $data['simpleSearch'];
            unset($data['simpleSearch']);
        }
        if (\array_key_exists('sortable', $data)) {
            $object->sortable = $data['sortable'];
            unset($data['sortable']);
        }
        if (\array_key_exists('kind', $data)) {
            $object->kind = $data['kind'];
            unset($data['kind']);
        }
        if (\array_key_exists('schemaId', $data)) {
            $object->schemaId = $data['schemaId'];
            unset($data['schemaId']);
        }
        if (\array_key_exists('schemaIndexingInfo', $data) && $data['schemaIndexingInfo'] !== null) {
            $value_4 = $data['schemaIndexingInfo'];
            if (is_array($data['schemaIndexingInfo'])) {
                $value_4 = $this->denormalizer->denormalize($data['schemaIndexingInfo'], \PicturePark\API\Model\SchemaIndexingInfo::class, 'json', $context);
            }
            $object->schemaIndexingInfo = $value_4;
            unset($data['schemaIndexingInfo']);
        }
        elseif (\array_key_exists('schemaIndexingInfo', $data)) {
            $object->schemaIndexingInfo = null;
            unset($data['schemaIndexingInfo']);
        }
        if (\array_key_exists('relationTypes', $data)) {
            $values_2 = [];
            foreach ($data['relationTypes'] as $value_5) {
                $values_2[] = $this->denormalizer->denormalize($value_5, \PicturePark\API\Model\RelationType::class, 'json', $context);
            }
            $object->relationTypes = $values_2;
            unset($data['relationTypes']);
        }
        if (\array_key_exists('maximumItems', $data) && $data['maximumItems'] !== null) {
            $object->maximumItems = $data['maximumItems'];
            unset($data['maximumItems']);
        }
        elseif (\array_key_exists('maximumItems', $data)) {
            $object->maximumItems = null;
            unset($data['maximumItems']);
        }
        if (\array_key_exists('minimumItems', $data) && $data['minimumItems'] !== null) {
            $object->minimumItems = $data['minimumItems'];
            unset($data['minimumItems']);
        }
        elseif (\array_key_exists('minimumItems', $data)) {
            $object->minimumItems = null;
            unset($data['minimumItems']);
        }
        foreach ($data as $key_2 => $value_6) {
            if (preg_match('/.*/', (string) $key_2)) {
                $object[$key_2] = $value_6;
            }
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (!array_key_exists('id', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\PicturePark\API\Model\FieldMultiRelation::class, 'id');
        }
        $dataArray['id'] = $data->id;
        if (array_key_exists('indexId', get_object_vars($data)) && null !== ($data->indexId ?? null)) {
            $dataArray['indexId'] = $data->indexId;
        }
        if (array_key_exists('fieldNamespace', get_object_vars($data)) && null !== ($data->fieldNamespace ?? null)) {
            $dataArray['fieldNamespace'] = $data->fieldNamespace;
        }
        if (array_key_exists('names', get_object_vars($data)) && null !== ($data->names ?? null)) {
            $value = $data->names;
            if (is_iterable($data->names)) {
                $values = new \PicturePark\API\Runtime\JsonObject();
                foreach ($data->names as $key => $value_1) {
                    $values[$key] = $value_1;
                }
                $value = $values;
            }
            $dataArray['names'] = $value;
        }
        if (array_key_exists('descriptions', get_object_vars($data)) && null !== ($data->descriptions ?? null)) {
            $value_2 = $data->descriptions;
            if (is_iterable($data->descriptions)) {
                $values_1 = new \PicturePark\API\Runtime\JsonObject();
                foreach ($data->descriptions as $key_1 => $value_3) {
                    $values_1[$key_1] = $value_3;
                }
                $value_2 = $values_1;
            }
            $dataArray['descriptions'] = $value_2;
        }
        if (!array_key_exists('required', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\PicturePark\API\Model\FieldMultiRelation::class, 'required');
        }
        $dataArray['required'] = $data->required;
        if (!array_key_exists('fixed', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\PicturePark\API\Model\FieldMultiRelation::class, 'fixed');
        }
        $dataArray['fixed'] = $data->fixed;
        if (!array_key_exists('index', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\PicturePark\API\Model\FieldMultiRelation::class, 'index');
        }
        $dataArray['index'] = $data->index;
        if (!array_key_exists('simpleSearch', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\PicturePark\API\Model\FieldMultiRelation::class, 'simpleSearch');
        }
        $dataArray['simpleSearch'] = $data->simpleSearch;
        if (!array_key_exists('sortable', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\PicturePark\API\Model\FieldMultiRelation::class, 'sortable');
        }
        $dataArray['sortable'] = $data->sortable;
        if (!array_key_exists('kind', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\PicturePark\API\Model\FieldMultiRelation::class, 'kind');
        }
        $dataArray['kind'] = $data->kind;
        if (!array_key_exists('schemaId', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\PicturePark\API\Model\FieldMultiRelation::class, 'schemaId');
        }
        $dataArray['schemaId'] = $data->schemaId;
        if (array_key_exists('schemaIndexingInfo', get_object_vars($data)) && null !== ($data->schemaIndexingInfo ?? null)) {
            $value_4 = $data->schemaIndexingInfo;
            if (is_object($data->schemaIndexingInfo)) {
                $normalized = $this->normalizer->normalize($data->schemaIndexingInfo, 'json', $context);
                $value_4 = \is_iterable($normalized) ? new \PicturePark\API\Runtime\JsonObject($normalized) : $normalized;
            }
            $dataArray['schemaIndexingInfo'] = $value_4;
        }
        if (!array_key_exists('relationTypes', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\PicturePark\API\Model\FieldMultiRelation::class, 'relationTypes');
        }
        $values_2 = null;
        if (null !== $data->relationTypes) {
            $values_2 = [];
            foreach ($data->relationTypes as $value_5) {
                $normalized_1 = $value_5 === null ? null : $this->normalizer->normalize($value_5, 'json', $context);
                $values_2[] = \is_iterable($normalized_1) ? new \PicturePark\API\Runtime\JsonObject($normalized_1) : $normalized_1;
            }
        }
        $dataArray['relationTypes'] = $values_2;
        if (array_key_exists('maximumItems', get_object_vars($data)) && null !== ($data->maximumItems ?? null)) {
            $dataArray['maximumItems'] = $data->maximumItems;
        }
        if (array_key_exists('minimumItems', get_object_vars($data)) && null !== ($data->minimumItems ?? null)) {
            $dataArray['minimumItems'] = $data->minimumItems;
        }
        foreach ($data->additionalPropertyEntries() as $key_2 => $value_6) {
            if (preg_match('/.*/', (string) $key_2)) {
                $dataArray[$key_2] = $value_6;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\PicturePark\API\Model\FieldMultiRelation::class => false];
    }
}