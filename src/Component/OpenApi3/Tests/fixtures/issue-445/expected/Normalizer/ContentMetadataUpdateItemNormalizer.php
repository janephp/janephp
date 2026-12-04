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
class ContentMetadataUpdateItemNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \PicturePark\API\Model\ContentMetadataUpdateItem::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \PicturePark\API\Model\ContentMetadataUpdateItem::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \PicturePark\API\Model\ContentMetadataUpdateItem();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('layerSchemaIds', $data) && $data['layerSchemaIds'] !== null) {
            $values = [];
            foreach ($data['layerSchemaIds'] as $value) {
                $values[] = $value;
            }
            $object->layerSchemaIds = $values;
            unset($data['layerSchemaIds']);
        }
        elseif (\array_key_exists('layerSchemaIds', $data)) {
            $object->layerSchemaIds = null;
            unset($data['layerSchemaIds']);
        }
        if (\array_key_exists('content', $data) && $data['content'] !== null) {
            $values_1 = new \PicturePark\API\Runtime\JsonObject();
            foreach ($data['content'] as $key => $value_1) {
                $values_1[$key] = $value_1;
            }
            $object->content = $values_1;
            unset($data['content']);
        }
        elseif (\array_key_exists('content', $data)) {
            $object->content = null;
            unset($data['content']);
        }
        if (\array_key_exists('metadata', $data) && $data['metadata'] !== null) {
            $values_2 = new \PicturePark\API\Runtime\JsonObject();
            foreach ($data['metadata'] as $key_1 => $value_2) {
                $values_2[$key_1] = $value_2;
            }
            $object->metadata = $values_2;
            unset($data['metadata']);
        }
        elseif (\array_key_exists('metadata', $data)) {
            $object->metadata = null;
            unset($data['metadata']);
        }
        if (\array_key_exists('layerSchemasUpdateOptions', $data)) {
            $value_3 = $data['layerSchemasUpdateOptions'];
            if (is_string($data['layerSchemasUpdateOptions'])) {
                $value_3 = $data['layerSchemasUpdateOptions'];
            }
            $object->layerSchemasUpdateOptions = $value_3;
            unset($data['layerSchemasUpdateOptions']);
        }
        if (\array_key_exists('layerFieldsUpdateOptions', $data)) {
            $value_4 = $data['layerFieldsUpdateOptions'];
            if (is_string($data['layerFieldsUpdateOptions'])) {
                $value_4 = $data['layerFieldsUpdateOptions'];
            }
            $object->layerFieldsUpdateOptions = $value_4;
            unset($data['layerFieldsUpdateOptions']);
        }
        if (\array_key_exists('contentFieldsUpdateOptions', $data)) {
            $value_5 = $data['contentFieldsUpdateOptions'];
            if (is_string($data['contentFieldsUpdateOptions'])) {
                $value_5 = $data['contentFieldsUpdateOptions'];
            }
            $object->contentFieldsUpdateOptions = $value_5;
            unset($data['contentFieldsUpdateOptions']);
        }
        if (\array_key_exists('id', $data)) {
            $object->id = $data['id'];
            unset($data['id']);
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
        if (array_key_exists('layerSchemaIds', get_object_vars($data)) && null !== ($data->layerSchemaIds ?? null)) {
            $values = [];
            foreach ($data->layerSchemaIds as $value) {
                $values[] = $value;
            }
            $dataArray['layerSchemaIds'] = $values;
        }
        if (array_key_exists('content', get_object_vars($data)) && null !== ($data->content ?? null)) {
            $values_1 = new \PicturePark\API\Runtime\JsonObject();
            foreach ($data->content as $key => $value_1) {
                $values_1[$key] = $value_1;
            }
            $dataArray['content'] = $values_1;
        }
        if (array_key_exists('metadata', get_object_vars($data)) && null !== ($data->metadata ?? null)) {
            $values_2 = new \PicturePark\API\Runtime\JsonObject();
            foreach ($data->metadata as $key_1 => $value_2) {
                $values_2[$key_1] = $value_2;
            }
            $dataArray['metadata'] = $values_2;
        }
        if (!array_key_exists('layerSchemasUpdateOptions', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\PicturePark\API\Model\ContentMetadataUpdateItem::class, 'layerSchemasUpdateOptions');
        }
        $value_3 = $data->layerSchemasUpdateOptions;
        if (is_string($data->layerSchemasUpdateOptions)) {
            $value_3 = $data->layerSchemasUpdateOptions;
        }
        $dataArray['layerSchemasUpdateOptions'] = $value_3;
        if (!array_key_exists('layerFieldsUpdateOptions', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\PicturePark\API\Model\ContentMetadataUpdateItem::class, 'layerFieldsUpdateOptions');
        }
        $value_4 = $data->layerFieldsUpdateOptions;
        if (is_string($data->layerFieldsUpdateOptions)) {
            $value_4 = $data->layerFieldsUpdateOptions;
        }
        $dataArray['layerFieldsUpdateOptions'] = $value_4;
        if (!array_key_exists('contentFieldsUpdateOptions', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\PicturePark\API\Model\ContentMetadataUpdateItem::class, 'contentFieldsUpdateOptions');
        }
        $value_5 = $data->contentFieldsUpdateOptions;
        if (is_string($data->contentFieldsUpdateOptions)) {
            $value_5 = $data->contentFieldsUpdateOptions;
        }
        $dataArray['contentFieldsUpdateOptions'] = $value_5;
        if (!array_key_exists('id', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\PicturePark\API\Model\ContentMetadataUpdateItem::class, 'id');
        }
        $dataArray['id'] = $data->id;
        foreach ($data->additionalPropertyEntries() as $key_2 => $value_6) {
            if (preg_match('/.*/', (string) $key_2)) {
                $dataArray[$key_2] = $value_6;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\PicturePark\API\Model\ContentMetadataUpdateItem::class => false];
    }
}