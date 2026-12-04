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
class ContentAggregationRequestNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \PicturePark\API\Model\ContentAggregationRequest::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \PicturePark\API\Model\ContentAggregationRequest::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \PicturePark\API\Model\ContentAggregationRequest();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('searchString', $data) && $data['searchString'] !== null) {
            $object->searchString = $data['searchString'];
            unset($data['searchString']);
        }
        elseif (\array_key_exists('searchString', $data)) {
            $object->searchString = null;
            unset($data['searchString']);
        }
        if (\array_key_exists('searchBehaviors', $data) && $data['searchBehaviors'] !== null) {
            $values = [];
            foreach ($data['searchBehaviors'] as $value) {
                $values[] = $value;
            }
            $object->searchBehaviors = $values;
            unset($data['searchBehaviors']);
        }
        elseif (\array_key_exists('searchBehaviors', $data)) {
            $object->searchBehaviors = null;
            unset($data['searchBehaviors']);
        }
        if (\array_key_exists('filter', $data) && $data['filter'] !== null) {
            $value_1 = $data['filter'];
            if (is_array($data['filter']) and \array_key_exists('kind', $data['filter'])) {
                $value_1 = $this->denormalizer->denormalize($data['filter'], \PicturePark\API\Model\FilterBase::class, 'json', $context);
            }
            $object->filter = $value_1;
            unset($data['filter']);
        }
        elseif (\array_key_exists('filter', $data)) {
            $object->filter = null;
            unset($data['filter']);
        }
        if (\array_key_exists('aggregationFilters', $data) && $data['aggregationFilters'] !== null) {
            $values_1 = [];
            foreach ($data['aggregationFilters'] as $value_2) {
                $values_1[] = $this->denormalizer->denormalize($value_2, \PicturePark\API\Model\AggregationFilter::class, 'json', $context);
            }
            $object->aggregationFilters = $values_1;
            unset($data['aggregationFilters']);
        }
        elseif (\array_key_exists('aggregationFilters', $data)) {
            $object->aggregationFilters = null;
            unset($data['aggregationFilters']);
        }
        if (\array_key_exists('channelId', $data) && $data['channelId'] !== null) {
            $object->channelId = $data['channelId'];
            unset($data['channelId']);
        }
        elseif (\array_key_exists('channelId', $data)) {
            $object->channelId = null;
            unset($data['channelId']);
        }
        if (\array_key_exists('searchLanguages', $data) && $data['searchLanguages'] !== null) {
            $values_2 = [];
            foreach ($data['searchLanguages'] as $value_3) {
                $values_2[] = $value_3;
            }
            $object->searchLanguages = $values_2;
            unset($data['searchLanguages']);
        }
        elseif (\array_key_exists('searchLanguages', $data)) {
            $object->searchLanguages = null;
            unset($data['searchLanguages']);
        }
        if (\array_key_exists('collectionId', $data) && $data['collectionId'] !== null) {
            $object->collectionId = $data['collectionId'];
            unset($data['collectionId']);
        }
        elseif (\array_key_exists('collectionId', $data)) {
            $object->collectionId = null;
            unset($data['collectionId']);
        }
        if (\array_key_exists('lifeCycleFilter', $data)) {
            $value_4 = $data['lifeCycleFilter'];
            if (is_string($data['lifeCycleFilter'])) {
                $value_4 = $data['lifeCycleFilter'];
            }
            $object->lifeCycleFilter = $value_4;
            unset($data['lifeCycleFilter']);
        }
        if (\array_key_exists('brokenDependenciesFilter', $data)) {
            $value_5 = $data['brokenDependenciesFilter'];
            if (is_string($data['brokenDependenciesFilter'])) {
                $value_5 = $data['brokenDependenciesFilter'];
            }
            $object->brokenDependenciesFilter = $value_5;
            unset($data['brokenDependenciesFilter']);
        }
        if (\array_key_exists('searchType', $data)) {
            $value_6 = $data['searchType'];
            if (is_string($data['searchType'])) {
                $value_6 = $data['searchType'];
            }
            $object->searchType = $value_6;
            unset($data['searchType']);
        }
        if (\array_key_exists('aggregators', $data)) {
            $values_3 = [];
            foreach ($data['aggregators'] as $value_7) {
                $values_3[] = $this->denormalizer->denormalize($value_7, \PicturePark\API\Model\AggregatorBase::class, 'json', $context);
            }
            $object->aggregators = $values_3;
            unset($data['aggregators']);
        }
        foreach ($data as $key => $value_8) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value_8;
            }
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('searchString', get_object_vars($data)) && null !== ($data->searchString ?? null)) {
            $dataArray['searchString'] = $data->searchString;
        }
        if (array_key_exists('searchBehaviors', get_object_vars($data)) && null !== ($data->searchBehaviors ?? null)) {
            $values = [];
            foreach ($data->searchBehaviors as $value) {
                $values[] = $value;
            }
            $dataArray['searchBehaviors'] = $values;
        }
        if (array_key_exists('filter', get_object_vars($data)) && null !== ($data->filter ?? null)) {
            $value_1 = $data->filter;
            if (is_object($data->filter)) {
                $normalized = $this->normalizer->normalize($data->filter, 'json', $context);
                $value_1 = \is_iterable($normalized) ? new \PicturePark\API\Runtime\JsonObject($normalized) : $normalized;
            }
            $dataArray['filter'] = $value_1;
        }
        if (array_key_exists('aggregationFilters', get_object_vars($data)) && null !== ($data->aggregationFilters ?? null)) {
            $values_1 = [];
            foreach ($data->aggregationFilters as $value_2) {
                $normalized_1 = $value_2 === null ? null : $this->normalizer->normalize($value_2, 'json', $context);
                $values_1[] = \is_iterable($normalized_1) ? new \PicturePark\API\Runtime\JsonObject($normalized_1) : $normalized_1;
            }
            $dataArray['aggregationFilters'] = $values_1;
        }
        if (array_key_exists('channelId', get_object_vars($data)) && null !== ($data->channelId ?? null)) {
            $dataArray['channelId'] = $data->channelId;
        }
        if (array_key_exists('searchLanguages', get_object_vars($data)) && null !== ($data->searchLanguages ?? null)) {
            $values_2 = [];
            foreach ($data->searchLanguages as $value_3) {
                $values_2[] = $value_3;
            }
            $dataArray['searchLanguages'] = $values_2;
        }
        if (array_key_exists('collectionId', get_object_vars($data)) && null !== ($data->collectionId ?? null)) {
            $dataArray['collectionId'] = $data->collectionId;
        }
        if (!array_key_exists('lifeCycleFilter', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\PicturePark\API\Model\ContentAggregationRequest::class, 'lifeCycleFilter');
        }
        $value_4 = $data->lifeCycleFilter;
        if (is_string($data->lifeCycleFilter)) {
            $value_4 = $data->lifeCycleFilter;
        }
        $dataArray['lifeCycleFilter'] = $value_4;
        if (!array_key_exists('brokenDependenciesFilter', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\PicturePark\API\Model\ContentAggregationRequest::class, 'brokenDependenciesFilter');
        }
        $value_5 = $data->brokenDependenciesFilter;
        if (is_string($data->brokenDependenciesFilter)) {
            $value_5 = $data->brokenDependenciesFilter;
        }
        $dataArray['brokenDependenciesFilter'] = $value_5;
        if (!array_key_exists('searchType', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\PicturePark\API\Model\ContentAggregationRequest::class, 'searchType');
        }
        $value_6 = $data->searchType;
        if (is_string($data->searchType)) {
            $value_6 = $data->searchType;
        }
        $dataArray['searchType'] = $value_6;
        if (!array_key_exists('aggregators', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\PicturePark\API\Model\ContentAggregationRequest::class, 'aggregators');
        }
        $values_3 = null;
        if (null !== $data->aggregators) {
            $values_3 = [];
            foreach ($data->aggregators as $value_7) {
                $normalized_2 = $value_7 === null ? null : $this->normalizer->normalize($value_7, 'json', $context);
                $values_3[] = \is_iterable($normalized_2) ? new \PicturePark\API\Runtime\JsonObject($normalized_2) : $normalized_2;
            }
        }
        $dataArray['aggregators'] = $values_3;
        foreach ($data->additionalPropertyEntries() as $key => $value_8) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_8;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\PicturePark\API\Model\ContentAggregationRequest::class => false];
    }
}