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
class VideoSpriteFormatNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \PicturePark\API\Model\VideoSpriteFormat::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \PicturePark\API\Model\VideoSpriteFormat::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \PicturePark\API\Model\VideoSpriteFormat();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('kind', $data)) {
            $object->kind = $data['kind'];
            unset($data['kind']);
        }
        if (\array_key_exists('spriteResizeAction', $data) && $data['spriteResizeAction'] !== null) {
            $value = $data['spriteResizeAction'];
            if (is_array($data['spriteResizeAction']) and \array_key_exists('width', $data['spriteResizeAction']) and \array_key_exists('height', $data['spriteResizeAction']) and \array_key_exists('resizeMode', $data['spriteResizeAction'])) {
                $value = $this->denormalizer->denormalize($data['spriteResizeAction'], \PicturePark\API\Model\ResizeAction::class, 'json', $context);
            }
            $object->spriteResizeAction = $value;
            unset($data['spriteResizeAction']);
        }
        elseif (\array_key_exists('spriteResizeAction', $data)) {
            $object->spriteResizeAction = null;
            unset($data['spriteResizeAction']);
        }
        if (\array_key_exists('maxNumberOfSprites', $data)) {
            $object->maxNumberOfSprites = $data['maxNumberOfSprites'];
            unset($data['maxNumberOfSprites']);
        }
        if (\array_key_exists('quality', $data)) {
            $object->quality = $data['quality'];
            unset($data['quality']);
        }
        if (\array_key_exists('extension', $data) && $data['extension'] !== null) {
            $object->extension = $data['extension'];
            unset($data['extension']);
        }
        elseif (\array_key_exists('extension', $data)) {
            $object->extension = null;
            unset($data['extension']);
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
        if (!array_key_exists('kind', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\PicturePark\API\Model\VideoSpriteFormat::class, 'kind');
        }
        $dataArray['kind'] = $data->kind;
        if (array_key_exists('spriteResizeAction', get_object_vars($data)) && null !== ($data->spriteResizeAction ?? null)) {
            $value = $data->spriteResizeAction;
            if (is_object($data->spriteResizeAction)) {
                $normalized = $this->normalizer->normalize($data->spriteResizeAction, 'json', $context);
                $value = \is_iterable($normalized) ? new \PicturePark\API\Runtime\JsonObject($normalized) : $normalized;
            }
            $dataArray['spriteResizeAction'] = $value;
        }
        if (array_key_exists('maxNumberOfSprites', get_object_vars($data)) && null !== ($data->maxNumberOfSprites ?? null)) {
            $dataArray['maxNumberOfSprites'] = $data->maxNumberOfSprites;
        }
        if (array_key_exists('quality', get_object_vars($data)) && null !== ($data->quality ?? null)) {
            $dataArray['quality'] = $data->quality;
        }
        if (array_key_exists('extension', get_object_vars($data)) && null !== ($data->extension ?? null)) {
            $dataArray['extension'] = $data->extension;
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
        return [\PicturePark\API\Model\VideoSpriteFormat::class => false];
    }
}