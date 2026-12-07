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
class EpsMetadataNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \PicturePark\API\Model\EpsMetadata::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \PicturePark\API\Model\EpsMetadata::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \PicturePark\API\Model\EpsMetadata();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \PicturePark\API\Model\EpsMetadata::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('widthInPoints', $data) && \is_int($data['widthInPoints'])) {
            $data['widthInPoints'] = (float) $data['widthInPoints'];
        }
        if (\array_key_exists('heightInPoints', $data) && \is_int($data['heightInPoints'])) {
            $data['heightInPoints'] = (float) $data['heightInPoints'];
        }
        if (\array_key_exists('isRasterized', $data) && \is_int($data['isRasterized'])) {
            $data['isRasterized'] = (bool) $data['isRasterized'];
        }
        if (\array_key_exists('isRasterized', $data)) {
            $object->isRasterized = $data['isRasterized'];
        }
        if (\array_key_exists('widthInPoints', $data)) {
            $object->widthInPoints = $data['widthInPoints'];
        }
        if (\array_key_exists('heightInPoints', $data)) {
            $object->heightInPoints = $data['heightInPoints'];
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (!array_key_exists('isRasterized', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\PicturePark\API\Model\EpsMetadata::class, 'isRasterized');
        }
        $dataArray['isRasterized'] = $data->isRasterized;
        if (!array_key_exists('widthInPoints', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\PicturePark\API\Model\EpsMetadata::class, 'widthInPoints');
        }
        $dataArray['widthInPoints'] = $data->widthInPoints;
        if (!array_key_exists('heightInPoints', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\PicturePark\API\Model\EpsMetadata::class, 'heightInPoints');
        }
        $dataArray['heightInPoints'] = $data->heightInPoints;
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\PicturePark\API\Model\EpsMetadata::class => false];
    }
}