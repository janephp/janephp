<?php

namespace Jane\Component\JsonSchema\Tests\Expected\Anchor\Normalizer;

use Jane\Component\JsonSchemaRuntime\Reference;
use Jane\Component\JsonSchema\Tests\Expected\Anchor\Runtime\Normalizer\CheckArray;
use Jane\Component\JsonSchema\Tests\Expected\Anchor\Runtime\Normalizer\ValidatorTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;
class RootNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Jane\Component\JsonSchema\Tests\Expected\Anchor\Model\Root::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return $data instanceof \Jane\Component\JsonSchema\Tests\Expected\Anchor\Model\Root;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Jane\Component\JsonSchema\Tests\Expected\Anchor\Model\Root();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Jane\Component\JsonSchema\Tests\Expected\Anchor\Model\Root::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('pet', $data)) {
            $object->pet = $this->denormalizer->denormalize($data['pet'], \Jane\Component\JsonSchema\Tests\Expected\Anchor\Model\Pet::class, 'json', $context);
        }
        if (\array_key_exists('owner', $data)) {
            $object->owner = $this->denormalizer->denormalize($data['owner'], \Jane\Component\JsonSchema\Tests\Expected\Anchor\Model\RootOwner::class, 'json', $context);
        }
        if (\array_key_exists('legacy', $data)) {
            $object->legacy = $this->denormalizer->denormalize($data['legacy'], \Jane\Component\JsonSchema\Tests\Expected\Anchor\Model\Legacy::class, 'json', $context);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('pet', get_object_vars($data)) && null !== ($data->pet ?? null)) {
            $normalized = $this->normalizer->normalize($data->pet, 'json', $context);
            $dataArray['pet'] = \is_iterable($normalized) ? new \Jane\Component\JsonSchema\Tests\Expected\Anchor\Runtime\JsonObject($normalized) : $normalized;
        }
        if (array_key_exists('owner', get_object_vars($data)) && null !== ($data->owner ?? null)) {
            $normalized_1 = $this->normalizer->normalize($data->owner, 'json', $context);
            $dataArray['owner'] = \is_iterable($normalized_1) ? new \Jane\Component\JsonSchema\Tests\Expected\Anchor\Runtime\JsonObject($normalized_1) : $normalized_1;
        }
        if (array_key_exists('legacy', get_object_vars($data)) && null !== ($data->legacy ?? null)) {
            $normalized_2 = $this->normalizer->normalize($data->legacy, 'json', $context);
            $dataArray['legacy'] = \is_iterable($normalized_2) ? new \Jane\Component\JsonSchema\Tests\Expected\Anchor\Runtime\JsonObject($normalized_2) : $normalized_2;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Jane\Component\JsonSchema\Tests\Expected\Anchor\Model\Root::class => false];
    }
}