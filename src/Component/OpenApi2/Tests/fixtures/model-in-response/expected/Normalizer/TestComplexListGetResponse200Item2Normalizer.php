<?php

namespace Jane\Component\OpenApi2\Tests\Expected\ModelInResponse\Normalizer;

use Jane\Component\JsonSchemaRuntime\Reference;
use Jane\Component\OpenApi2\Tests\Expected\ModelInResponse\Runtime\Normalizer\CheckArray;
use Jane\Component\OpenApi2\Tests\Expected\ModelInResponse\Runtime\Normalizer\ValidatorTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;
class TestComplexListGetResponse200Item2Normalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Jane\Component\OpenApi2\Tests\Expected\ModelInResponse\Model\TestComplexListGetResponse200Item2::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Jane\Component\OpenApi2\Tests\Expected\ModelInResponse\Model\TestComplexListGetResponse200Item2::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Jane\Component\OpenApi2\Tests\Expected\ModelInResponse\Model\TestComplexListGetResponse200Item2();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Jane\Component\OpenApi2\Tests\Expected\ModelInResponse\Model\TestComplexListGetResponse200Item2::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('image_32', $data)) {
            $object->image32 = $data['image_32'];
        }
        if (\array_key_exists('image_64', $data)) {
            $object->image64 = $data['image_64'];
        }
        if (\array_key_exists('image_128', $data)) {
            $object->image128 = $data['image_128'];
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('image32', get_object_vars($data)) && null !== ($data->image32 ?? null)) {
            $dataArray['image_32'] = $data->image32;
        }
        if (array_key_exists('image64', get_object_vars($data)) && null !== ($data->image64 ?? null)) {
            $dataArray['image_64'] = $data->image64;
        }
        if (array_key_exists('image128', get_object_vars($data)) && null !== ($data->image128 ?? null)) {
            $dataArray['image_128'] = $data->image128;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Jane\Component\OpenApi2\Tests\Expected\ModelInResponse\Model\TestComplexListGetResponse200Item2::class => false];
    }
}