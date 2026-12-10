<?php

namespace Jane\Component\JsonSchema\Tests\Expected\IdBaseUri\Normalizer;

use Jane\Component\JsonSchemaRuntime\Reference;
use Jane\Component\JsonSchema\Tests\Expected\IdBaseUri\Runtime\Normalizer\CheckArray;
use Jane\Component\JsonSchema\Tests\Expected\IdBaseUri\Runtime\Normalizer\ValidatorTrait;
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
        return $type === \Jane\Component\JsonSchema\Tests\Expected\IdBaseUri\Model\Root::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return $data instanceof \Jane\Component\JsonSchema\Tests\Expected\IdBaseUri\Model\Root;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Jane\Component\JsonSchema\Tests\Expected\IdBaseUri\Model\Root();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Jane\Component\JsonSchema\Tests\Expected\IdBaseUri\Model\Root::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('relative', $data)) {
            $object->relative = $this->denormalizer->denormalize($data['relative'], \Jane\Component\JsonSchema\Tests\Expected\IdBaseUri\Model\Item::class, 'json', $context);
        }
        if (\array_key_exists('absolute', $data)) {
            $object->absolute = $this->denormalizer->denormalize($data['absolute'], \Jane\Component\JsonSchema\Tests\Expected\IdBaseUri\Model\Item::class, 'json', $context);
        }
        if (\array_key_exists('scoped', $data)) {
            $object->scoped = $this->denormalizer->denormalize($data['scoped'], \Jane\Component\JsonSchema\Tests\Expected\IdBaseUri\Model\Scope::class, 'json', $context);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('relative', get_object_vars($data)) && null !== ($data->relative ?? null)) {
            $normalized = $this->normalizer->normalize($data->relative, 'json', $context);
            $dataArray['relative'] = \is_iterable($normalized) ? new \Jane\Component\JsonSchema\Tests\Expected\IdBaseUri\Runtime\JsonObject($normalized) : $normalized;
        }
        if (array_key_exists('absolute', get_object_vars($data)) && null !== ($data->absolute ?? null)) {
            $normalized_1 = $this->normalizer->normalize($data->absolute, 'json', $context);
            $dataArray['absolute'] = \is_iterable($normalized_1) ? new \Jane\Component\JsonSchema\Tests\Expected\IdBaseUri\Runtime\JsonObject($normalized_1) : $normalized_1;
        }
        if (array_key_exists('scoped', get_object_vars($data)) && null !== ($data->scoped ?? null)) {
            $normalized_2 = $this->normalizer->normalize($data->scoped, 'json', $context);
            $dataArray['scoped'] = \is_iterable($normalized_2) ? new \Jane\Component\JsonSchema\Tests\Expected\IdBaseUri\Runtime\JsonObject($normalized_2) : $normalized_2;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Jane\Component\JsonSchema\Tests\Expected\IdBaseUri\Model\Root::class => false];
    }
}