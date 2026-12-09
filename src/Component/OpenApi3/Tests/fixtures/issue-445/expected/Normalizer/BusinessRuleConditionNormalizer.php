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
class BusinessRuleConditionNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \PicturePark\API\Model\BusinessRuleCondition::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \PicturePark\API\Model\BusinessRuleCondition::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \PicturePark\API\Model\BusinessRuleCondition();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \PicturePark\API\Model\BusinessRuleCondition::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (array_key_exists('kind', $data) and 'BooleanCondition' === $data['kind']) {
            return $this->denormalizer->denormalize($data, 'PicturePark\API\Model\BooleanCondition', $format, $context);
        }
        if (array_key_exists('kind', $data) and 'AndCondition' === $data['kind']) {
            return $this->denormalizer->denormalize($data, 'PicturePark\API\Model\AndCondition', $format, $context);
        }
        if (array_key_exists('kind', $data) and 'OrCondition' === $data['kind']) {
            return $this->denormalizer->denormalize($data, 'PicturePark\API\Model\OrCondition', $format, $context);
        }
        if (array_key_exists('kind', $data) and 'LayerAssignedCondition' === $data['kind']) {
            return $this->denormalizer->denormalize($data, 'PicturePark\API\Model\LayerAssignedCondition', $format, $context);
        }
        if (array_key_exists('kind', $data) and 'LayerUnassignedCondition' === $data['kind']) {
            return $this->denormalizer->denormalize($data, 'PicturePark\API\Model\LayerUnassignedCondition', $format, $context);
        }
        if (array_key_exists('kind', $data) and 'ContentPermissionSetAssignedCondition' === $data['kind']) {
            return $this->denormalizer->denormalize($data, 'PicturePark\API\Model\ContentPermissionSetAssignedCondition', $format, $context);
        }
        if (array_key_exists('kind', $data) and 'ContentPermissionSetUnassignedCondition' === $data['kind']) {
            return $this->denormalizer->denormalize($data, 'PicturePark\API\Model\ContentPermissionSetUnassignedCondition', $format, $context);
        }
        if (array_key_exists('kind', $data) and 'FieldValueChangedCondition' === $data['kind']) {
            return $this->denormalizer->denormalize($data, 'PicturePark\API\Model\FieldValueChangedCondition', $format, $context);
        }
        if (array_key_exists('kind', $data) and 'MatchRegexCondition' === $data['kind']) {
            return $this->denormalizer->denormalize($data, 'PicturePark\API\Model\MatchRegexCondition', $format, $context);
        }
        if (array_key_exists('kind', $data) and 'TagboxItemAssignedCondition' === $data['kind']) {
            return $this->denormalizer->denormalize($data, 'PicturePark\API\Model\TagboxItemAssignedCondition', $format, $context);
        }
        if (array_key_exists('kind', $data) and 'TagboxItemUnassignedCondition' === $data['kind']) {
            return $this->denormalizer->denormalize($data, 'PicturePark\API\Model\TagboxItemUnassignedCondition', $format, $context);
        }
        if (array_key_exists('kind', $data) and 'ContentSchemaCondition' === $data['kind']) {
            return $this->denormalizer->denormalize($data, 'PicturePark\API\Model\ContentSchemaCondition', $format, $context);
        }
        if (array_key_exists('kind', $data) and 'NumberCompareCondition' === $data['kind']) {
            return $this->denormalizer->denormalize($data, 'PicturePark\API\Model\NumberCompareCondition', $format, $context);
        }
        if (array_key_exists('kind', $data) and 'ContentRelationItemAssignedCondition' === $data['kind']) {
            return $this->denormalizer->denormalize($data, 'PicturePark\API\Model\ContentRelationItemAssignedCondition', $format, $context);
        }
        if (array_key_exists('kind', $data) and 'ContentRelationItemUnassignedCondition' === $data['kind']) {
            return $this->denormalizer->denormalize($data, 'PicturePark\API\Model\ContentRelationItemUnassignedCondition', $format, $context);
        }
        if (array_key_exists('kind', $data) and 'GeoPointWithinPolygonCondition' === $data['kind']) {
            return $this->denormalizer->denormalize($data, 'PicturePark\API\Model\GeoPointWithinPolygonCondition', $format, $context);
        }
        if (array_key_exists('kind', $data) and 'ContentPermissionSetsChangedCondition' === $data['kind']) {
            return $this->denormalizer->denormalize($data, 'PicturePark\API\Model\ContentPermissionSetsChangedCondition', $format, $context);
        }
        if (array_key_exists('kind', $data) and 'ContentRelationItemsChangedCondition' === $data['kind']) {
            return $this->denormalizer->denormalize($data, 'PicturePark\API\Model\ContentRelationItemsChangedCondition', $format, $context);
        }
        if (array_key_exists('kind', $data) and 'LayersChangedCondition' === $data['kind']) {
            return $this->denormalizer->denormalize($data, 'PicturePark\API\Model\LayersChangedCondition', $format, $context);
        }
        if (array_key_exists('kind', $data) and 'TagboxItemsChangedCondition' === $data['kind']) {
            return $this->denormalizer->denormalize($data, 'PicturePark\API\Model\TagboxItemsChangedCondition', $format, $context);
        }
        if (array_key_exists('kind', $data) and 'FieldEmptyCondition' === $data['kind']) {
            return $this->denormalizer->denormalize($data, 'PicturePark\API\Model\FieldEmptyCondition', $format, $context);
        }
        if (array_key_exists('kind', $data) and 'NotCondition' === $data['kind']) {
            return $this->denormalizer->denormalize($data, 'PicturePark\API\Model\NotCondition', $format, $context);
        }
        if (\array_key_exists('traceRefId', $data) && $data['traceRefId'] !== null) {
            $object->traceRefId = $data['traceRefId'];
        }
        elseif (\array_key_exists('traceRefId', $data)) {
            $object->traceRefId = null;
        }
        if (\array_key_exists('kind', $data)) {
            $object->kind = $data['kind'];
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (null !== ($data->kind ?? null) and 'BooleanCondition' === $data->kind and $data instanceof \PicturePark\API\Model\BooleanCondition) {
            return $this->normalizer->normalize($data, $format, $context);
        }
        if (null !== ($data->kind ?? null) and 'AndCondition' === $data->kind and $data instanceof \PicturePark\API\Model\AndCondition) {
            return $this->normalizer->normalize($data, $format, $context);
        }
        if (null !== ($data->kind ?? null) and 'OrCondition' === $data->kind and $data instanceof \PicturePark\API\Model\OrCondition) {
            return $this->normalizer->normalize($data, $format, $context);
        }
        if (null !== ($data->kind ?? null) and 'LayerAssignedCondition' === $data->kind and $data instanceof \PicturePark\API\Model\LayerAssignedCondition) {
            return $this->normalizer->normalize($data, $format, $context);
        }
        if (null !== ($data->kind ?? null) and 'LayerUnassignedCondition' === $data->kind and $data instanceof \PicturePark\API\Model\LayerUnassignedCondition) {
            return $this->normalizer->normalize($data, $format, $context);
        }
        if (null !== ($data->kind ?? null) and 'ContentPermissionSetAssignedCondition' === $data->kind and $data instanceof \PicturePark\API\Model\ContentPermissionSetAssignedCondition) {
            return $this->normalizer->normalize($data, $format, $context);
        }
        if (null !== ($data->kind ?? null) and 'ContentPermissionSetUnassignedCondition' === $data->kind and $data instanceof \PicturePark\API\Model\ContentPermissionSetUnassignedCondition) {
            return $this->normalizer->normalize($data, $format, $context);
        }
        if (null !== ($data->kind ?? null) and 'FieldValueChangedCondition' === $data->kind and $data instanceof \PicturePark\API\Model\FieldValueChangedCondition) {
            return $this->normalizer->normalize($data, $format, $context);
        }
        if (null !== ($data->kind ?? null) and 'MatchRegexCondition' === $data->kind and $data instanceof \PicturePark\API\Model\MatchRegexCondition) {
            return $this->normalizer->normalize($data, $format, $context);
        }
        if (null !== ($data->kind ?? null) and 'TagboxItemAssignedCondition' === $data->kind and $data instanceof \PicturePark\API\Model\TagboxItemAssignedCondition) {
            return $this->normalizer->normalize($data, $format, $context);
        }
        if (null !== ($data->kind ?? null) and 'TagboxItemUnassignedCondition' === $data->kind and $data instanceof \PicturePark\API\Model\TagboxItemUnassignedCondition) {
            return $this->normalizer->normalize($data, $format, $context);
        }
        if (null !== ($data->kind ?? null) and 'ContentSchemaCondition' === $data->kind and $data instanceof \PicturePark\API\Model\ContentSchemaCondition) {
            return $this->normalizer->normalize($data, $format, $context);
        }
        if (null !== ($data->kind ?? null) and 'NumberCompareCondition' === $data->kind and $data instanceof \PicturePark\API\Model\NumberCompareCondition) {
            return $this->normalizer->normalize($data, $format, $context);
        }
        if (null !== ($data->kind ?? null) and 'ContentRelationItemAssignedCondition' === $data->kind and $data instanceof \PicturePark\API\Model\ContentRelationItemAssignedCondition) {
            return $this->normalizer->normalize($data, $format, $context);
        }
        if (null !== ($data->kind ?? null) and 'ContentRelationItemUnassignedCondition' === $data->kind and $data instanceof \PicturePark\API\Model\ContentRelationItemUnassignedCondition) {
            return $this->normalizer->normalize($data, $format, $context);
        }
        if (null !== ($data->kind ?? null) and 'GeoPointWithinPolygonCondition' === $data->kind and $data instanceof \PicturePark\API\Model\GeoPointWithinPolygonCondition) {
            return $this->normalizer->normalize($data, $format, $context);
        }
        if (null !== ($data->kind ?? null) and 'ContentPermissionSetsChangedCondition' === $data->kind and $data instanceof \PicturePark\API\Model\ContentPermissionSetsChangedCondition) {
            return $this->normalizer->normalize($data, $format, $context);
        }
        if (null !== ($data->kind ?? null) and 'ContentRelationItemsChangedCondition' === $data->kind and $data instanceof \PicturePark\API\Model\ContentRelationItemsChangedCondition) {
            return $this->normalizer->normalize($data, $format, $context);
        }
        if (null !== ($data->kind ?? null) and 'LayersChangedCondition' === $data->kind and $data instanceof \PicturePark\API\Model\LayersChangedCondition) {
            return $this->normalizer->normalize($data, $format, $context);
        }
        if (null !== ($data->kind ?? null) and 'TagboxItemsChangedCondition' === $data->kind and $data instanceof \PicturePark\API\Model\TagboxItemsChangedCondition) {
            return $this->normalizer->normalize($data, $format, $context);
        }
        if (null !== ($data->kind ?? null) and 'FieldEmptyCondition' === $data->kind and $data instanceof \PicturePark\API\Model\FieldEmptyCondition) {
            return $this->normalizer->normalize($data, $format, $context);
        }
        if (null !== ($data->kind ?? null) and 'NotCondition' === $data->kind and $data instanceof \PicturePark\API\Model\NotCondition) {
            return $this->normalizer->normalize($data, $format, $context);
        }
        if (array_key_exists('traceRefId', get_object_vars($data)) && null !== ($data->traceRefId ?? null)) {
            $dataArray['traceRefId'] = $data->traceRefId;
        }
        if (!array_key_exists('kind', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\PicturePark\API\Model\BusinessRuleCondition::class, 'kind');
        }
        $dataArray['kind'] = $data->kind;
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\PicturePark\API\Model\BusinessRuleCondition::class => false];
    }
}