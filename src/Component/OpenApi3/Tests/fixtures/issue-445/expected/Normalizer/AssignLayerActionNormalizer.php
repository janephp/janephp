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
class AssignLayerActionNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \PicturePark\API\Model\AssignLayerAction::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \PicturePark\API\Model\AssignLayerAction::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \PicturePark\API\Model\AssignLayerAction();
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
        if (\array_key_exists('layerId', $data) && $data['layerId'] !== null) {
            $object->layerId = $data['layerId'];
            unset($data['layerId']);
        }
        elseif (\array_key_exists('layerId', $data)) {
            $object->layerId = null;
            unset($data['layerId']);
        }
        if (\array_key_exists('defaultValues', $data) && $data['defaultValues'] !== null) {
            $values = new \PicturePark\API\Runtime\JsonObject();
            foreach ($data['defaultValues'] as $key => $value) {
                $values[$key] = $value;
            }
            $object->defaultValues = $values;
            unset($data['defaultValues']);
        }
        elseif (\array_key_exists('defaultValues', $data)) {
            $object->defaultValues = null;
            unset($data['defaultValues']);
        }
        foreach ($data as $key_1 => $value_1) {
            if (preg_match('/.*/', (string) $key_1)) {
                $object[$key_1] = $value_1;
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
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\PicturePark\API\Model\AssignLayerAction::class, 'kind');
        }
        $dataArray['kind'] = $data->kind;
        if (array_key_exists('layerId', get_object_vars($data)) && null !== ($data->layerId ?? null)) {
            $dataArray['layerId'] = $data->layerId;
        }
        if (array_key_exists('defaultValues', get_object_vars($data)) && null !== ($data->defaultValues ?? null)) {
            $values = new \PicturePark\API\Runtime\JsonObject();
            foreach ($data->defaultValues as $key => $value) {
                $values[$key] = $value;
            }
            $dataArray['defaultValues'] = $values;
        }
        foreach ($data->additionalPropertyEntries() as $key_1 => $value_1) {
            if (preg_match('/.*/', (string) $key_1)) {
                $dataArray[$key_1] = $value_1;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\PicturePark\API\Model\AssignLayerAction::class => false];
    }
}