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
class SourceOutputFormatsNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \PicturePark\API\Model\SourceOutputFormats::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \PicturePark\API\Model\SourceOutputFormats::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \PicturePark\API\Model\SourceOutputFormats();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \PicturePark\API\Model\SourceOutputFormats::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('image', $data) && $data['image'] !== null) {
            $object->image = $data['image'];
        }
        elseif (\array_key_exists('image', $data)) {
            $object->image = null;
        }
        if (\array_key_exists('video', $data) && $data['video'] !== null) {
            $object->video = $data['video'];
        }
        elseif (\array_key_exists('video', $data)) {
            $object->video = null;
        }
        if (\array_key_exists('document', $data) && $data['document'] !== null) {
            $object->document = $data['document'];
        }
        elseif (\array_key_exists('document', $data)) {
            $object->document = null;
        }
        if (\array_key_exists('audio', $data) && $data['audio'] !== null) {
            $object->audio = $data['audio'];
        }
        elseif (\array_key_exists('audio', $data)) {
            $object->audio = null;
        }
        if (\array_key_exists('vector', $data) && $data['vector'] !== null) {
            $object->vector = $data['vector'];
        }
        elseif (\array_key_exists('vector', $data)) {
            $object->vector = null;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('image', get_object_vars($data)) && null !== ($data->image ?? null)) {
            $dataArray['image'] = $data->image;
        }
        if (array_key_exists('video', get_object_vars($data)) && null !== ($data->video ?? null)) {
            $dataArray['video'] = $data->video;
        }
        if (array_key_exists('document', get_object_vars($data)) && null !== ($data->document ?? null)) {
            $dataArray['document'] = $data->document;
        }
        if (array_key_exists('audio', get_object_vars($data)) && null !== ($data->audio ?? null)) {
            $dataArray['audio'] = $data->audio;
        }
        if (array_key_exists('vector', get_object_vars($data)) && null !== ($data->vector ?? null)) {
            $dataArray['vector'] = $data->vector;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\PicturePark\API\Model\SourceOutputFormats::class => false];
    }
}