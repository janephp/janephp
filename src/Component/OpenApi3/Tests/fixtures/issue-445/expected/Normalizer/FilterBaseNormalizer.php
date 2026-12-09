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
class FilterBaseNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \PicturePark\API\Model\FilterBase::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \PicturePark\API\Model\FilterBase::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \PicturePark\API\Model\FilterBase();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \PicturePark\API\Model\FilterBase::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (array_key_exists('kind', $data) and 'AndFilter' === $data['kind']) {
            return $this->denormalizer->denormalize($data, 'PicturePark\API\Model\AndFilter', $format, $context);
        }
        if (array_key_exists('kind', $data) and 'OrFilter' === $data['kind']) {
            return $this->denormalizer->denormalize($data, 'PicturePark\API\Model\OrFilter', $format, $context);
        }
        if (array_key_exists('kind', $data) and 'NotFilter' === $data['kind']) {
            return $this->denormalizer->denormalize($data, 'PicturePark\API\Model\NotFilter', $format, $context);
        }
        if (array_key_exists('kind', $data) and 'DateRangeFilter' === $data['kind']) {
            return $this->denormalizer->denormalize($data, 'PicturePark\API\Model\DateRangeFilter', $format, $context);
        }
        if (array_key_exists('kind', $data) and 'ExistsFilter' === $data['kind']) {
            return $this->denormalizer->denormalize($data, 'PicturePark\API\Model\ExistsFilter', $format, $context);
        }
        if (array_key_exists('kind', $data) and 'GeoBoundingBoxFilter' === $data['kind']) {
            return $this->denormalizer->denormalize($data, 'PicturePark\API\Model\GeoBoundingBoxFilter', $format, $context);
        }
        if (array_key_exists('kind', $data) and 'GeoDistanceFilter' === $data['kind']) {
            return $this->denormalizer->denormalize($data, 'PicturePark\API\Model\GeoDistanceFilter', $format, $context);
        }
        if (array_key_exists('kind', $data) and 'NestedFilter' === $data['kind']) {
            return $this->denormalizer->denormalize($data, 'PicturePark\API\Model\NestedFilter', $format, $context);
        }
        if (array_key_exists('kind', $data) and 'NumericRangeFilter' === $data['kind']) {
            return $this->denormalizer->denormalize($data, 'PicturePark\API\Model\NumericRangeFilter', $format, $context);
        }
        if (array_key_exists('kind', $data) and 'PrefixFilter' === $data['kind']) {
            return $this->denormalizer->denormalize($data, 'PicturePark\API\Model\PrefixFilter', $format, $context);
        }
        if (array_key_exists('kind', $data) and 'TermFilter' === $data['kind']) {
            return $this->denormalizer->denormalize($data, 'PicturePark\API\Model\TermFilter', $format, $context);
        }
        if (array_key_exists('kind', $data) and 'TermsFilter' === $data['kind']) {
            return $this->denormalizer->denormalize($data, 'PicturePark\API\Model\TermsFilter', $format, $context);
        }
        if (array_key_exists('kind', $data) and 'AggregationFilter' === $data['kind']) {
            return $this->denormalizer->denormalize($data, 'PicturePark\API\Model\AggregationFilter', $format, $context);
        }
        if (array_key_exists('kind', $data) and 'ChildFilter' === $data['kind']) {
            return $this->denormalizer->denormalize($data, 'PicturePark\API\Model\ChildFilter', $format, $context);
        }
        if (array_key_exists('kind', $data) and 'ParentFilter' === $data['kind']) {
            return $this->denormalizer->denormalize($data, 'PicturePark\API\Model\ParentFilter', $format, $context);
        }
        if (\array_key_exists('kind', $data)) {
            $object->kind = $data['kind'];
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (null !== ($data->kind ?? null) and 'AndFilter' === $data->kind and $data instanceof \PicturePark\API\Model\AndFilter) {
            return $this->normalizer->normalize($data, $format, $context);
        }
        if (null !== ($data->kind ?? null) and 'OrFilter' === $data->kind and $data instanceof \PicturePark\API\Model\OrFilter) {
            return $this->normalizer->normalize($data, $format, $context);
        }
        if (null !== ($data->kind ?? null) and 'NotFilter' === $data->kind and $data instanceof \PicturePark\API\Model\NotFilter) {
            return $this->normalizer->normalize($data, $format, $context);
        }
        if (null !== ($data->kind ?? null) and 'DateRangeFilter' === $data->kind and $data instanceof \PicturePark\API\Model\DateRangeFilter) {
            return $this->normalizer->normalize($data, $format, $context);
        }
        if (null !== ($data->kind ?? null) and 'ExistsFilter' === $data->kind and $data instanceof \PicturePark\API\Model\ExistsFilter) {
            return $this->normalizer->normalize($data, $format, $context);
        }
        if (null !== ($data->kind ?? null) and 'GeoBoundingBoxFilter' === $data->kind and $data instanceof \PicturePark\API\Model\GeoBoundingBoxFilter) {
            return $this->normalizer->normalize($data, $format, $context);
        }
        if (null !== ($data->kind ?? null) and 'GeoDistanceFilter' === $data->kind and $data instanceof \PicturePark\API\Model\GeoDistanceFilter) {
            return $this->normalizer->normalize($data, $format, $context);
        }
        if (null !== ($data->kind ?? null) and 'NestedFilter' === $data->kind and $data instanceof \PicturePark\API\Model\NestedFilter) {
            return $this->normalizer->normalize($data, $format, $context);
        }
        if (null !== ($data->kind ?? null) and 'NumericRangeFilter' === $data->kind and $data instanceof \PicturePark\API\Model\NumericRangeFilter) {
            return $this->normalizer->normalize($data, $format, $context);
        }
        if (null !== ($data->kind ?? null) and 'PrefixFilter' === $data->kind and $data instanceof \PicturePark\API\Model\PrefixFilter) {
            return $this->normalizer->normalize($data, $format, $context);
        }
        if (null !== ($data->kind ?? null) and 'TermFilter' === $data->kind and $data instanceof \PicturePark\API\Model\TermFilter) {
            return $this->normalizer->normalize($data, $format, $context);
        }
        if (null !== ($data->kind ?? null) and 'TermsFilter' === $data->kind and $data instanceof \PicturePark\API\Model\TermsFilter) {
            return $this->normalizer->normalize($data, $format, $context);
        }
        if (null !== ($data->kind ?? null) and 'AggregationFilter' === $data->kind and $data instanceof \PicturePark\API\Model\AggregationFilter) {
            return $this->normalizer->normalize($data, $format, $context);
        }
        if (null !== ($data->kind ?? null) and 'ChildFilter' === $data->kind and $data instanceof \PicturePark\API\Model\ChildFilter) {
            return $this->normalizer->normalize($data, $format, $context);
        }
        if (null !== ($data->kind ?? null) and 'ParentFilter' === $data->kind and $data instanceof \PicturePark\API\Model\ParentFilter) {
            return $this->normalizer->normalize($data, $format, $context);
        }
        if (!array_key_exists('kind', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\PicturePark\API\Model\FilterBase::class, 'kind');
        }
        $dataArray['kind'] = $data->kind;
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\PicturePark\API\Model\FilterBase::class => false];
    }
}