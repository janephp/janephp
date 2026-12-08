<?php

namespace Jane\Generated\DigitalOcean\Normalizer;

use Jane\Component\JsonSchemaRuntime\Reference;
use Jane\Generated\DigitalOcean\Runtime\Normalizer\CheckArray;
use Jane\Generated\DigitalOcean\Runtime\Normalizer\ValidatorTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;
class ApiKBDataSourceNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Jane\Generated\DigitalOcean\Model\ApiKBDataSource::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Jane\Generated\DigitalOcean\Model\ApiKBDataSource::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Jane\Generated\DigitalOcean\Model\ApiKBDataSource();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Jane\Generated\DigitalOcean\Model\ApiKBDataSource::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('aws_data_source', $data)) {
            $object->awsDataSource = $this->denormalizer->denormalize($data['aws_data_source'], \Jane\Generated\DigitalOcean\Model\ApiAWSDataSource::class, 'json', $context);
            unset($data['aws_data_source']);
        }
        if (\array_key_exists('bucket_name', $data)) {
            $object->bucketName = $data['bucket_name'];
            unset($data['bucket_name']);
        }
        if (\array_key_exists('bucket_region', $data)) {
            $object->bucketRegion = $data['bucket_region'];
            unset($data['bucket_region']);
        }
        if (\array_key_exists('chunking_algorithm', $data)) {
            $object->chunkingAlgorithm = $data['chunking_algorithm'];
            unset($data['chunking_algorithm']);
        }
        if (\array_key_exists('chunking_options', $data)) {
            $object->chunkingOptions = $this->denormalizer->denormalize($data['chunking_options'], \Jane\Generated\DigitalOcean\Model\ApiChunkingOptions::class, 'json', $context);
            unset($data['chunking_options']);
        }
        if (\array_key_exists('dropbox_data_source', $data)) {
            $object->dropboxDataSource = $this->denormalizer->denormalize($data['dropbox_data_source'], \Jane\Generated\DigitalOcean\Model\ApiDropboxDataSource::class, 'json', $context);
            unset($data['dropbox_data_source']);
        }
        if (\array_key_exists('file_upload_data_source', $data)) {
            $object->fileUploadDataSource = $this->denormalizer->denormalize($data['file_upload_data_source'], \Jane\Generated\DigitalOcean\Model\ApiFileUploadDataSource::class, 'json', $context);
            unset($data['file_upload_data_source']);
        }
        if (\array_key_exists('google_drive_data_source', $data)) {
            $object->googleDriveDataSource = $this->denormalizer->denormalize($data['google_drive_data_source'], \Jane\Generated\DigitalOcean\Model\ApiGoogleDriveDataSource::class, 'json', $context);
            unset($data['google_drive_data_source']);
        }
        if (\array_key_exists('item_path', $data)) {
            $object->itemPath = $data['item_path'];
            unset($data['item_path']);
        }
        if (\array_key_exists('spaces_data_source', $data)) {
            $object->spacesDataSource = $this->denormalizer->denormalize($data['spaces_data_source'], \Jane\Generated\DigitalOcean\Model\ApiSpacesDataSource::class, 'json', $context);
            unset($data['spaces_data_source']);
        }
        if (\array_key_exists('web_crawler_data_source', $data)) {
            $object->webCrawlerDataSource = $this->denormalizer->denormalize($data['web_crawler_data_source'], \Jane\Generated\DigitalOcean\Model\ApiWebCrawlerDataSource::class, 'json', $context);
            unset($data['web_crawler_data_source']);
        }
        foreach ($data as $key => $value) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value;
            }
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('awsDataSource', get_object_vars($data)) && null !== ($data->awsDataSource ?? null)) {
            $normalized = $this->normalizer->normalize($data->awsDataSource, 'json', $context);
            $dataArray['aws_data_source'] = \is_iterable($normalized) ? new \Jane\Generated\DigitalOcean\Runtime\JsonObject($normalized) : $normalized;
        }
        if (array_key_exists('bucketName', get_object_vars($data)) && null !== ($data->bucketName ?? null)) {
            $dataArray['bucket_name'] = $data->bucketName;
        }
        if (array_key_exists('bucketRegion', get_object_vars($data)) && null !== ($data->bucketRegion ?? null)) {
            $dataArray['bucket_region'] = $data->bucketRegion;
        }
        if (array_key_exists('chunkingAlgorithm', get_object_vars($data)) && null !== ($data->chunkingAlgorithm ?? null) && $data->chunkingAlgorithm !== 'CHUNKING_ALGORITHM_SECTION_BASED') {
            $dataArray['chunking_algorithm'] = $data->chunkingAlgorithm;
        }
        if (array_key_exists('chunkingOptions', get_object_vars($data)) && null !== ($data->chunkingOptions ?? null)) {
            $normalized_1 = $this->normalizer->normalize($data->chunkingOptions, 'json', $context);
            $dataArray['chunking_options'] = \is_iterable($normalized_1) ? new \Jane\Generated\DigitalOcean\Runtime\JsonObject($normalized_1) : $normalized_1;
        }
        if (array_key_exists('dropboxDataSource', get_object_vars($data)) && null !== ($data->dropboxDataSource ?? null)) {
            $normalized_2 = $this->normalizer->normalize($data->dropboxDataSource, 'json', $context);
            $dataArray['dropbox_data_source'] = \is_iterable($normalized_2) ? new \Jane\Generated\DigitalOcean\Runtime\JsonObject($normalized_2) : $normalized_2;
        }
        if (array_key_exists('fileUploadDataSource', get_object_vars($data)) && null !== ($data->fileUploadDataSource ?? null)) {
            $normalized_3 = $this->normalizer->normalize($data->fileUploadDataSource, 'json', $context);
            $dataArray['file_upload_data_source'] = \is_iterable($normalized_3) ? new \Jane\Generated\DigitalOcean\Runtime\JsonObject($normalized_3) : $normalized_3;
        }
        if (array_key_exists('googleDriveDataSource', get_object_vars($data)) && null !== ($data->googleDriveDataSource ?? null)) {
            $normalized_4 = $this->normalizer->normalize($data->googleDriveDataSource, 'json', $context);
            $dataArray['google_drive_data_source'] = \is_iterable($normalized_4) ? new \Jane\Generated\DigitalOcean\Runtime\JsonObject($normalized_4) : $normalized_4;
        }
        if (array_key_exists('itemPath', get_object_vars($data)) && null !== ($data->itemPath ?? null)) {
            $dataArray['item_path'] = $data->itemPath;
        }
        if (array_key_exists('spacesDataSource', get_object_vars($data)) && null !== ($data->spacesDataSource ?? null)) {
            $normalized_5 = $this->normalizer->normalize($data->spacesDataSource, 'json', $context);
            $dataArray['spaces_data_source'] = \is_iterable($normalized_5) ? new \Jane\Generated\DigitalOcean\Runtime\JsonObject($normalized_5) : $normalized_5;
        }
        if (array_key_exists('webCrawlerDataSource', get_object_vars($data)) && null !== ($data->webCrawlerDataSource ?? null)) {
            $normalized_6 = $this->normalizer->normalize($data->webCrawlerDataSource, 'json', $context);
            $dataArray['web_crawler_data_source'] = \is_iterable($normalized_6) ? new \Jane\Generated\DigitalOcean\Runtime\JsonObject($normalized_6) : $normalized_6;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Jane\Generated\DigitalOcean\Model\ApiKBDataSource::class => false];
    }
}