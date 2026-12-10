<?php

namespace Jane\Component\JsonSchema\Tests\Expected\IdOtherFile\A\Normalizer;

use Jane\Component\JsonSchemaRuntime\Reference;
use Jane\Component\JsonSchema\Tests\Expected\IdOtherFile\A\Runtime\Normalizer\CheckArray;
use Jane\Component\JsonSchema\Tests\Expected\IdOtherFile\A\Runtime\Normalizer\ValidatorTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;
class ANormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Jane\Component\JsonSchema\Tests\Expected\IdOtherFile\A\Model\A::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return $data instanceof \Jane\Component\JsonSchema\Tests\Expected\IdOtherFile\A\Model\A;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Jane\Component\JsonSchema\Tests\Expected\IdOtherFile\A\Model\A();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Jane\Component\JsonSchema\Tests\Expected\IdOtherFile\A\Model\A::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('b', $data)) {
            $object->b = $this->denormalizer->denormalize($data['b'], \Jane\Component\JsonSchema\Tests\Expected\IdOtherFile\B\Model\B::class, 'json', $context);
        }
        if (\array_key_exists('address', $data)) {
            $object->address = $this->denormalizer->denormalize($data['address'], \Jane\Component\JsonSchema\Tests\Expected\IdOtherFile\B\Model\Address::class, 'json', $context);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('b', get_object_vars($data)) && null !== ($data->b ?? null)) {
            $normalized = $this->normalizer->normalize($data->b, 'json', $context);
            $dataArray['b'] = \is_iterable($normalized) ? new \Jane\Component\JsonSchema\Tests\Expected\IdOtherFile\A\Runtime\JsonObject($normalized) : $normalized;
        }
        if (array_key_exists('address', get_object_vars($data)) && null !== ($data->address ?? null)) {
            $normalized_1 = $this->normalizer->normalize($data->address, 'json', $context);
            $dataArray['address'] = \is_iterable($normalized_1) ? new \Jane\Component\JsonSchema\Tests\Expected\IdOtherFile\A\Runtime\JsonObject($normalized_1) : $normalized_1;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Jane\Component\JsonSchema\Tests\Expected\IdOtherFile\A\Model\A::class => false];
    }
}