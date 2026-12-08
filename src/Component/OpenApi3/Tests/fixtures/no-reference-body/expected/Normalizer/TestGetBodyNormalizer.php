<?php

namespace Jane\Component\OpenApi3\Tests\Expected\NoReferenceBody\Normalizer;

use Jane\Component\JsonSchemaRuntime\Reference;
use Jane\Component\OpenApi3\Tests\Expected\NoReferenceBody\Runtime\Normalizer\CheckArray;
use Jane\Component\OpenApi3\Tests\Expected\NoReferenceBody\Runtime\Normalizer\ValidatorTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;
class TestGetBodyNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Jane\Component\OpenApi3\Tests\Expected\NoReferenceBody\Model\TestGetBody::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Jane\Component\OpenApi3\Tests\Expected\NoReferenceBody\Model\TestGetBody::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Jane\Component\OpenApi3\Tests\Expected\NoReferenceBody\Model\TestGetBody();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Jane\Component\OpenApi3\Tests\Expected\NoReferenceBody\Model\TestGetBody::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('foo', $data)) {
            $object->foo = $data['foo'];
            unset($data['foo']);
        }
        if (\array_key_exists('Bar', $data)) {
            $object->bar = $this->denormalizer->denormalize($data['Bar'], \Jane\Component\OpenApi3\Tests\Expected\NoReferenceBody\Model\Bar::class, 'json', $context);
            unset($data['Bar']);
        }
        if (\array_key_exists('Baz', $data)) {
            $object->baz = $this->denormalizer->denormalize($data['Baz'], \Jane\Component\OpenApi3\Tests\Expected\NoReferenceBody\Model\TestGetBodyBaz::class, 'json', $context);
            unset($data['Baz']);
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
        if (array_key_exists('foo', get_object_vars($data)) && null !== ($data->foo ?? null)) {
            $dataArray['foo'] = $data->foo;
        }
        if (array_key_exists('bar', get_object_vars($data)) && null !== ($data->bar ?? null)) {
            $normalized = $this->normalizer->normalize($data->bar, 'json', $context);
            $dataArray['Bar'] = \is_iterable($normalized) ? new \Jane\Component\OpenApi3\Tests\Expected\NoReferenceBody\Runtime\JsonObject($normalized) : $normalized;
        }
        if (array_key_exists('baz', get_object_vars($data)) && null !== ($data->baz ?? null)) {
            $normalized_1 = $this->normalizer->normalize($data->baz, 'json', $context);
            $dataArray['Baz'] = \is_iterable($normalized_1) ? new \Jane\Component\OpenApi3\Tests\Expected\NoReferenceBody\Runtime\JsonObject($normalized_1) : $normalized_1;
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
        return [\Jane\Component\OpenApi3\Tests\Expected\NoReferenceBody\Model\TestGetBody::class => false];
    }
}