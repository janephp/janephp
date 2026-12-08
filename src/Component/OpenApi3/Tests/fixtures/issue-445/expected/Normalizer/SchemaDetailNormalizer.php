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
class SchemaDetailNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \PicturePark\API\Model\SchemaDetail::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \PicturePark\API\Model\SchemaDetail::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \PicturePark\API\Model\SchemaDetail();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \PicturePark\API\Model\SchemaDetail::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('system', $data) && \is_int($data['system'])) {
            $data['system'] = (bool) $data['system'];
        }
        if (\array_key_exists('viewForAll', $data) && \is_int($data['viewForAll'])) {
            $data['viewForAll'] = (bool) $data['viewForAll'];
        }
        if (\array_key_exists('id', $data)) {
            $object->id = $data['id'];
        }
        if (\array_key_exists('schemaNamespace', $data)) {
            $object->schemaNamespace = $data['schemaNamespace'];
        }
        if (\array_key_exists('parentSchemaId', $data) && $data['parentSchemaId'] !== null) {
            $object->parentSchemaId = $data['parentSchemaId'];
        }
        elseif (\array_key_exists('parentSchemaId', $data)) {
            $object->parentSchemaId = null;
        }
        if (\array_key_exists('types', $data)) {
            $values = [];
            foreach ($data['types'] as $value) {
                $values[] = $value;
            }
            $object->types = $values;
        }
        if (\array_key_exists('names', $data) && $data['names'] !== null) {
            $value_1 = $data['names'];
            if (is_array($data['names'])) {
                $values_1 = new \PicturePark\API\Runtime\JsonObject();
                foreach ($data['names'] as $key => $value_2) {
                    $values_1[$key] = $value_2;
                }
                $value_1 = $values_1;
            }
            $object->names = $value_1;
        }
        elseif (\array_key_exists('names', $data)) {
            $object->names = null;
        }
        if (\array_key_exists('descriptions', $data) && $data['descriptions'] !== null) {
            $value_3 = $data['descriptions'];
            if (is_array($data['descriptions'])) {
                $values_2 = new \PicturePark\API\Runtime\JsonObject();
                foreach ($data['descriptions'] as $key_1 => $value_4) {
                    $values_2[$key_1] = $value_4;
                }
                $value_3 = $values_2;
            }
            $object->descriptions = $value_3;
        }
        elseif (\array_key_exists('descriptions', $data)) {
            $object->descriptions = null;
        }
        if (\array_key_exists('layerSchemaIds', $data) && $data['layerSchemaIds'] !== null) {
            $values_3 = [];
            foreach ($data['layerSchemaIds'] as $value_5) {
                $values_3[] = $value_5;
            }
            $object->layerSchemaIds = $values_3;
        }
        elseif (\array_key_exists('layerSchemaIds', $data)) {
            $object->layerSchemaIds = null;
        }
        if (\array_key_exists('displayPatterns', $data)) {
            $values_4 = [];
            foreach ($data['displayPatterns'] as $value_6) {
                $values_4[] = $this->denormalizer->denormalize($value_6, \PicturePark\API\Model\DisplayPattern::class, 'json', $context);
            }
            $object->displayPatterns = $values_4;
        }
        if (\array_key_exists('fields', $data) && $data['fields'] !== null) {
            $values_5 = [];
            foreach ($data['fields'] as $value_7) {
                $values_5[] = $this->denormalizer->denormalize($value_7, \PicturePark\API\Model\FieldBase::class, 'json', $context);
            }
            $object->fields = $values_5;
        }
        elseif (\array_key_exists('fields', $data)) {
            $object->fields = null;
        }
        if (\array_key_exists('fieldsOverwrite', $data) && $data['fieldsOverwrite'] !== null) {
            $values_6 = [];
            foreach ($data['fieldsOverwrite'] as $value_8) {
                $values_6[] = $this->denormalizer->denormalize($value_8, \PicturePark\API\Model\FieldOverwriteBase::class, 'json', $context);
            }
            $object->fieldsOverwrite = $values_6;
        }
        elseif (\array_key_exists('fieldsOverwrite', $data)) {
            $object->fieldsOverwrite = null;
        }
        if (\array_key_exists('sort', $data) && $data['sort'] !== null) {
            $values_7 = [];
            foreach ($data['sort'] as $value_9) {
                $values_7[] = $this->denormalizer->denormalize($value_9, \PicturePark\API\Model\SortInfo::class, 'json', $context);
            }
            $object->sort = $values_7;
        }
        elseif (\array_key_exists('sort', $data)) {
            $object->sort = null;
        }
        if (\array_key_exists('aggregations', $data) && $data['aggregations'] !== null) {
            $values_8 = [];
            foreach ($data['aggregations'] as $value_10) {
                $values_8[] = $this->denormalizer->denormalize($value_10, \PicturePark\API\Model\AggregatorBase::class, 'json', $context);
            }
            $object->aggregations = $values_8;
        }
        elseif (\array_key_exists('aggregations', $data)) {
            $object->aggregations = null;
        }
        if (\array_key_exists('system', $data)) {
            $object->system = $data['system'];
        }
        if (\array_key_exists('ownerTokenId', $data)) {
            $object->ownerTokenId = $data['ownerTokenId'];
        }
        if (\array_key_exists('viewForAll', $data)) {
            $object->viewForAll = $data['viewForAll'];
        }
        if (\array_key_exists('schemaPermissionSetIds', $data) && $data['schemaPermissionSetIds'] !== null) {
            $values_9 = [];
            foreach ($data['schemaPermissionSetIds'] as $value_11) {
                $values_9[] = $value_11;
            }
            $object->schemaPermissionSetIds = $values_9;
        }
        elseif (\array_key_exists('schemaPermissionSetIds', $data)) {
            $object->schemaPermissionSetIds = null;
        }
        if (\array_key_exists('referencedInContentSchemaIds', $data) && $data['referencedInContentSchemaIds'] !== null) {
            $values_10 = [];
            foreach ($data['referencedInContentSchemaIds'] as $value_12) {
                $values_10[] = $value_12;
            }
            $object->referencedInContentSchemaIds = $values_10;
        }
        elseif (\array_key_exists('referencedInContentSchemaIds', $data)) {
            $object->referencedInContentSchemaIds = null;
        }
        if (\array_key_exists('descendantSchemaIds', $data) && $data['descendantSchemaIds'] !== null) {
            $values_11 = [];
            foreach ($data['descendantSchemaIds'] as $value_13) {
                $values_11[] = $value_13;
            }
            $object->descendantSchemaIds = $values_11;
        }
        elseif (\array_key_exists('descendantSchemaIds', $data)) {
            $object->descendantSchemaIds = null;
        }
        if (\array_key_exists('audit', $data) && $data['audit'] !== null) {
            $value_14 = $data['audit'];
            if (is_array($data['audit']) and \array_key_exists('creationDate', $data['audit']) and \array_key_exists('modificationDate', $data['audit'])) {
                $value_14 = $this->denormalizer->denormalize($data['audit'], \PicturePark\API\Model\UserAuditDetail::class, 'json', $context);
            }
            $object->audit = $value_14;
        }
        elseif (\array_key_exists('audit', $data)) {
            $object->audit = null;
        }
        if (\array_key_exists('searchFieldCount', $data) && $data['searchFieldCount'] !== null) {
            $value_15 = $data['searchFieldCount'];
            if (is_array($data['searchFieldCount']) and \array_key_exists('indexedField', $data['searchFieldCount']) and \array_key_exists('simpleSearchField', $data['searchFieldCount']) and \array_key_exists('sortableField', $data['searchFieldCount'])) {
                $value_15 = $this->denormalizer->denormalize($data['searchFieldCount'], \PicturePark\API\Model\SearchFieldCount::class, 'json', $context);
            }
            $object->searchFieldCount = $value_15;
        }
        elseif (\array_key_exists('searchFieldCount', $data)) {
            $object->searchFieldCount = null;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (!array_key_exists('id', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\PicturePark\API\Model\SchemaDetail::class, 'id');
        }
        $dataArray['id'] = $data->id;
        if (!array_key_exists('schemaNamespace', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\PicturePark\API\Model\SchemaDetail::class, 'schemaNamespace');
        }
        $dataArray['schemaNamespace'] = $data->schemaNamespace;
        if (array_key_exists('parentSchemaId', get_object_vars($data)) && null !== ($data->parentSchemaId ?? null)) {
            $dataArray['parentSchemaId'] = $data->parentSchemaId;
        }
        if (!array_key_exists('types', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\PicturePark\API\Model\SchemaDetail::class, 'types');
        }
        $values = null;
        if (null !== $data->types) {
            $values = [];
            foreach ($data->types as $value) {
                $values[] = $value;
            }
        }
        $dataArray['types'] = $values;
        if (array_key_exists('names', get_object_vars($data)) && null !== ($data->names ?? null)) {
            $value_1 = $data->names;
            if (is_iterable($data->names)) {
                $values_1 = new \PicturePark\API\Runtime\JsonObject();
                foreach ($data->names as $key => $value_2) {
                    $values_1[$key] = $value_2;
                }
                $value_1 = $values_1;
            }
            $dataArray['names'] = $value_1;
        }
        if (array_key_exists('descriptions', get_object_vars($data)) && null !== ($data->descriptions ?? null)) {
            $value_3 = $data->descriptions;
            if (is_iterable($data->descriptions)) {
                $values_2 = new \PicturePark\API\Runtime\JsonObject();
                foreach ($data->descriptions as $key_1 => $value_4) {
                    $values_2[$key_1] = $value_4;
                }
                $value_3 = $values_2;
            }
            $dataArray['descriptions'] = $value_3;
        }
        if (array_key_exists('layerSchemaIds', get_object_vars($data)) && null !== ($data->layerSchemaIds ?? null)) {
            $values_3 = [];
            foreach ($data->layerSchemaIds as $value_5) {
                $values_3[] = $value_5;
            }
            $dataArray['layerSchemaIds'] = $values_3;
        }
        if (!array_key_exists('displayPatterns', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\PicturePark\API\Model\SchemaDetail::class, 'displayPatterns');
        }
        $values_4 = null;
        if (null !== $data->displayPatterns) {
            $values_4 = [];
            foreach ($data->displayPatterns as $value_6) {
                $normalized = $value_6 === null ? null : $this->normalizer->normalize($value_6, 'json', $context);
                $values_4[] = \is_iterable($normalized) ? new \PicturePark\API\Runtime\JsonObject($normalized) : $normalized;
            }
        }
        $dataArray['displayPatterns'] = $values_4;
        if (array_key_exists('fields', get_object_vars($data)) && null !== ($data->fields ?? null)) {
            $values_5 = [];
            foreach ($data->fields as $value_7) {
                $normalized_1 = $value_7 === null ? null : $this->normalizer->normalize($value_7, 'json', $context);
                $values_5[] = \is_iterable($normalized_1) ? new \PicturePark\API\Runtime\JsonObject($normalized_1) : $normalized_1;
            }
            $dataArray['fields'] = $values_5;
        }
        if (array_key_exists('fieldsOverwrite', get_object_vars($data)) && null !== ($data->fieldsOverwrite ?? null)) {
            $values_6 = [];
            foreach ($data->fieldsOverwrite as $value_8) {
                $normalized_2 = $value_8 === null ? null : $this->normalizer->normalize($value_8, 'json', $context);
                $values_6[] = \is_iterable($normalized_2) ? new \PicturePark\API\Runtime\JsonObject($normalized_2) : $normalized_2;
            }
            $dataArray['fieldsOverwrite'] = $values_6;
        }
        if (array_key_exists('sort', get_object_vars($data)) && null !== ($data->sort ?? null)) {
            $values_7 = [];
            foreach ($data->sort as $value_9) {
                $normalized_3 = $value_9 === null ? null : $this->normalizer->normalize($value_9, 'json', $context);
                $values_7[] = \is_iterable($normalized_3) ? new \PicturePark\API\Runtime\JsonObject($normalized_3) : $normalized_3;
            }
            $dataArray['sort'] = $values_7;
        }
        if (array_key_exists('aggregations', get_object_vars($data)) && null !== ($data->aggregations ?? null)) {
            $values_8 = [];
            foreach ($data->aggregations as $value_10) {
                $normalized_4 = $value_10 === null ? null : $this->normalizer->normalize($value_10, 'json', $context);
                $values_8[] = \is_iterable($normalized_4) ? new \PicturePark\API\Runtime\JsonObject($normalized_4) : $normalized_4;
            }
            $dataArray['aggregations'] = $values_8;
        }
        if (!array_key_exists('system', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\PicturePark\API\Model\SchemaDetail::class, 'system');
        }
        $dataArray['system'] = $data->system;
        if (!array_key_exists('ownerTokenId', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\PicturePark\API\Model\SchemaDetail::class, 'ownerTokenId');
        }
        $dataArray['ownerTokenId'] = $data->ownerTokenId;
        if (!array_key_exists('viewForAll', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\PicturePark\API\Model\SchemaDetail::class, 'viewForAll');
        }
        $dataArray['viewForAll'] = $data->viewForAll;
        if (array_key_exists('schemaPermissionSetIds', get_object_vars($data)) && null !== ($data->schemaPermissionSetIds ?? null)) {
            $values_9 = [];
            foreach ($data->schemaPermissionSetIds as $value_11) {
                $values_9[] = $value_11;
            }
            $dataArray['schemaPermissionSetIds'] = $values_9;
        }
        if (array_key_exists('referencedInContentSchemaIds', get_object_vars($data)) && null !== ($data->referencedInContentSchemaIds ?? null)) {
            $values_10 = [];
            foreach ($data->referencedInContentSchemaIds as $value_12) {
                $values_10[] = $value_12;
            }
            $dataArray['referencedInContentSchemaIds'] = $values_10;
        }
        if (array_key_exists('descendantSchemaIds', get_object_vars($data)) && null !== ($data->descendantSchemaIds ?? null)) {
            $values_11 = [];
            foreach ($data->descendantSchemaIds as $value_13) {
                $values_11[] = $value_13;
            }
            $dataArray['descendantSchemaIds'] = $values_11;
        }
        if (array_key_exists('audit', get_object_vars($data)) && null !== ($data->audit ?? null)) {
            $value_14 = $data->audit;
            if (is_object($data->audit)) {
                $normalized_5 = $this->normalizer->normalize($data->audit, 'json', $context);
                $value_14 = \is_iterable($normalized_5) ? new \PicturePark\API\Runtime\JsonObject($normalized_5) : $normalized_5;
            }
            $dataArray['audit'] = $value_14;
        }
        if (array_key_exists('searchFieldCount', get_object_vars($data)) && null !== ($data->searchFieldCount ?? null)) {
            $value_15 = $data->searchFieldCount;
            if (is_object($data->searchFieldCount)) {
                $normalized_6 = $this->normalizer->normalize($data->searchFieldCount, 'json', $context);
                $value_15 = \is_iterable($normalized_6) ? new \PicturePark\API\Runtime\JsonObject($normalized_6) : $normalized_6;
            }
            $dataArray['searchFieldCount'] = $value_15;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\PicturePark\API\Model\SchemaDetail::class => false];
    }
}