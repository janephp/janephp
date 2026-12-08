<?php

namespace Jane\Component\OpenApi31\Tests\Expected\NamingCollisions\Normalizer;

use Jane\Component\JsonSchemaRuntime\Reference;
use Jane\Component\OpenApi31\Tests\Expected\NamingCollisions\Runtime\Normalizer\CheckArray;
use Jane\Component\OpenApi31\Tests\Expected\NamingCollisions\Runtime\Normalizer\ValidatorTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;
class HolderNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Jane\Component\OpenApi31\Tests\Expected\NamingCollisions\Model\Holder::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Jane\Component\OpenApi31\Tests\Expected\NamingCollisions\Model\Holder::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Jane\Component\OpenApi31\Tests\Expected\NamingCollisions\Model\Holder();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Jane\Component\OpenApi31\Tests\Expected\NamingCollisions\Model\Holder::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('nest.inner', $data)) {
            $object->nestInner = $this->denormalizer->denormalize($data['nest.inner'], \Jane\Component\OpenApi31\Tests\Expected\NamingCollisions\Model\HolderNestInner::class, 'json', $context);
            unset($data['nest.inner']);
        }
        if (\array_key_exists('nestInner', $data)) {
            $object->nestInner2 = $this->denormalizer->denormalize($data['nestInner'], \Jane\Component\OpenApi31\Tests\Expected\NamingCollisions\Model\HolderNestInner2::class, 'json', $context);
            unset($data['nestInner']);
        }
        if (\array_key_exists('fooBar', $data)) {
            $object->fooBar = $this->denormalizer->denormalize($data['fooBar'], \Jane\Component\OpenApi31\Tests\Expected\NamingCollisions\Model\FooBar2::class, 'json', $context);
            unset($data['fooBar']);
        }
        if (\array_key_exists('Ελληνικά', $data)) {
            $object->property = $this->denormalizer->denormalize($data['Ελληνικά'], \Jane\Component\OpenApi31\Tests\Expected\NamingCollisions\Model\Holder2::class, 'json', $context);
            unset($data['Ελληνικά']);
        }
        if (\array_key_exists('greek', $data)) {
            $object->greek = $this->denormalizer->denormalize($data['greek'], \Jane\Component\OpenApi31\Tests\Expected\NamingCollisions\Model\Model::class, 'json', $context);
            unset($data['greek']);
        }
        foreach ($data as $key => $value) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value;
            }
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('nestInner', get_object_vars($data)) && null !== ($data->nestInner ?? null)) {
            $normalized = $this->normalizer->normalize($data->nestInner, 'json', $context);
            $dataArray['nest.inner'] = \is_iterable($normalized) ? new \Jane\Component\OpenApi31\Tests\Expected\NamingCollisions\Runtime\JsonObject($normalized) : $normalized;
        }
        if (array_key_exists('nestInner2', get_object_vars($data)) && null !== ($data->nestInner2 ?? null)) {
            $normalized_1 = $this->normalizer->normalize($data->nestInner2, 'json', $context);
            $dataArray['nestInner'] = \is_iterable($normalized_1) ? new \Jane\Component\OpenApi31\Tests\Expected\NamingCollisions\Runtime\JsonObject($normalized_1) : $normalized_1;
        }
        if (array_key_exists('fooBar', get_object_vars($data)) && null !== ($data->fooBar ?? null)) {
            $normalized_2 = $this->normalizer->normalize($data->fooBar, 'json', $context);
            $dataArray['fooBar'] = \is_iterable($normalized_2) ? new \Jane\Component\OpenApi31\Tests\Expected\NamingCollisions\Runtime\JsonObject($normalized_2) : $normalized_2;
        }
        if (array_key_exists('property', get_object_vars($data)) && null !== ($data->property ?? null)) {
            $normalized_3 = $this->normalizer->normalize($data->property, 'json', $context);
            $dataArray['Ελληνικά'] = \is_iterable($normalized_3) ? new \Jane\Component\OpenApi31\Tests\Expected\NamingCollisions\Runtime\JsonObject($normalized_3) : $normalized_3;
        }
        if (array_key_exists('greek', get_object_vars($data)) && null !== ($data->greek ?? null)) {
            $normalized_4 = $this->normalizer->normalize($data->greek, 'json', $context);
            $dataArray['greek'] = \is_iterable($normalized_4) ? new \Jane\Component\OpenApi31\Tests\Expected\NamingCollisions\Runtime\JsonObject($normalized_4) : $normalized_4;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Jane\Component\OpenApi31\Tests\Expected\NamingCollisions\Model\Holder::class => false];
    }
}