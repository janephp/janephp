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
class MatchRegexConditionNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \PicturePark\API\Model\MatchRegexCondition::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \PicturePark\API\Model\MatchRegexCondition::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \PicturePark\API\Model\MatchRegexCondition();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('traceRefId', $data) && $data['traceRefId'] !== null) {
            $object->traceRefId = $data['traceRefId'];
            unset($data['traceRefId']);
        }
        elseif (\array_key_exists('traceRefId', $data)) {
            $object->traceRefId = null;
            unset($data['traceRefId']);
        }
        if (\array_key_exists('kind', $data)) {
            $object->kind = $data['kind'];
            unset($data['kind']);
        }
        if (\array_key_exists('fieldPath', $data) && $data['fieldPath'] !== null) {
            $object->fieldPath = $data['fieldPath'];
            unset($data['fieldPath']);
        }
        elseif (\array_key_exists('fieldPath', $data)) {
            $object->fieldPath = null;
            unset($data['fieldPath']);
        }
        if (\array_key_exists('regex', $data) && $data['regex'] !== null) {
            $object->regex = $data['regex'];
            unset($data['regex']);
        }
        elseif (\array_key_exists('regex', $data)) {
            $object->regex = null;
            unset($data['regex']);
        }
        if (\array_key_exists('storeIn', $data) && $data['storeIn'] !== null) {
            $object->storeIn = $data['storeIn'];
            unset($data['storeIn']);
        }
        elseif (\array_key_exists('storeIn', $data)) {
            $object->storeIn = null;
            unset($data['storeIn']);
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
        if (array_key_exists('traceRefId', get_object_vars($data)) && null !== ($data->traceRefId ?? null)) {
            $dataArray['traceRefId'] = $data->traceRefId;
        }
        if (!array_key_exists('kind', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\PicturePark\API\Model\MatchRegexCondition::class, 'kind');
        }
        $dataArray['kind'] = $data->kind;
        if (array_key_exists('fieldPath', get_object_vars($data)) && null !== ($data->fieldPath ?? null)) {
            $dataArray['fieldPath'] = $data->fieldPath;
        }
        if (array_key_exists('regex', get_object_vars($data)) && null !== ($data->regex ?? null)) {
            $dataArray['regex'] = $data->regex;
        }
        if (array_key_exists('storeIn', get_object_vars($data)) && null !== ($data->storeIn ?? null)) {
            $dataArray['storeIn'] = $data->storeIn;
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
        return [\PicturePark\API\Model\MatchRegexCondition::class => false];
    }
}