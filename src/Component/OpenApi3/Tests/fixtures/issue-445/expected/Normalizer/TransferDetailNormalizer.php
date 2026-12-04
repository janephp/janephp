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
class TransferDetailNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \PicturePark\API\Model\TransferDetail::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \PicturePark\API\Model\TransferDetail::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \PicturePark\API\Model\TransferDetail();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('id', $data)) {
            $object->id = $data['id'];
            unset($data['id']);
        }
        if (\array_key_exists('name', $data)) {
            $object->name = $data['name'];
            unset($data['name']);
        }
        if (\array_key_exists('state', $data)) {
            $value = $data['state'];
            if (is_string($data['state'])) {
                $value = $data['state'];
            }
            $object->state = $value;
            unset($data['state']);
        }
        if (\array_key_exists('transferType', $data)) {
            $value_1 = $data['transferType'];
            if (is_string($data['transferType'])) {
                $value_1 = $data['transferType'];
            }
            $object->transferType = $value_1;
            unset($data['transferType']);
        }
        if (\array_key_exists('businessProcessId', $data) && $data['businessProcessId'] !== null) {
            $object->businessProcessId = $data['businessProcessId'];
            unset($data['businessProcessId']);
        }
        elseif (\array_key_exists('businessProcessId', $data)) {
            $object->businessProcessId = null;
            unset($data['businessProcessId']);
        }
        if (\array_key_exists('fileTransferCount', $data)) {
            $object->fileTransferCount = $data['fileTransferCount'];
            unset($data['fileTransferCount']);
        }
        if (\array_key_exists('collectionId', $data) && $data['collectionId'] !== null) {
            $object->collectionId = $data['collectionId'];
            unset($data['collectionId']);
        }
        elseif (\array_key_exists('collectionId', $data)) {
            $object->collectionId = null;
            unset($data['collectionId']);
        }
        if (\array_key_exists('audit', $data)) {
            $value_2 = $data['audit'];
            if (is_array($data['audit']) and \array_key_exists('creationDate', $data['audit']) and \array_key_exists('modificationDate', $data['audit'])) {
                $value_2 = $this->denormalizer->denormalize($data['audit'], \PicturePark\API\Model\UserAudit::class, 'json', $context);
            }
            $object->audit = $value_2;
            unset($data['audit']);
        }
        if (\array_key_exists('itemProgress', $data)) {
            $object->itemProgress = $data['itemProgress'];
            unset($data['itemProgress']);
        }
        if (\array_key_exists('itemCount', $data)) {
            $object->itemCount = $data['itemCount'];
            unset($data['itemCount']);
        }
        if (\array_key_exists('fileUploadInProgressCount', $data)) {
            $object->fileUploadInProgressCount = $data['fileUploadInProgressCount'];
            unset($data['fileUploadInProgressCount']);
        }
        if (\array_key_exists('dataExtractionInProgressCount', $data)) {
            $object->dataExtractionInProgressCount = $data['dataExtractionInProgressCount'];
            unset($data['dataExtractionInProgressCount']);
        }
        if (\array_key_exists('itemsFailed', $data)) {
            $object->itemsFailed = $data['itemsFailed'];
            unset($data['itemsFailed']);
        }
        if (\array_key_exists('itemsCancelled', $data)) {
            $object->itemsCancelled = $data['itemsCancelled'];
            unset($data['itemsCancelled']);
        }
        if (\array_key_exists('lastDataExtractionProgressTimeStamp', $data) && $data['lastDataExtractionProgressTimeStamp'] !== null) {
            $date = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['lastDataExtractionProgressTimeStamp']);
            if (false === $date) {
                if (is_string($data['lastDataExtractionProgressTimeStamp']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['lastDataExtractionProgressTimeStamp'])) {
                    try {
                        $date = new \DateTime($data['lastDataExtractionProgressTimeStamp']);
                    } catch (\Exception) {
                        throw new \PicturePark\API\Runtime\Normalizer\InvalidDateException($data['lastDataExtractionProgressTimeStamp'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \PicturePark\API\Runtime\Normalizer\InvalidDateException($data['lastDataExtractionProgressTimeStamp'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->lastDataExtractionProgressTimeStamp = $date;
            unset($data['lastDataExtractionProgressTimeStamp']);
        }
        elseif (\array_key_exists('lastDataExtractionProgressTimeStamp', $data)) {
            $object->lastDataExtractionProgressTimeStamp = null;
            unset($data['lastDataExtractionProgressTimeStamp']);
        }
        if (\array_key_exists('lastFileUploadProgressTimeStamp', $data) && $data['lastFileUploadProgressTimeStamp'] !== null) {
            $date_1 = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['lastFileUploadProgressTimeStamp']);
            if (false === $date_1) {
                if (is_string($data['lastFileUploadProgressTimeStamp']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['lastFileUploadProgressTimeStamp'])) {
                    try {
                        $date_1 = new \DateTime($data['lastFileUploadProgressTimeStamp']);
                    } catch (\Exception) {
                        throw new \PicturePark\API\Runtime\Normalizer\InvalidDateException($data['lastFileUploadProgressTimeStamp'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \PicturePark\API\Runtime\Normalizer\InvalidDateException($data['lastFileUploadProgressTimeStamp'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->lastFileUploadProgressTimeStamp = $date_1;
            unset($data['lastFileUploadProgressTimeStamp']);
        }
        elseif (\array_key_exists('lastFileUploadProgressTimeStamp', $data)) {
            $object->lastFileUploadProgressTimeStamp = null;
            unset($data['lastFileUploadProgressTimeStamp']);
        }
        foreach ($data as $key => $value_3) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value_3;
            }
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (!array_key_exists('id', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\PicturePark\API\Model\TransferDetail::class, 'id');
        }
        $dataArray['id'] = $data->id;
        if (!array_key_exists('name', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\PicturePark\API\Model\TransferDetail::class, 'name');
        }
        $dataArray['name'] = $data->name;
        if (!array_key_exists('state', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\PicturePark\API\Model\TransferDetail::class, 'state');
        }
        $value = $data->state;
        if (is_string($data->state)) {
            $value = $data->state;
        }
        $dataArray['state'] = $value;
        if (!array_key_exists('transferType', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\PicturePark\API\Model\TransferDetail::class, 'transferType');
        }
        $value_1 = $data->transferType;
        if (is_string($data->transferType)) {
            $value_1 = $data->transferType;
        }
        $dataArray['transferType'] = $value_1;
        if (array_key_exists('businessProcessId', get_object_vars($data)) && null !== ($data->businessProcessId ?? null)) {
            $dataArray['businessProcessId'] = $data->businessProcessId;
        }
        if (!array_key_exists('fileTransferCount', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\PicturePark\API\Model\TransferDetail::class, 'fileTransferCount');
        }
        $dataArray['fileTransferCount'] = $data->fileTransferCount;
        if (array_key_exists('collectionId', get_object_vars($data)) && null !== ($data->collectionId ?? null)) {
            $dataArray['collectionId'] = $data->collectionId;
        }
        if (!array_key_exists('audit', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\PicturePark\API\Model\TransferDetail::class, 'audit');
        }
        $value_2 = $data->audit;
        if (is_object($data->audit)) {
            $normalized = $this->normalizer->normalize($data->audit, 'json', $context);
            $value_2 = \is_iterable($normalized) ? new \PicturePark\API\Runtime\JsonObject($normalized) : $normalized;
        }
        $dataArray['audit'] = $value_2;
        if (array_key_exists('itemProgress', get_object_vars($data)) && null !== ($data->itemProgress ?? null)) {
            $dataArray['itemProgress'] = $data->itemProgress;
        }
        if (array_key_exists('itemCount', get_object_vars($data)) && null !== ($data->itemCount ?? null)) {
            $dataArray['itemCount'] = $data->itemCount;
        }
        if (array_key_exists('fileUploadInProgressCount', get_object_vars($data)) && null !== ($data->fileUploadInProgressCount ?? null)) {
            $dataArray['fileUploadInProgressCount'] = $data->fileUploadInProgressCount;
        }
        if (array_key_exists('dataExtractionInProgressCount', get_object_vars($data)) && null !== ($data->dataExtractionInProgressCount ?? null)) {
            $dataArray['dataExtractionInProgressCount'] = $data->dataExtractionInProgressCount;
        }
        if (array_key_exists('itemsFailed', get_object_vars($data)) && null !== ($data->itemsFailed ?? null)) {
            $dataArray['itemsFailed'] = $data->itemsFailed;
        }
        if (array_key_exists('itemsCancelled', get_object_vars($data)) && null !== ($data->itemsCancelled ?? null)) {
            $dataArray['itemsCancelled'] = $data->itemsCancelled;
        }
        if (array_key_exists('lastDataExtractionProgressTimeStamp', get_object_vars($data)) && null !== ($data->lastDataExtractionProgressTimeStamp ?? null)) {
            $dataArray['lastDataExtractionProgressTimeStamp'] = $data->lastDataExtractionProgressTimeStamp?->format('000000' === $data->lastDataExtractionProgressTimeStamp?->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (array_key_exists('lastFileUploadProgressTimeStamp', get_object_vars($data)) && null !== ($data->lastFileUploadProgressTimeStamp ?? null)) {
            $dataArray['lastFileUploadProgressTimeStamp'] = $data->lastFileUploadProgressTimeStamp?->format('000000' === $data->lastFileUploadProgressTimeStamp?->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        foreach ($data->additionalPropertyEntries() as $key => $value_3) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_3;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\PicturePark\API\Model\TransferDetail::class => false];
    }
}