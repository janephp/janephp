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
class ApiWebCrawlerDataSourceNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Jane\Generated\DigitalOcean\Model\ApiWebCrawlerDataSource::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Jane\Generated\DigitalOcean\Model\ApiWebCrawlerDataSource::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Jane\Generated\DigitalOcean\Model\ApiWebCrawlerDataSource();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Jane\Generated\DigitalOcean\Model\ApiWebCrawlerDataSource::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('embed_media', $data) && \is_int($data['embed_media'])) {
            $data['embed_media'] = (bool) $data['embed_media'];
        }
        if (\array_key_exists('base_url', $data)) {
            $object->baseUrl = $data['base_url'];
            unset($data['base_url']);
        }
        if (\array_key_exists('crawling_option', $data)) {
            $object->crawlingOption = $data['crawling_option'];
            unset($data['crawling_option']);
        }
        if (\array_key_exists('embed_media', $data)) {
            $object->embedMedia = $data['embed_media'];
            unset($data['embed_media']);
        }
        if (\array_key_exists('exclude_tags', $data)) {
            $values = [];
            foreach ($data['exclude_tags'] as $value) {
                $values[] = $value;
            }
            $object->excludeTags = $values;
            unset($data['exclude_tags']);
        }
        foreach ($data as $key => $value_1) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value_1;
            }
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('baseUrl', get_object_vars($data)) && null !== ($data->baseUrl ?? null)) {
            $dataArray['base_url'] = $data->baseUrl;
        }
        if (array_key_exists('crawlingOption', get_object_vars($data)) && null !== ($data->crawlingOption ?? null) && $data->crawlingOption !== 'UNKNOWN') {
            $dataArray['crawling_option'] = $data->crawlingOption;
        }
        if (array_key_exists('embedMedia', get_object_vars($data)) && null !== ($data->embedMedia ?? null)) {
            $dataArray['embed_media'] = $data->embedMedia;
        }
        if (array_key_exists('excludeTags', get_object_vars($data)) && null !== ($data->excludeTags ?? null)) {
            $values = [];
            foreach ($data->excludeTags as $value) {
                $values[] = $value;
            }
            $dataArray['exclude_tags'] = $values;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value_1) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_1;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Jane\Generated\DigitalOcean\Model\ApiWebCrawlerDataSource::class => false];
    }
}