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
class ListItemImportResultNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \PicturePark\API\Model\ListItemImportResult::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \PicturePark\API\Model\ListItemImportResult::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \PicturePark\API\Model\ListItemImportResult();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \PicturePark\API\Model\ListItemImportResult::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('importedListItemCount', $data)) {
            $object->importedListItemCount = $data['importedListItemCount'];
        }
        if (\array_key_exists('skippedListItemCount', $data)) {
            $object->skippedListItemCount = $data['skippedListItemCount'];
        }
        if (\array_key_exists('totalListItemCount', $data)) {
            $object->totalListItemCount = $data['totalListItemCount'];
        }
        if (\array_key_exists('skippedListItemIds', $data) && $data['skippedListItemIds'] !== null) {
            $values = [];
            foreach ($data['skippedListItemIds'] as $value) {
                $values[] = $value;
            }
            $object->skippedListItemIds = $values;
        }
        elseif (\array_key_exists('skippedListItemIds', $data)) {
            $object->skippedListItemIds = null;
        }
        if (\array_key_exists('importedListItemIds', $data) && $data['importedListItemIds'] !== null) {
            $values_1 = [];
            foreach ($data['importedListItemIds'] as $value_1) {
                $values_1[] = $value_1;
            }
            $object->importedListItemIds = $values_1;
        }
        elseif (\array_key_exists('importedListItemIds', $data)) {
            $object->importedListItemIds = null;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (!array_key_exists('importedListItemCount', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\PicturePark\API\Model\ListItemImportResult::class, 'importedListItemCount');
        }
        $dataArray['importedListItemCount'] = $data->importedListItemCount;
        if (!array_key_exists('skippedListItemCount', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\PicturePark\API\Model\ListItemImportResult::class, 'skippedListItemCount');
        }
        $dataArray['skippedListItemCount'] = $data->skippedListItemCount;
        if (!array_key_exists('totalListItemCount', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\PicturePark\API\Model\ListItemImportResult::class, 'totalListItemCount');
        }
        $dataArray['totalListItemCount'] = $data->totalListItemCount;
        if (array_key_exists('skippedListItemIds', get_object_vars($data)) && null !== ($data->skippedListItemIds ?? null)) {
            $values = [];
            foreach ($data->skippedListItemIds as $value) {
                $values[] = $value;
            }
            $dataArray['skippedListItemIds'] = $values;
        }
        if (array_key_exists('importedListItemIds', get_object_vars($data)) && null !== ($data->importedListItemIds ?? null)) {
            $values_1 = [];
            foreach ($data->importedListItemIds as $value_1) {
                $values_1[] = $value_1;
            }
            $dataArray['importedListItemIds'] = $values_1;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\PicturePark\API\Model\ListItemImportResult::class => false];
    }
}