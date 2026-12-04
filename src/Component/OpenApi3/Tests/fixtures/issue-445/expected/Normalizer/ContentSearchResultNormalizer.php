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
class ContentSearchResultNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \PicturePark\API\Model\ContentSearchResult::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \PicturePark\API\Model\ContentSearchResult::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \PicturePark\API\Model\ContentSearchResult();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('isSearchStringRewritten', $data) && \is_int($data['isSearchStringRewritten'])) {
            $data['isSearchStringRewritten'] = (bool) $data['isSearchStringRewritten'];
        }
        if (\array_key_exists('totalResults', $data)) {
            $object->totalResults = $data['totalResults'];
            unset($data['totalResults']);
        }
        if (\array_key_exists('results', $data)) {
            $values = [];
            foreach ($data['results'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \PicturePark\API\Model\Content::class, 'json', $context);
            }
            $object->results = $values;
            unset($data['results']);
        }
        if (\array_key_exists('elapsedMilliseconds', $data)) {
            $object->elapsedMilliseconds = $data['elapsedMilliseconds'];
            unset($data['elapsedMilliseconds']);
        }
        if (\array_key_exists('pageToken', $data) && $data['pageToken'] !== null) {
            $object->pageToken = $data['pageToken'];
            unset($data['pageToken']);
        }
        elseif (\array_key_exists('pageToken', $data)) {
            $object->pageToken = null;
            unset($data['pageToken']);
        }
        if (\array_key_exists('searchString', $data) && $data['searchString'] !== null) {
            $object->searchString = $data['searchString'];
            unset($data['searchString']);
        }
        elseif (\array_key_exists('searchString', $data)) {
            $object->searchString = null;
            unset($data['searchString']);
        }
        if (\array_key_exists('isSearchStringRewritten', $data)) {
            $object->isSearchStringRewritten = $data['isSearchStringRewritten'];
            unset($data['isSearchStringRewritten']);
        }
        if (\array_key_exists('queryDebugInformation', $data) && $data['queryDebugInformation'] !== null) {
            $values_1 = [];
            foreach ($data['queryDebugInformation'] as $value_1) {
                $values_1[] = $this->denormalizer->denormalize($value_1, \PicturePark\API\Model\QueryDebugInformation::class, 'json', $context);
            }
            $object->queryDebugInformation = $values_1;
            unset($data['queryDebugInformation']);
        }
        elseif (\array_key_exists('queryDebugInformation', $data)) {
            $object->queryDebugInformation = null;
            unset($data['queryDebugInformation']);
        }
        if (\array_key_exists('aggregationResults', $data) && $data['aggregationResults'] !== null) {
            $values_2 = [];
            foreach ($data['aggregationResults'] as $value_2) {
                $values_2[] = $this->denormalizer->denormalize($value_2, \PicturePark\API\Model\AggregationResult::class, 'json', $context);
            }
            $object->aggregationResults = $values_2;
            unset($data['aggregationResults']);
        }
        elseif (\array_key_exists('aggregationResults', $data)) {
            $object->aggregationResults = null;
            unset($data['aggregationResults']);
        }
        if (\array_key_exists('rightsAggregationsCounts', $data) && $data['rightsAggregationsCounts'] !== null) {
            $values_3 = [];
            foreach ($data['rightsAggregationsCounts'] as $value_3) {
                $values_3[] = $this->denormalizer->denormalize($value_3, \PicturePark\API\Model\ContentRightAggregationCount::class, 'json', $context);
            }
            $object->rightsAggregationsCounts = $values_3;
            unset($data['rightsAggregationsCounts']);
        }
        elseif (\array_key_exists('rightsAggregationsCounts', $data)) {
            $object->rightsAggregationsCounts = null;
            unset($data['rightsAggregationsCounts']);
        }
        foreach ($data as $key => $value_4) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value_4;
            }
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (!array_key_exists('totalResults', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\PicturePark\API\Model\ContentSearchResult::class, 'totalResults');
        }
        $dataArray['totalResults'] = $data->totalResults;
        if (!array_key_exists('results', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\PicturePark\API\Model\ContentSearchResult::class, 'results');
        }
        $values = null;
        if (null !== $data->results) {
            $values = [];
            foreach ($data->results as $value) {
                $normalized = $value === null ? null : $this->normalizer->normalize($value, 'json', $context);
                $values[] = \is_iterable($normalized) ? new \PicturePark\API\Runtime\JsonObject($normalized) : $normalized;
            }
        }
        $dataArray['results'] = $values;
        if (!array_key_exists('elapsedMilliseconds', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\PicturePark\API\Model\ContentSearchResult::class, 'elapsedMilliseconds');
        }
        $dataArray['elapsedMilliseconds'] = $data->elapsedMilliseconds;
        if (array_key_exists('pageToken', get_object_vars($data)) && null !== ($data->pageToken ?? null)) {
            $dataArray['pageToken'] = $data->pageToken;
        }
        if (array_key_exists('searchString', get_object_vars($data)) && null !== ($data->searchString ?? null)) {
            $dataArray['searchString'] = $data->searchString;
        }
        if (array_key_exists('isSearchStringRewritten', get_object_vars($data)) && null !== ($data->isSearchStringRewritten ?? null)) {
            $dataArray['isSearchStringRewritten'] = $data->isSearchStringRewritten;
        }
        if (array_key_exists('queryDebugInformation', get_object_vars($data)) && null !== ($data->queryDebugInformation ?? null)) {
            $values_1 = [];
            foreach ($data->queryDebugInformation as $value_1) {
                $normalized_1 = $value_1 === null ? null : $this->normalizer->normalize($value_1, 'json', $context);
                $values_1[] = \is_iterable($normalized_1) ? new \PicturePark\API\Runtime\JsonObject($normalized_1) : $normalized_1;
            }
            $dataArray['queryDebugInformation'] = $values_1;
        }
        if (array_key_exists('aggregationResults', get_object_vars($data)) && null !== ($data->aggregationResults ?? null)) {
            $values_2 = [];
            foreach ($data->aggregationResults as $value_2) {
                $normalized_2 = $value_2 === null ? null : $this->normalizer->normalize($value_2, 'json', $context);
                $values_2[] = \is_iterable($normalized_2) ? new \PicturePark\API\Runtime\JsonObject($normalized_2) : $normalized_2;
            }
            $dataArray['aggregationResults'] = $values_2;
        }
        if (array_key_exists('rightsAggregationsCounts', get_object_vars($data)) && null !== ($data->rightsAggregationsCounts ?? null)) {
            $values_3 = [];
            foreach ($data->rightsAggregationsCounts as $value_3) {
                $normalized_3 = $value_3 === null ? null : $this->normalizer->normalize($value_3, 'json', $context);
                $values_3[] = \is_iterable($normalized_3) ? new \PicturePark\API\Runtime\JsonObject($normalized_3) : $normalized_3;
            }
            $dataArray['rightsAggregationsCounts'] = $values_3;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value_4) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_4;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\PicturePark\API\Model\ContentSearchResult::class => false];
    }
}