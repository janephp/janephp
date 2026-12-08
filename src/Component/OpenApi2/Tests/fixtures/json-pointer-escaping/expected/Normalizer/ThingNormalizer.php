<?php

namespace Jane\Component\OpenApi2\Tests\Expected\JsonPointerEscaping\Normalizer;

use Jane\Component\JsonSchemaRuntime\Reference;
use Jane\Component\OpenApi2\Tests\Expected\JsonPointerEscaping\Runtime\Normalizer\CheckArray;
use Jane\Component\OpenApi2\Tests\Expected\JsonPointerEscaping\Runtime\Normalizer\ValidatorTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;
class ThingNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Jane\Component\OpenApi2\Tests\Expected\JsonPointerEscaping\Model\Thing::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Jane\Component\OpenApi2\Tests\Expected\JsonPointerEscaping\Model\Thing::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Jane\Component\OpenApi2\Tests\Expected\JsonPointerEscaping\Model\Thing();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Jane\Component\OpenApi2\Tests\Expected\JsonPointerEscaping\Model\Thing::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('slashed', $data)) {
            $object->slashed = $this->denormalizer->denormalize($data['slashed'], \Jane\Component\OpenApi2\Tests\Expected\JsonPointerEscaping\Model\AB::class, 'json', $context);
        }
        if (\array_key_exists('tilded', $data)) {
            $object->tilded = $this->denormalizer->denormalize($data['tilded'], \Jane\Component\OpenApi2\Tests\Expected\JsonPointerEscaping\Model\CD::class, 'json', $context);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('slashed', get_object_vars($data)) && null !== ($data->slashed ?? null)) {
            $normalized = $this->normalizer->normalize($data->slashed, 'json', $context);
            $dataArray['slashed'] = \is_iterable($normalized) ? new \Jane\Component\OpenApi2\Tests\Expected\JsonPointerEscaping\Runtime\JsonObject($normalized) : $normalized;
        }
        if (array_key_exists('tilded', get_object_vars($data)) && null !== ($data->tilded ?? null)) {
            $normalized_1 = $this->normalizer->normalize($data->tilded, 'json', $context);
            $dataArray['tilded'] = \is_iterable($normalized_1) ? new \Jane\Component\OpenApi2\Tests\Expected\JsonPointerEscaping\Runtime\JsonObject($normalized_1) : $normalized_1;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Jane\Component\OpenApi2\Tests\Expected\JsonPointerEscaping\Model\Thing::class => false];
    }
}