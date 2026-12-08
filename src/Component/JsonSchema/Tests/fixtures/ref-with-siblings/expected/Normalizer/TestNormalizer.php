<?php

namespace Jane\Component\JsonSchema\Tests\Expected\RefWithSiblings\Normalizer;

use Jane\Component\JsonSchemaRuntime\Reference;
use Jane\Component\JsonSchema\Tests\Expected\RefWithSiblings\Runtime\Normalizer\CheckArray;
use Jane\Component\JsonSchema\Tests\Expected\RefWithSiblings\Runtime\Normalizer\ValidatorTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;
class TestNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Jane\Component\JsonSchema\Tests\Expected\RefWithSiblings\Model\Test::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return $data instanceof \Jane\Component\JsonSchema\Tests\Expected\RefWithSiblings\Model\Test;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Jane\Component\JsonSchema\Tests\Expected\RefWithSiblings\Model\Test();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Jane\Component\JsonSchema\Tests\Expected\RefWithSiblings\Model\Test::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('pet', $data)) {
            $object->pet = $this->denormalizer->denormalize($data['pet'], \Jane\Component\JsonSchema\Tests\Expected\RefWithSiblings\Model\Pet::class, 'json', $context);
        }
        if (\array_key_exists('nullablePet', $data) && $data['nullablePet'] !== null) {
            $object->nullablePet = $this->denormalizer->denormalize($data['nullablePet'], \Jane\Component\JsonSchema\Tests\Expected\RefWithSiblings\Model\Pet::class, 'json', $context);
        }
        elseif (\array_key_exists('nullablePet', $data)) {
            $object->nullablePet = null;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('pet', get_object_vars($data)) && null !== ($data->pet ?? null)) {
            $normalized = $this->normalizer->normalize($data->pet, 'json', $context);
            $dataArray['pet'] = \is_iterable($normalized) ? new \Jane\Component\JsonSchema\Tests\Expected\RefWithSiblings\Runtime\JsonObject($normalized) : $normalized;
        }
        if (array_key_exists('nullablePet', get_object_vars($data)) && null !== ($data->nullablePet ?? null)) {
            $normalized_1 = $this->normalizer->normalize($data->nullablePet, 'json', $context);
            $dataArray['nullablePet'] = \is_iterable($normalized_1) ? new \Jane\Component\JsonSchema\Tests\Expected\RefWithSiblings\Runtime\JsonObject($normalized_1) : $normalized_1;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Jane\Component\JsonSchema\Tests\Expected\RefWithSiblings\Model\Test::class => false];
    }
}