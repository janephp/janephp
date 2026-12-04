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
class OutputFormatDetailNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \PicturePark\API\Model\OutputFormatDetail::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \PicturePark\API\Model\OutputFormatDetail::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \PicturePark\API\Model\OutputFormatDetail();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('viewForAll', $data) && \is_int($data['viewForAll'])) {
            $data['viewForAll'] = (bool) $data['viewForAll'];
        }
        if (\array_key_exists('enableXmpWriteback', $data) && \is_int($data['enableXmpWriteback'])) {
            $data['enableXmpWriteback'] = (bool) $data['enableXmpWriteback'];
        }
        if (\array_key_exists('system', $data) && \is_int($data['system'])) {
            $data['system'] = (bool) $data['system'];
        }
        if (\array_key_exists('dynamic', $data) && \is_int($data['dynamic'])) {
            $data['dynamic'] = (bool) $data['dynamic'];
        }
        if (\array_key_exists('dataExtraction', $data) && \is_int($data['dataExtraction'])) {
            $data['dataExtraction'] = (bool) $data['dataExtraction'];
        }
        if (\array_key_exists('temporary', $data) && \is_int($data['temporary'])) {
            $data['temporary'] = (bool) $data['temporary'];
        }
        if (\array_key_exists('sourceOutputFormats', $data) && $data['sourceOutputFormats'] !== null) {
            $value = $data['sourceOutputFormats'];
            if (is_array($data['sourceOutputFormats'])) {
                $value = $this->denormalizer->denormalize($data['sourceOutputFormats'], \PicturePark\API\Model\SourceOutputFormats::class, 'json', $context);
            }
            $object->sourceOutputFormats = $value;
            unset($data['sourceOutputFormats']);
        }
        elseif (\array_key_exists('sourceOutputFormats', $data)) {
            $object->sourceOutputFormats = null;
            unset($data['sourceOutputFormats']);
        }
        if (\array_key_exists('format', $data) && $data['format'] !== null) {
            $value_1 = $data['format'];
            if (is_array($data['format']) and \array_key_exists('kind', $data['format'])) {
                $value_1 = $this->denormalizer->denormalize($data['format'], \PicturePark\API\Model\FormatBase::class, 'json', $context);
            }
            $object->format = $value_1;
            unset($data['format']);
        }
        elseif (\array_key_exists('format', $data)) {
            $object->format = null;
            unset($data['format']);
        }
        if (\array_key_exists('names', $data)) {
            $value_2 = $data['names'];
            if (is_array($data['names']) && $this->isOnlyNumericKeys($data['names'])) {
                $values = new \PicturePark\API\Runtime\JsonObject();
                foreach ($data['names'] as $key => $value_3) {
                    $values[$key] = $value_3;
                }
                $value_2 = $values;
            }
            $object->names = $value_2;
            unset($data['names']);
        }
        if (\array_key_exists('retentionTime', $data)) {
            $object->retentionTime = $data['retentionTime'];
            unset($data['retentionTime']);
        }
        if (\array_key_exists('downloadFileNamePatterns', $data) && $data['downloadFileNamePatterns'] !== null) {
            $value_4 = $data['downloadFileNamePatterns'];
            if (is_array($data['downloadFileNamePatterns']) && $this->isOnlyNumericKeys($data['downloadFileNamePatterns'])) {
                $values_1 = new \PicturePark\API\Runtime\JsonObject();
                foreach ($data['downloadFileNamePatterns'] as $key_1 => $value_5) {
                    $values_1[$key_1] = $value_5;
                }
                $value_4 = $values_1;
            }
            $object->downloadFileNamePatterns = $value_4;
            unset($data['downloadFileNamePatterns']);
        }
        elseif (\array_key_exists('downloadFileNamePatterns', $data)) {
            $object->downloadFileNamePatterns = null;
            unset($data['downloadFileNamePatterns']);
        }
        if (\array_key_exists('viewForAll', $data)) {
            $object->viewForAll = $data['viewForAll'];
            unset($data['viewForAll']);
        }
        if (\array_key_exists('enableXmpWriteback', $data)) {
            $object->enableXmpWriteback = $data['enableXmpWriteback'];
            unset($data['enableXmpWriteback']);
        }
        if (\array_key_exists('id', $data) && $data['id'] !== null) {
            $object->id = $data['id'];
            unset($data['id']);
        }
        elseif (\array_key_exists('id', $data)) {
            $object->id = null;
            unset($data['id']);
        }
        if (\array_key_exists('system', $data)) {
            $object->system = $data['system'];
            unset($data['system']);
        }
        if (\array_key_exists('dynamic', $data)) {
            $object->dynamic = $data['dynamic'];
            unset($data['dynamic']);
        }
        if (\array_key_exists('dataExtraction', $data)) {
            $object->dataExtraction = $data['dataExtraction'];
            unset($data['dataExtraction']);
        }
        if (\array_key_exists('temporary', $data)) {
            $object->temporary = $data['temporary'];
            unset($data['temporary']);
        }
        if (\array_key_exists('audit', $data) && $data['audit'] !== null) {
            $value_6 = $data['audit'];
            if (is_array($data['audit']) and \array_key_exists('creationDate', $data['audit']) and \array_key_exists('modificationDate', $data['audit'])) {
                $value_6 = $this->denormalizer->denormalize($data['audit'], \PicturePark\API\Model\UserAuditDetail::class, 'json', $context);
            }
            $object->audit = $value_6;
            unset($data['audit']);
        }
        elseif (\array_key_exists('audit', $data)) {
            $object->audit = null;
            unset($data['audit']);
        }
        foreach ($data as $key_2 => $value_7) {
            if (preg_match('/.*/', (string) $key_2)) {
                $object[$key_2] = $value_7;
            }
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('sourceOutputFormats', get_object_vars($data)) && null !== ($data->sourceOutputFormats ?? null)) {
            $value = $data->sourceOutputFormats;
            if (is_object($data->sourceOutputFormats)) {
                $normalized = $this->normalizer->normalize($data->sourceOutputFormats, 'json', $context);
                $value = \is_iterable($normalized) ? new \PicturePark\API\Runtime\JsonObject($normalized) : $normalized;
            }
            $dataArray['sourceOutputFormats'] = $value;
        }
        if (array_key_exists('format', get_object_vars($data)) && null !== ($data->format ?? null)) {
            $value_1 = $data->format;
            if (is_object($data->format)) {
                $normalized_1 = $this->normalizer->normalize($data->format, 'json', $context);
                $value_1 = \is_iterable($normalized_1) ? new \PicturePark\API\Runtime\JsonObject($normalized_1) : $normalized_1;
            }
            $dataArray['format'] = $value_1;
        }
        if (!array_key_exists('names', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\PicturePark\API\Model\OutputFormatDetail::class, 'names');
        }
        $value_2 = $data->names;
        if (is_iterable($data->names)) {
            $values = new \PicturePark\API\Runtime\JsonObject();
            foreach ($data->names as $key => $value_3) {
                $values[$key] = $value_3;
            }
            $value_2 = $values;
        }
        $dataArray['names'] = $value_2;
        if (array_key_exists('retentionTime', get_object_vars($data)) && null !== ($data->retentionTime ?? null)) {
            $dataArray['retentionTime'] = $data->retentionTime;
        }
        if (array_key_exists('downloadFileNamePatterns', get_object_vars($data)) && null !== ($data->downloadFileNamePatterns ?? null)) {
            $value_4 = $data->downloadFileNamePatterns;
            if (is_iterable($data->downloadFileNamePatterns)) {
                $values_1 = new \PicturePark\API\Runtime\JsonObject();
                foreach ($data->downloadFileNamePatterns as $key_1 => $value_5) {
                    $values_1[$key_1] = $value_5;
                }
                $value_4 = $values_1;
            }
            $dataArray['downloadFileNamePatterns'] = $value_4;
        }
        if (array_key_exists('viewForAll', get_object_vars($data)) && null !== ($data->viewForAll ?? null)) {
            $dataArray['viewForAll'] = $data->viewForAll;
        }
        if (array_key_exists('enableXmpWriteback', get_object_vars($data)) && null !== ($data->enableXmpWriteback ?? null)) {
            $dataArray['enableXmpWriteback'] = $data->enableXmpWriteback;
        }
        if (array_key_exists('id', get_object_vars($data)) && null !== ($data->id ?? null)) {
            $dataArray['id'] = $data->id;
        }
        if (array_key_exists('system', get_object_vars($data)) && null !== ($data->system ?? null)) {
            $dataArray['system'] = $data->system;
        }
        if (array_key_exists('dynamic', get_object_vars($data)) && null !== ($data->dynamic ?? null)) {
            $dataArray['dynamic'] = $data->dynamic;
        }
        if (array_key_exists('dataExtraction', get_object_vars($data)) && null !== ($data->dataExtraction ?? null)) {
            $dataArray['dataExtraction'] = $data->dataExtraction;
        }
        if (array_key_exists('temporary', get_object_vars($data)) && null !== ($data->temporary ?? null)) {
            $dataArray['temporary'] = $data->temporary;
        }
        if (array_key_exists('audit', get_object_vars($data)) && null !== ($data->audit ?? null)) {
            $value_6 = $data->audit;
            if (is_object($data->audit)) {
                $normalized_2 = $this->normalizer->normalize($data->audit, 'json', $context);
                $value_6 = \is_iterable($normalized_2) ? new \PicturePark\API\Runtime\JsonObject($normalized_2) : $normalized_2;
            }
            $dataArray['audit'] = $value_6;
        }
        foreach ($data->additionalPropertyEntries() as $key_2 => $value_7) {
            if (preg_match('/.*/', (string) $key_2)) {
                $dataArray[$key_2] = $value_7;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\PicturePark\API\Model\OutputFormatDetail::class => false];
    }
}