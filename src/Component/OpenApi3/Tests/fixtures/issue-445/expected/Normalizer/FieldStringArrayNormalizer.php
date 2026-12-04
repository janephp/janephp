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
class FieldStringArrayNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \PicturePark\API\Model\FieldStringArray::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \PicturePark\API\Model\FieldStringArray::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \PicturePark\API\Model\FieldStringArray();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('boost', $data) && \is_int($data['boost'])) {
            $data['boost'] = (float) $data['boost'];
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
        if (\array_key_exists('multiLine', $data) && \is_int($data['multiLine'])) {
            $data['multiLine'] = (bool) $data['multiLine'];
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
        if (\array_key_exists('template', $data) && $data['template'] !== null) {
            $object->template = $data['template'];
            unset($data['template']);
        }
        elseif (\array_key_exists('template', $data)) {
            $object->template = null;
            unset($data['template']);
        }
        if (\array_key_exists('pattern', $data) && $data['pattern'] !== null) {
            $object->pattern = $data['pattern'];
            unset($data['pattern']);
        }
        elseif (\array_key_exists('pattern', $data)) {
            $object->pattern = null;
            unset($data['pattern']);
        }
        if (\array_key_exists('minimumLength', $data) && $data['minimumLength'] !== null) {
            $object->minimumLength = $data['minimumLength'];
            unset($data['minimumLength']);
        }
        elseif (\array_key_exists('minimumLength', $data)) {
            $object->minimumLength = null;
            unset($data['minimumLength']);
        }
        if (\array_key_exists('maximumLength', $data) && $data['maximumLength'] !== null) {
            $object->maximumLength = $data['maximumLength'];
            unset($data['maximumLength']);
        }
        elseif (\array_key_exists('maximumLength', $data)) {
            $object->maximumLength = null;
            unset($data['maximumLength']);
        }
        if (\array_key_exists('indexAnalyzers', $data) && $data['indexAnalyzers'] !== null) {
            $values_2 = [];
            foreach ($data['indexAnalyzers'] as $value_4) {
                $values_2[] = $this->denormalizer->denormalize($value_4, \PicturePark\API\Model\AnalyzerBase::class, 'json', $context);
            }
            $object->indexAnalyzers = $values_2;
            unset($data['indexAnalyzers']);
        }
        elseif (\array_key_exists('indexAnalyzers', $data)) {
            $object->indexAnalyzers = null;
            unset($data['indexAnalyzers']);
        }
        if (\array_key_exists('simpleSearchAnalyzers', $data) && $data['simpleSearchAnalyzers'] !== null) {
            $values_3 = [];
            foreach ($data['simpleSearchAnalyzers'] as $value_5) {
                $values_3[] = $this->denormalizer->denormalize($value_5, \PicturePark\API\Model\AnalyzerBase::class, 'json', $context);
            }
            $object->simpleSearchAnalyzers = $values_3;
            unset($data['simpleSearchAnalyzers']);
        }
        elseif (\array_key_exists('simpleSearchAnalyzers', $data)) {
            $object->simpleSearchAnalyzers = null;
            unset($data['simpleSearchAnalyzers']);
        }
        if (\array_key_exists('multiLine', $data)) {
            $object->multiLine = $data['multiLine'];
            unset($data['multiLine']);
        }
        if (\array_key_exists('grantedValues', $data) && $data['grantedValues'] !== null) {
            $values_4 = [];
            foreach ($data['grantedValues'] as $value_6) {
                $values_4[] = $value_6;
            }
            $object->grantedValues = $values_4;
            unset($data['grantedValues']);
        }
        elseif (\array_key_exists('grantedValues', $data)) {
            $object->grantedValues = null;
            unset($data['grantedValues']);
        }
        if (\array_key_exists('boost', $data)) {
            $object->boost = $data['boost'];
            unset($data['boost']);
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
        foreach ($data as $key_2 => $value_7) {
            if (preg_match('/.*/', (string) $key_2)) {
                $object[$key_2] = $value_7;
            }
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (!array_key_exists('id', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\PicturePark\API\Model\FieldStringArray::class, 'id');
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
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\PicturePark\API\Model\FieldStringArray::class, 'required');
        }
        $dataArray['required'] = $data->required;
        if (!array_key_exists('fixed', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\PicturePark\API\Model\FieldStringArray::class, 'fixed');
        }
        $dataArray['fixed'] = $data->fixed;
        if (!array_key_exists('index', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\PicturePark\API\Model\FieldStringArray::class, 'index');
        }
        $dataArray['index'] = $data->index;
        if (!array_key_exists('simpleSearch', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\PicturePark\API\Model\FieldStringArray::class, 'simpleSearch');
        }
        $dataArray['simpleSearch'] = $data->simpleSearch;
        if (!array_key_exists('sortable', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\PicturePark\API\Model\FieldStringArray::class, 'sortable');
        }
        $dataArray['sortable'] = $data->sortable;
        if (!array_key_exists('kind', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\PicturePark\API\Model\FieldStringArray::class, 'kind');
        }
        $dataArray['kind'] = $data->kind;
        if (array_key_exists('template', get_object_vars($data)) && null !== ($data->template ?? null)) {
            $dataArray['template'] = $data->template;
        }
        if (array_key_exists('pattern', get_object_vars($data)) && null !== ($data->pattern ?? null)) {
            $dataArray['pattern'] = $data->pattern;
        }
        if (array_key_exists('minimumLength', get_object_vars($data)) && null !== ($data->minimumLength ?? null)) {
            $dataArray['minimumLength'] = $data->minimumLength;
        }
        if (array_key_exists('maximumLength', get_object_vars($data)) && null !== ($data->maximumLength ?? null)) {
            $dataArray['maximumLength'] = $data->maximumLength;
        }
        if (array_key_exists('indexAnalyzers', get_object_vars($data)) && null !== ($data->indexAnalyzers ?? null)) {
            $values_2 = [];
            foreach ($data->indexAnalyzers as $value_4) {
                $normalized = $value_4 === null ? null : $this->normalizer->normalize($value_4, 'json', $context);
                $values_2[] = \is_iterable($normalized) ? new \PicturePark\API\Runtime\JsonObject($normalized) : $normalized;
            }
            $dataArray['indexAnalyzers'] = $values_2;
        }
        if (array_key_exists('simpleSearchAnalyzers', get_object_vars($data)) && null !== ($data->simpleSearchAnalyzers ?? null)) {
            $values_3 = [];
            foreach ($data->simpleSearchAnalyzers as $value_5) {
                $normalized_1 = $value_5 === null ? null : $this->normalizer->normalize($value_5, 'json', $context);
                $values_3[] = \is_iterable($normalized_1) ? new \PicturePark\API\Runtime\JsonObject($normalized_1) : $normalized_1;
            }
            $dataArray['simpleSearchAnalyzers'] = $values_3;
        }
        if (array_key_exists('multiLine', get_object_vars($data)) && null !== ($data->multiLine ?? null)) {
            $dataArray['multiLine'] = $data->multiLine;
        }
        if (array_key_exists('grantedValues', get_object_vars($data)) && null !== ($data->grantedValues ?? null)) {
            $values_4 = [];
            foreach ($data->grantedValues as $value_6) {
                $values_4[] = $value_6;
            }
            $dataArray['grantedValues'] = $values_4;
        }
        if (array_key_exists('boost', get_object_vars($data)) && null !== ($data->boost ?? null) && $data->boost !== 1.0) {
            $dataArray['boost'] = $data->boost;
        }
        if (array_key_exists('maximumItems', get_object_vars($data)) && null !== ($data->maximumItems ?? null)) {
            $dataArray['maximumItems'] = $data->maximumItems;
        }
        if (array_key_exists('minimumItems', get_object_vars($data)) && null !== ($data->minimumItems ?? null)) {
            $dataArray['minimumItems'] = $data->minimumItems;
        }
        foreach ($data->additionalPropertyEntries() as $key_2 => $value_7) {
            if (preg_match('/.*/', (string) $key_2)) {
                $dataArray[$key_2] = $value_7;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\PicturePark\API\Model\FieldStringArray::class => false];
    }
}