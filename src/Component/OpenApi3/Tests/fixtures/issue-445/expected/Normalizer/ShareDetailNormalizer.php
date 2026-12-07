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
class ShareDetailNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \PicturePark\API\Model\ShareDetail::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \PicturePark\API\Model\ShareDetail::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \PicturePark\API\Model\ShareDetail();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \PicturePark\API\Model\ShareDetail::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('expired', $data) && \is_int($data['expired'])) {
            $data['expired'] = (bool) $data['expired'];
        }
        if (\array_key_exists('id', $data)) {
            $object->id = $data['id'];
        }
        if (\array_key_exists('name', $data)) {
            $object->name = $data['name'];
        }
        if (\array_key_exists('description', $data) && $data['description'] !== null) {
            $object->description = $data['description'];
        }
        elseif (\array_key_exists('description', $data)) {
            $object->description = null;
        }
        if (\array_key_exists('creator', $data)) {
            $value = $data['creator'];
            if (is_array($data['creator']) and \array_key_exists('displayName', $data['creator']) and \array_key_exists('emailHash', $data['creator'])) {
                $value = $this->denormalizer->denormalize($data['creator'], \PicturePark\API\Model\ShareUser::class, 'json', $context);
            }
            $object->creator = $value;
        }
        if (\array_key_exists('audit', $data)) {
            $value_1 = $data['audit'];
            if (is_array($data['audit']) and \array_key_exists('creationDate', $data['audit']) and \array_key_exists('modificationDate', $data['audit'])) {
                $value_1 = $this->denormalizer->denormalize($data['audit'], \PicturePark\API\Model\UserAudit::class, 'json', $context);
            }
            $object->audit = $value_1;
        }
        if (\array_key_exists('contentSelections', $data)) {
            $values = [];
            foreach ($data['contentSelections'] as $value_2) {
                $values[] = $this->denormalizer->denormalize($value_2, \PicturePark\API\Model\ShareContentDetail::class, 'json', $context);
            }
            $object->contentSelections = $values;
        }
        if (\array_key_exists('layerSchemaIds', $data) && $data['layerSchemaIds'] !== null) {
            $values_1 = [];
            foreach ($data['layerSchemaIds'] as $value_3) {
                $values_1[] = $value_3;
            }
            $object->layerSchemaIds = $values_1;
        }
        elseif (\array_key_exists('layerSchemaIds', $data)) {
            $object->layerSchemaIds = null;
        }
        if (\array_key_exists('data', $data) && $data['data'] !== null) {
            $value_4 = $data['data'];
            if (is_array($data['data']) and \array_key_exists('url', $data['data']) and \array_key_exists('kind', $data['data'])) {
                $value_4 = $this->denormalizer->denormalize($data['data'], \PicturePark\API\Model\ShareDataBase::class, 'json', $context);
            }
            $object->data = $value_4;
        }
        elseif (\array_key_exists('data', $data)) {
            $object->data = null;
        }
        if (\array_key_exists('expirationDate', $data) && $data['expirationDate'] !== null) {
            $date = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['expirationDate']);
            if (false === $date) {
                if (is_string($data['expirationDate']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['expirationDate'])) {
                    try {
                        $date = new \DateTime($data['expirationDate']);
                    } catch (\Exception) {
                        throw new \PicturePark\API\Runtime\Normalizer\InvalidDateException($data['expirationDate'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \PicturePark\API\Runtime\Normalizer\InvalidDateException($data['expirationDate'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->expirationDate = $date;
        }
        elseif (\array_key_exists('expirationDate', $data)) {
            $object->expirationDate = null;
        }
        if (\array_key_exists('expired', $data)) {
            $object->expired = $data['expired'];
        }
        if (\array_key_exists('outputAccess', $data)) {
            $value_5 = $data['outputAccess'];
            if (is_string($data['outputAccess'])) {
                $value_5 = $data['outputAccess'];
            }
            $object->outputAccess = $value_5;
        }
        if (\array_key_exists('shareType', $data)) {
            $value_6 = $data['shareType'];
            if (is_string($data['shareType'])) {
                $value_6 = $data['shareType'];
            }
            $object->shareType = $value_6;
        }
        if (\array_key_exists('schemas', $data) && $data['schemas'] !== null) {
            $values_2 = [];
            foreach ($data['schemas'] as $value_7) {
                $values_2[] = $this->denormalizer->denormalize($value_7, \PicturePark\API\Model\SchemaDetail::class, 'json', $context);
            }
            $object->schemas = $values_2;
        }
        elseif (\array_key_exists('schemas', $data)) {
            $object->schemas = null;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (!array_key_exists('id', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\PicturePark\API\Model\ShareDetail::class, 'id');
        }
        $dataArray['id'] = $data->id;
        if (!array_key_exists('name', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\PicturePark\API\Model\ShareDetail::class, 'name');
        }
        $dataArray['name'] = $data->name;
        if (array_key_exists('description', get_object_vars($data)) && null !== ($data->description ?? null)) {
            $dataArray['description'] = $data->description;
        }
        if (!array_key_exists('creator', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\PicturePark\API\Model\ShareDetail::class, 'creator');
        }
        $value = $data->creator;
        if (is_object($data->creator)) {
            $normalized = $this->normalizer->normalize($data->creator, 'json', $context);
            $value = \is_iterable($normalized) ? new \PicturePark\API\Runtime\JsonObject($normalized) : $normalized;
        }
        $dataArray['creator'] = $value;
        if (!array_key_exists('audit', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\PicturePark\API\Model\ShareDetail::class, 'audit');
        }
        $value_1 = $data->audit;
        if (is_object($data->audit)) {
            $normalized_1 = $this->normalizer->normalize($data->audit, 'json', $context);
            $value_1 = \is_iterable($normalized_1) ? new \PicturePark\API\Runtime\JsonObject($normalized_1) : $normalized_1;
        }
        $dataArray['audit'] = $value_1;
        if (!array_key_exists('contentSelections', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\PicturePark\API\Model\ShareDetail::class, 'contentSelections');
        }
        $values = null;
        if (null !== $data->contentSelections) {
            $values = [];
            foreach ($data->contentSelections as $value_2) {
                $normalized_2 = $value_2 === null ? null : $this->normalizer->normalize($value_2, 'json', $context);
                $values[] = \is_iterable($normalized_2) ? new \PicturePark\API\Runtime\JsonObject($normalized_2) : $normalized_2;
            }
        }
        $dataArray['contentSelections'] = $values;
        if (array_key_exists('layerSchemaIds', get_object_vars($data)) && null !== ($data->layerSchemaIds ?? null)) {
            $values_1 = [];
            foreach ($data->layerSchemaIds as $value_3) {
                $values_1[] = $value_3;
            }
            $dataArray['layerSchemaIds'] = $values_1;
        }
        if (array_key_exists('data', get_object_vars($data)) && null !== ($data->data ?? null)) {
            $value_4 = $data->data;
            if (is_object($data->data)) {
                $normalized_3 = $this->normalizer->normalize($data->data, 'json', $context);
                $value_4 = \is_iterable($normalized_3) ? new \PicturePark\API\Runtime\JsonObject($normalized_3) : $normalized_3;
            }
            $dataArray['data'] = $value_4;
        }
        if (array_key_exists('expirationDate', get_object_vars($data)) && null !== ($data->expirationDate ?? null)) {
            $dataArray['expirationDate'] = $data->expirationDate?->format('000000' === $data->expirationDate?->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (!array_key_exists('expired', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\PicturePark\API\Model\ShareDetail::class, 'expired');
        }
        $dataArray['expired'] = $data->expired;
        if (!array_key_exists('outputAccess', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\PicturePark\API\Model\ShareDetail::class, 'outputAccess');
        }
        $value_5 = $data->outputAccess;
        if (is_string($data->outputAccess)) {
            $value_5 = $data->outputAccess;
        }
        $dataArray['outputAccess'] = $value_5;
        if (!array_key_exists('shareType', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\PicturePark\API\Model\ShareDetail::class, 'shareType');
        }
        $value_6 = $data->shareType;
        if (is_string($data->shareType)) {
            $value_6 = $data->shareType;
        }
        $dataArray['shareType'] = $value_6;
        if (array_key_exists('schemas', get_object_vars($data)) && null !== ($data->schemas ?? null)) {
            $values_2 = [];
            foreach ($data->schemas as $value_7) {
                $normalized_4 = $value_7 === null ? null : $this->normalizer->normalize($value_7, 'json', $context);
                $values_2[] = \is_iterable($normalized_4) ? new \PicturePark\API\Runtime\JsonObject($normalized_4) : $normalized_4;
            }
            $dataArray['schemas'] = $values_2;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\PicturePark\API\Model\ShareDetail::class => false];
    }
}