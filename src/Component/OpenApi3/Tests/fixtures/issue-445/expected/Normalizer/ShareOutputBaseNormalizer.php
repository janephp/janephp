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
class ShareOutputBaseNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \PicturePark\API\Model\ShareOutputBase::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \PicturePark\API\Model\ShareOutputBase::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \PicturePark\API\Model\ShareOutputBase();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \PicturePark\API\Model\ShareOutputBase::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (array_key_exists('kind', $data) and 'ShareOutputBasic' === $data['kind']) {
            return $this->denormalizer->denormalize($data, 'PicturePark\API\Model\ShareOutputBasic', $format, $context);
        }
        if (array_key_exists('kind', $data) and 'ShareOutputEmbed' === $data['kind']) {
            return $this->denormalizer->denormalize($data, 'PicturePark\API\Model\ShareOutputEmbed', $format, $context);
        }
        if (\array_key_exists('dynamicRendering', $data) && \is_int($data['dynamicRendering'])) {
            $data['dynamicRendering'] = (bool) $data['dynamicRendering'];
        }
        if (\array_key_exists('contentId', $data)) {
            $object->contentId = $data['contentId'];
        }
        if (\array_key_exists('outputFormatId', $data)) {
            $object->outputFormatId = $data['outputFormatId'];
        }
        if (\array_key_exists('viewUrl', $data) && $data['viewUrl'] !== null) {
            $object->viewUrl = $data['viewUrl'];
        }
        elseif (\array_key_exists('viewUrl', $data)) {
            $object->viewUrl = null;
        }
        if (\array_key_exists('downloadUrl', $data) && $data['downloadUrl'] !== null) {
            $object->downloadUrl = $data['downloadUrl'];
        }
        elseif (\array_key_exists('downloadUrl', $data)) {
            $object->downloadUrl = null;
        }
        if (\array_key_exists('detail', $data) && $data['detail'] !== null) {
            $value = $data['detail'];
            if (is_array($data['detail']) and \array_key_exists('kind', $data['detail'])) {
                $value = $this->denormalizer->denormalize($data['detail'], \PicturePark\API\Model\OutputDataBase::class, 'json', $context);
            }
            $object->detail = $value;
        }
        elseif (\array_key_exists('detail', $data)) {
            $object->detail = null;
        }
        if (\array_key_exists('dynamicRendering', $data)) {
            $object->dynamicRendering = $data['dynamicRendering'];
        }
        if (\array_key_exists('kind', $data)) {
            $object->kind = $data['kind'];
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (null !== ($data->kind ?? null) and 'ShareOutputBasic' === $data->kind and $data instanceof \PicturePark\API\Model\ShareOutputBasic) {
            return $this->normalizer->normalize($data, $format, $context);
        }
        if (null !== ($data->kind ?? null) and 'ShareOutputEmbed' === $data->kind and $data instanceof \PicturePark\API\Model\ShareOutputEmbed) {
            return $this->normalizer->normalize($data, $format, $context);
        }
        if (!array_key_exists('contentId', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\PicturePark\API\Model\ShareOutputBase::class, 'contentId');
        }
        $dataArray['contentId'] = $data->contentId;
        if (!array_key_exists('outputFormatId', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\PicturePark\API\Model\ShareOutputBase::class, 'outputFormatId');
        }
        $dataArray['outputFormatId'] = $data->outputFormatId;
        if (array_key_exists('viewUrl', get_object_vars($data)) && null !== ($data->viewUrl ?? null)) {
            $dataArray['viewUrl'] = $data->viewUrl;
        }
        if (array_key_exists('downloadUrl', get_object_vars($data)) && null !== ($data->downloadUrl ?? null)) {
            $dataArray['downloadUrl'] = $data->downloadUrl;
        }
        if (array_key_exists('detail', get_object_vars($data)) && null !== ($data->detail ?? null)) {
            $value = $data->detail;
            if (is_object($data->detail)) {
                $normalized = $this->normalizer->normalize($data->detail, 'json', $context);
                $value = \is_iterable($normalized) ? new \PicturePark\API\Runtime\JsonObject($normalized) : $normalized;
            }
            $dataArray['detail'] = $value;
        }
        if (!array_key_exists('dynamicRendering', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\PicturePark\API\Model\ShareOutputBase::class, 'dynamicRendering');
        }
        $dataArray['dynamicRendering'] = $data->dynamicRendering;
        if (!array_key_exists('kind', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\PicturePark\API\Model\ShareOutputBase::class, 'kind');
        }
        $dataArray['kind'] = $data->kind;
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\PicturePark\API\Model\ShareOutputBase::class => false];
    }
}