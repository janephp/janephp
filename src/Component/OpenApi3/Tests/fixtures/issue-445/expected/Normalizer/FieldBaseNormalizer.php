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
class FieldBaseNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \PicturePark\API\Model\FieldBase::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \PicturePark\API\Model\FieldBase::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \PicturePark\API\Model\FieldBase();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \PicturePark\API\Model\FieldBase::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (array_key_exists('kind', $data) and 'FieldBoolean' === $data['kind']) {
            return $this->denormalizer->denormalize($data, 'PicturePark\API\Model\FieldBoolean', $format, $context);
        }
        if (array_key_exists('kind', $data) and 'FieldDate' === $data['kind']) {
            return $this->denormalizer->denormalize($data, 'PicturePark\API\Model\FieldDate', $format, $context);
        }
        if (array_key_exists('kind', $data) and 'FieldDateTime' === $data['kind']) {
            return $this->denormalizer->denormalize($data, 'PicturePark\API\Model\FieldDateTime', $format, $context);
        }
        if (array_key_exists('kind', $data) and 'FieldDateTimeArray' === $data['kind']) {
            return $this->denormalizer->denormalize($data, 'PicturePark\API\Model\FieldDateTimeArray', $format, $context);
        }
        if (array_key_exists('kind', $data) and 'FieldDecimal' === $data['kind']) {
            return $this->denormalizer->denormalize($data, 'PicturePark\API\Model\FieldDecimal', $format, $context);
        }
        if (array_key_exists('kind', $data) and 'FieldDictionary' === $data['kind']) {
            return $this->denormalizer->denormalize($data, 'PicturePark\API\Model\FieldDictionary', $format, $context);
        }
        if (array_key_exists('kind', $data) and 'FieldDictionaryArray' === $data['kind']) {
            return $this->denormalizer->denormalize($data, 'PicturePark\API\Model\FieldDictionaryArray', $format, $context);
        }
        if (array_key_exists('kind', $data) and 'FieldGeoPoint' === $data['kind']) {
            return $this->denormalizer->denormalize($data, 'PicturePark\API\Model\FieldGeoPoint', $format, $context);
        }
        if (array_key_exists('kind', $data) and 'FieldTrigger' === $data['kind']) {
            return $this->denormalizer->denormalize($data, 'PicturePark\API\Model\FieldTrigger', $format, $context);
        }
        if (array_key_exists('kind', $data) and 'FieldLong' === $data['kind']) {
            return $this->denormalizer->denormalize($data, 'PicturePark\API\Model\FieldLong', $format, $context);
        }
        if (array_key_exists('kind', $data) and 'FieldLongArray' === $data['kind']) {
            return $this->denormalizer->denormalize($data, 'PicturePark\API\Model\FieldLongArray', $format, $context);
        }
        if (array_key_exists('kind', $data) and 'FieldSingleFieldset' === $data['kind']) {
            return $this->denormalizer->denormalize($data, 'PicturePark\API\Model\FieldSingleFieldset', $format, $context);
        }
        if (array_key_exists('kind', $data) and 'FieldMultiFieldset' === $data['kind']) {
            return $this->denormalizer->denormalize($data, 'PicturePark\API\Model\FieldMultiFieldset', $format, $context);
        }
        if (array_key_exists('kind', $data) and 'FieldSingleTagbox' === $data['kind']) {
            return $this->denormalizer->denormalize($data, 'PicturePark\API\Model\FieldSingleTagbox', $format, $context);
        }
        if (array_key_exists('kind', $data) and 'FieldMultiTagbox' === $data['kind']) {
            return $this->denormalizer->denormalize($data, 'PicturePark\API\Model\FieldMultiTagbox', $format, $context);
        }
        if (array_key_exists('kind', $data) and 'FieldString' === $data['kind']) {
            return $this->denormalizer->denormalize($data, 'PicturePark\API\Model\FieldString', $format, $context);
        }
        if (array_key_exists('kind', $data) and 'FieldStringArray' === $data['kind']) {
            return $this->denormalizer->denormalize($data, 'PicturePark\API\Model\FieldStringArray', $format, $context);
        }
        if (array_key_exists('kind', $data) and 'FieldTranslatedString' === $data['kind']) {
            return $this->denormalizer->denormalize($data, 'PicturePark\API\Model\FieldTranslatedString', $format, $context);
        }
        if (array_key_exists('kind', $data) and 'FieldSingleRelation' === $data['kind']) {
            return $this->denormalizer->denormalize($data, 'PicturePark\API\Model\FieldSingleRelation', $format, $context);
        }
        if (array_key_exists('kind', $data) and 'FieldMultiRelation' === $data['kind']) {
            return $this->denormalizer->denormalize($data, 'PicturePark\API\Model\FieldMultiRelation', $format, $context);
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
        }
        if (\array_key_exists('indexId', $data) && $data['indexId'] !== null) {
            $object->indexId = $data['indexId'];
        }
        elseif (\array_key_exists('indexId', $data)) {
            $object->indexId = null;
        }
        if (\array_key_exists('fieldNamespace', $data) && $data['fieldNamespace'] !== null) {
            $object->fieldNamespace = $data['fieldNamespace'];
        }
        elseif (\array_key_exists('fieldNamespace', $data)) {
            $object->fieldNamespace = null;
        }
        if (\array_key_exists('names', $data) && $data['names'] !== null) {
            $value = $data['names'];
            if (is_array($data['names'])) {
                $values = new \PicturePark\API\Runtime\JsonObject();
                foreach ($data['names'] as $key => $value_1) {
                    $values[$key] = $value_1;
                }
                $value = $values;
            }
            $object->names = $value;
        }
        elseif (\array_key_exists('names', $data)) {
            $object->names = null;
        }
        if (\array_key_exists('descriptions', $data) && $data['descriptions'] !== null) {
            $value_2 = $data['descriptions'];
            if (is_array($data['descriptions'])) {
                $values_1 = new \PicturePark\API\Runtime\JsonObject();
                foreach ($data['descriptions'] as $key_1 => $value_3) {
                    $values_1[$key_1] = $value_3;
                }
                $value_2 = $values_1;
            }
            $object->descriptions = $value_2;
        }
        elseif (\array_key_exists('descriptions', $data)) {
            $object->descriptions = null;
        }
        if (\array_key_exists('required', $data)) {
            $object->required = $data['required'];
        }
        if (\array_key_exists('fixed', $data)) {
            $object->fixed = $data['fixed'];
        }
        if (\array_key_exists('index', $data)) {
            $object->index = $data['index'];
        }
        if (\array_key_exists('simpleSearch', $data)) {
            $object->simpleSearch = $data['simpleSearch'];
        }
        if (\array_key_exists('sortable', $data)) {
            $object->sortable = $data['sortable'];
        }
        if (\array_key_exists('kind', $data)) {
            $object->kind = $data['kind'];
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (null !== ($data->kind ?? null) and 'FieldBoolean' === $data->kind and $data instanceof \PicturePark\API\Model\FieldBoolean) {
            return $this->normalizer->normalize($data, $format, $context);
        }
        if (null !== ($data->kind ?? null) and 'FieldDate' === $data->kind and $data instanceof \PicturePark\API\Model\FieldDate) {
            return $this->normalizer->normalize($data, $format, $context);
        }
        if (null !== ($data->kind ?? null) and 'FieldDateTime' === $data->kind and $data instanceof \PicturePark\API\Model\FieldDateTime) {
            return $this->normalizer->normalize($data, $format, $context);
        }
        if (null !== ($data->kind ?? null) and 'FieldDateTimeArray' === $data->kind and $data instanceof \PicturePark\API\Model\FieldDateTimeArray) {
            return $this->normalizer->normalize($data, $format, $context);
        }
        if (null !== ($data->kind ?? null) and 'FieldDecimal' === $data->kind and $data instanceof \PicturePark\API\Model\FieldDecimal) {
            return $this->normalizer->normalize($data, $format, $context);
        }
        if (null !== ($data->kind ?? null) and 'FieldDictionary' === $data->kind and $data instanceof \PicturePark\API\Model\FieldDictionary) {
            return $this->normalizer->normalize($data, $format, $context);
        }
        if (null !== ($data->kind ?? null) and 'FieldDictionaryArray' === $data->kind and $data instanceof \PicturePark\API\Model\FieldDictionaryArray) {
            return $this->normalizer->normalize($data, $format, $context);
        }
        if (null !== ($data->kind ?? null) and 'FieldGeoPoint' === $data->kind and $data instanceof \PicturePark\API\Model\FieldGeoPoint) {
            return $this->normalizer->normalize($data, $format, $context);
        }
        if (null !== ($data->kind ?? null) and 'FieldTrigger' === $data->kind and $data instanceof \PicturePark\API\Model\FieldTrigger) {
            return $this->normalizer->normalize($data, $format, $context);
        }
        if (null !== ($data->kind ?? null) and 'FieldLong' === $data->kind and $data instanceof \PicturePark\API\Model\FieldLong) {
            return $this->normalizer->normalize($data, $format, $context);
        }
        if (null !== ($data->kind ?? null) and 'FieldLongArray' === $data->kind and $data instanceof \PicturePark\API\Model\FieldLongArray) {
            return $this->normalizer->normalize($data, $format, $context);
        }
        if (null !== ($data->kind ?? null) and 'FieldSingleFieldset' === $data->kind and $data instanceof \PicturePark\API\Model\FieldSingleFieldset) {
            return $this->normalizer->normalize($data, $format, $context);
        }
        if (null !== ($data->kind ?? null) and 'FieldMultiFieldset' === $data->kind and $data instanceof \PicturePark\API\Model\FieldMultiFieldset) {
            return $this->normalizer->normalize($data, $format, $context);
        }
        if (null !== ($data->kind ?? null) and 'FieldSingleTagbox' === $data->kind and $data instanceof \PicturePark\API\Model\FieldSingleTagbox) {
            return $this->normalizer->normalize($data, $format, $context);
        }
        if (null !== ($data->kind ?? null) and 'FieldMultiTagbox' === $data->kind and $data instanceof \PicturePark\API\Model\FieldMultiTagbox) {
            return $this->normalizer->normalize($data, $format, $context);
        }
        if (null !== ($data->kind ?? null) and 'FieldString' === $data->kind and $data instanceof \PicturePark\API\Model\FieldString) {
            return $this->normalizer->normalize($data, $format, $context);
        }
        if (null !== ($data->kind ?? null) and 'FieldStringArray' === $data->kind and $data instanceof \PicturePark\API\Model\FieldStringArray) {
            return $this->normalizer->normalize($data, $format, $context);
        }
        if (null !== ($data->kind ?? null) and 'FieldTranslatedString' === $data->kind and $data instanceof \PicturePark\API\Model\FieldTranslatedString) {
            return $this->normalizer->normalize($data, $format, $context);
        }
        if (null !== ($data->kind ?? null) and 'FieldSingleRelation' === $data->kind and $data instanceof \PicturePark\API\Model\FieldSingleRelation) {
            return $this->normalizer->normalize($data, $format, $context);
        }
        if (null !== ($data->kind ?? null) and 'FieldMultiRelation' === $data->kind and $data instanceof \PicturePark\API\Model\FieldMultiRelation) {
            return $this->normalizer->normalize($data, $format, $context);
        }
        if (!array_key_exists('id', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\PicturePark\API\Model\FieldBase::class, 'id');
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
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\PicturePark\API\Model\FieldBase::class, 'required');
        }
        $dataArray['required'] = $data->required;
        if (!array_key_exists('fixed', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\PicturePark\API\Model\FieldBase::class, 'fixed');
        }
        $dataArray['fixed'] = $data->fixed;
        if (!array_key_exists('index', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\PicturePark\API\Model\FieldBase::class, 'index');
        }
        $dataArray['index'] = $data->index;
        if (!array_key_exists('simpleSearch', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\PicturePark\API\Model\FieldBase::class, 'simpleSearch');
        }
        $dataArray['simpleSearch'] = $data->simpleSearch;
        if (!array_key_exists('sortable', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\PicturePark\API\Model\FieldBase::class, 'sortable');
        }
        $dataArray['sortable'] = $data->sortable;
        if (!array_key_exists('kind', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\PicturePark\API\Model\FieldBase::class, 'kind');
        }
        $dataArray['kind'] = $data->kind;
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\PicturePark\API\Model\FieldBase::class => false];
    }
}