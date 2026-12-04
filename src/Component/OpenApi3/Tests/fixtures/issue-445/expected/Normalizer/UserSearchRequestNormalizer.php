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
class UserSearchRequestNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \PicturePark\API\Model\UserSearchRequest::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \PicturePark\API\Model\UserSearchRequest::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \PicturePark\API\Model\UserSearchRequest();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('includeServiceUser', $data) && \is_int($data['includeServiceUser'])) {
            $data['includeServiceUser'] = (bool) $data['includeServiceUser'];
        }
        if (\array_key_exists('editableOnly', $data) && \is_int($data['editableOnly'])) {
            $data['editableOnly'] = (bool) $data['editableOnly'];
        }
        if (\array_key_exists('debugMode', $data) && \is_int($data['debugMode'])) {
            $data['debugMode'] = (bool) $data['debugMode'];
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
        if (\array_key_exists('lifeCycleFilter', $data)) {
            $value_2 = $data['lifeCycleFilter'];
            if (is_string($data['lifeCycleFilter'])) {
                $value_2 = $data['lifeCycleFilter'];
            }
            $object->lifeCycleFilter = $value_2;
            unset($data['lifeCycleFilter']);
        }
        if (\array_key_exists('userRightsFilter', $data) && $data['userRightsFilter'] !== null) {
            $values_1 = [];
            foreach ($data['userRightsFilter'] as $value_3) {
                $values_1[] = $value_3;
            }
            $object->userRightsFilter = $values_1;
            unset($data['userRightsFilter']);
        }
        elseif (\array_key_exists('userRightsFilter', $data)) {
            $object->userRightsFilter = null;
            unset($data['userRightsFilter']);
        }
        if (\array_key_exists('aggregationFilters', $data) && $data['aggregationFilters'] !== null) {
            $values_2 = [];
            foreach ($data['aggregationFilters'] as $value_4) {
                $values_2[] = $this->denormalizer->denormalize($value_4, \PicturePark\API\Model\AggregationFilter::class, 'json', $context);
            }
            $object->aggregationFilters = $values_2;
            unset($data['aggregationFilters']);
        }
        elseif (\array_key_exists('aggregationFilters', $data)) {
            $object->aggregationFilters = null;
            unset($data['aggregationFilters']);
        }
        if (\array_key_exists('includeServiceUser', $data)) {
            $object->includeServiceUser = $data['includeServiceUser'];
            unset($data['includeServiceUser']);
        }
        if (\array_key_exists('editableOnly', $data)) {
            $object->editableOnly = $data['editableOnly'];
            unset($data['editableOnly']);
        }
        if (\array_key_exists('sort', $data) && $data['sort'] !== null) {
            $values_3 = [];
            foreach ($data['sort'] as $value_5) {
                $values_3[] = $this->denormalizer->denormalize($value_5, \PicturePark\API\Model\SortInfo::class, 'json', $context);
            }
            $object->sort = $values_3;
            unset($data['sort']);
        }
        elseif (\array_key_exists('sort', $data)) {
            $object->sort = null;
            unset($data['sort']);
        }
        if (\array_key_exists('limit', $data)) {
            $object->limit = $data['limit'];
            unset($data['limit']);
        }
        if (\array_key_exists('pageToken', $data) && $data['pageToken'] !== null) {
            $object->pageToken = $data['pageToken'];
            unset($data['pageToken']);
        }
        elseif (\array_key_exists('pageToken', $data)) {
            $object->pageToken = null;
            unset($data['pageToken']);
        }
        if (\array_key_exists('debugMode', $data)) {
            $object->debugMode = $data['debugMode'];
            unset($data['debugMode']);
        }
        if (\array_key_exists('aggregators', $data) && $data['aggregators'] !== null) {
            $values_4 = [];
            foreach ($data['aggregators'] as $value_6) {
                $values_4[] = $this->denormalizer->denormalize($value_6, \PicturePark\API\Model\AggregatorBase::class, 'json', $context);
            }
            $object->aggregators = $values_4;
            unset($data['aggregators']);
        }
        elseif (\array_key_exists('aggregators', $data)) {
            $object->aggregators = null;
            unset($data['aggregators']);
        }
        foreach ($data as $key => $value_7) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value_7;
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
        if (!array_key_exists('lifeCycleFilter', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\PicturePark\API\Model\UserSearchRequest::class, 'lifeCycleFilter');
        }
        $value_2 = $data->lifeCycleFilter;
        if (is_string($data->lifeCycleFilter)) {
            $value_2 = $data->lifeCycleFilter;
        }
        $dataArray['lifeCycleFilter'] = $value_2;
        if (array_key_exists('userRightsFilter', get_object_vars($data)) && null !== ($data->userRightsFilter ?? null)) {
            $values_1 = [];
            foreach ($data->userRightsFilter as $value_3) {
                $values_1[] = $value_3;
            }
            $dataArray['userRightsFilter'] = $values_1;
        }
        if (array_key_exists('aggregationFilters', get_object_vars($data)) && null !== ($data->aggregationFilters ?? null)) {
            $values_2 = [];
            foreach ($data->aggregationFilters as $value_4) {
                $normalized_1 = $value_4 === null ? null : $this->normalizer->normalize($value_4, 'json', $context);
                $values_2[] = \is_iterable($normalized_1) ? new \PicturePark\API\Runtime\JsonObject($normalized_1) : $normalized_1;
            }
            $dataArray['aggregationFilters'] = $values_2;
        }
        if (!array_key_exists('includeServiceUser', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\PicturePark\API\Model\UserSearchRequest::class, 'includeServiceUser');
        }
        $dataArray['includeServiceUser'] = $data->includeServiceUser;
        if (!array_key_exists('editableOnly', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\PicturePark\API\Model\UserSearchRequest::class, 'editableOnly');
        }
        $dataArray['editableOnly'] = $data->editableOnly;
        if (array_key_exists('sort', get_object_vars($data)) && null !== ($data->sort ?? null)) {
            $values_3 = [];
            foreach ($data->sort as $value_5) {
                $normalized_2 = $value_5 === null ? null : $this->normalizer->normalize($value_5, 'json', $context);
                $values_3[] = \is_iterable($normalized_2) ? new \PicturePark\API\Runtime\JsonObject($normalized_2) : $normalized_2;
            }
            $dataArray['sort'] = $values_3;
        }
        if (array_key_exists('limit', get_object_vars($data)) && null !== ($data->limit ?? null) && $data->limit !== 30) {
            $dataArray['limit'] = $data->limit;
        }
        if (array_key_exists('pageToken', get_object_vars($data)) && null !== ($data->pageToken ?? null)) {
            $dataArray['pageToken'] = $data->pageToken;
        }
        if (array_key_exists('debugMode', get_object_vars($data)) && null !== ($data->debugMode ?? null) && $data->debugMode !== false) {
            $dataArray['debugMode'] = $data->debugMode;
        }
        if (array_key_exists('aggregators', get_object_vars($data)) && null !== ($data->aggregators ?? null)) {
            $values_4 = [];
            foreach ($data->aggregators as $value_6) {
                $normalized_3 = $value_6 === null ? null : $this->normalizer->normalize($value_6, 'json', $context);
                $values_4[] = \is_iterable($normalized_3) ? new \PicturePark\API\Runtime\JsonObject($normalized_3) : $normalized_3;
            }
            $dataArray['aggregators'] = $values_4;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value_7) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_7;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\PicturePark\API\Model\UserSearchRequest::class => false];
    }
}