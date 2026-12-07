<?php

namespace Jane\Component\JsonSchema\Tests\Expected\RefAliasChain\Normalizer;

use Jane\Component\JsonSchemaRuntime\Reference;
use Jane\Component\JsonSchema\Tests\Expected\RefAliasChain\Runtime\Normalizer\CheckArray;
use Jane\Component\JsonSchema\Tests\Expected\RefAliasChain\Runtime\Normalizer\ValidatorTrait;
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
        return $type === \Jane\Component\JsonSchema\Tests\Expected\RefAliasChain\Model\Test::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return $data instanceof \Jane\Component\JsonSchema\Tests\Expected\RefAliasChain\Model\Test;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Jane\Component\JsonSchema\Tests\Expected\RefAliasChain\Model\Test();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Jane\Component\JsonSchema\Tests\Expected\RefAliasChain\Model\Test::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('direct', $data)) {
            $object->direct = $this->denormalizer->denormalize($data['direct'], \Jane\Component\JsonSchema\Tests\Expected\RefAliasChain\Model\Pet::class, 'json', $context);
        }
        if (\array_key_exists('alias', $data)) {
            $object->alias = $this->denormalizer->denormalize($data['alias'], \Jane\Component\JsonSchema\Tests\Expected\RefAliasChain\Model\Pet::class, 'json', $context);
        }
        if (\array_key_exists('chain', $data)) {
            $object->chain = $this->denormalizer->denormalize($data['chain'], \Jane\Component\JsonSchema\Tests\Expected\RefAliasChain\Model\Pet::class, 'json', $context);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('direct', get_object_vars($data)) && null !== ($data->direct ?? null)) {
            $normalized = $this->normalizer->normalize($data->direct, 'json', $context);
            $dataArray['direct'] = \is_iterable($normalized) ? new \Jane\Component\JsonSchema\Tests\Expected\RefAliasChain\Runtime\JsonObject($normalized) : $normalized;
        }
        if (array_key_exists('alias', get_object_vars($data)) && null !== ($data->alias ?? null)) {
            $normalized_1 = $this->normalizer->normalize($data->alias, 'json', $context);
            $dataArray['alias'] = \is_iterable($normalized_1) ? new \Jane\Component\JsonSchema\Tests\Expected\RefAliasChain\Runtime\JsonObject($normalized_1) : $normalized_1;
        }
        if (array_key_exists('chain', get_object_vars($data)) && null !== ($data->chain ?? null)) {
            $normalized_2 = $this->normalizer->normalize($data->chain, 'json', $context);
            $dataArray['chain'] = \is_iterable($normalized_2) ? new \Jane\Component\JsonSchema\Tests\Expected\RefAliasChain\Runtime\JsonObject($normalized_2) : $normalized_2;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Jane\Component\JsonSchema\Tests\Expected\RefAliasChain\Model\Test::class => false];
    }
}