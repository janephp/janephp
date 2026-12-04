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
class ContentDownloadEventNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \PicturePark\API\Model\ContentDownloadEvent::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \PicturePark\API\Model\ContentDownloadEvent::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \PicturePark\API\Model\ContentDownloadEvent();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('timestamp', $data)) {
            $date = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['timestamp']);
            if (false === $date) {
                if (is_string($data['timestamp']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['timestamp'])) {
                    try {
                        $date = new \DateTime($data['timestamp']);
                    } catch (\Exception) {
                        throw new \PicturePark\API\Runtime\Normalizer\InvalidDateException($data['timestamp'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \PicturePark\API\Runtime\Normalizer\InvalidDateException($data['timestamp'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->timestamp = $date;
            unset($data['timestamp']);
        }
        if (\array_key_exists('kind', $data)) {
            $object->kind = $data['kind'];
            unset($data['kind']);
        }
        if (\array_key_exists('downloadInfos', $data) && $data['downloadInfos'] !== null) {
            $values = [];
            foreach ($data['downloadInfos'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \PicturePark\API\Model\DownloadTrackingInfo::class, 'json', $context);
            }
            $object->downloadInfos = $values;
            unset($data['downloadInfos']);
        }
        elseif (\array_key_exists('downloadInfos', $data)) {
            $object->downloadInfos = null;
            unset($data['downloadInfos']);
        }
        if (\array_key_exists('fileSize', $data)) {
            $object->fileSize = $data['fileSize'];
            unset($data['fileSize']);
        }
        if (\array_key_exists('shareToken', $data) && $data['shareToken'] !== null) {
            $object->shareToken = $data['shareToken'];
            unset($data['shareToken']);
        }
        elseif (\array_key_exists('shareToken', $data)) {
            $object->shareToken = null;
            unset($data['shareToken']);
        }
        if (\array_key_exists('range', $data) && $data['range'] !== null) {
            $object->range = $data['range'];
            unset($data['range']);
        }
        elseif (\array_key_exists('range', $data)) {
            $object->range = null;
            unset($data['range']);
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
        if (!array_key_exists('timestamp', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\PicturePark\API\Model\ContentDownloadEvent::class, 'timestamp');
        }
        $dataArray['timestamp'] = $data->timestamp->format('000000' === $data->timestamp->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        if (!array_key_exists('kind', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\PicturePark\API\Model\ContentDownloadEvent::class, 'kind');
        }
        $dataArray['kind'] = $data->kind;
        if (array_key_exists('downloadInfos', get_object_vars($data)) && null !== ($data->downloadInfos ?? null)) {
            $values = [];
            foreach ($data->downloadInfos as $value) {
                $normalized = $value === null ? null : $this->normalizer->normalize($value, 'json', $context);
                $values[] = \is_iterable($normalized) ? new \PicturePark\API\Runtime\JsonObject($normalized) : $normalized;
            }
            $dataArray['downloadInfos'] = $values;
        }
        if (array_key_exists('fileSize', get_object_vars($data)) && null !== ($data->fileSize ?? null)) {
            $dataArray['fileSize'] = $data->fileSize;
        }
        if (array_key_exists('shareToken', get_object_vars($data)) && null !== ($data->shareToken ?? null)) {
            $dataArray['shareToken'] = $data->shareToken;
        }
        if (array_key_exists('range', get_object_vars($data)) && null !== ($data->range ?? null)) {
            $dataArray['range'] = $data->range;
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
        return [\PicturePark\API\Model\ContentDownloadEvent::class => false];
    }
}