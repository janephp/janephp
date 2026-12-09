<?php

namespace Jane\Component\OpenApi31\Tests\Expected\RequestBodySerialization\Normalizer;

use Jane\Component\JsonSchemaRuntime\Reference;
use Jane\Component\OpenApi31\Tests\Expected\RequestBodySerialization\Runtime\Normalizer\CheckArray;
use Jane\Component\OpenApi31\Tests\Expected\RequestBodySerialization\Runtime\Normalizer\ValidatorTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;
class MultipartPostBodyNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Jane\Component\OpenApi31\Tests\Expected\RequestBodySerialization\Model\MultipartPostBody::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Jane\Component\OpenApi31\Tests\Expected\RequestBodySerialization\Model\MultipartPostBody::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Jane\Component\OpenApi31\Tests\Expected\RequestBodySerialization\Model\MultipartPostBody();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Jane\Component\OpenApi31\Tests\Expected\RequestBodySerialization\Model\MultipartPostBody::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('price', $data) && \is_int($data['price'])) {
            $data['price'] = (float) $data['price'];
        }
        if (\array_key_exists('active', $data) && \is_int($data['active'])) {
            $data['active'] = (bool) $data['active'];
        }
        if (\array_key_exists('price', $data)) {
            $object->price = $data['price'];
            unset($data['price']);
        }
        if (\array_key_exists('active', $data)) {
            $object->active = $data['active'];
            unset($data['active']);
        }
        if (\array_key_exists('tags', $data)) {
            $values = [];
            foreach ($data['tags'] as $value) {
                $values[] = $value;
            }
            $object->tags = $values;
            unset($data['tags']);
        }
        if (\array_key_exists('files', $data)) {
            $values_1 = [];
            foreach ($data['files'] as $value_1) {
                $values_1[] = $value_1;
            }
            $object->files = $values_1;
            unset($data['files']);
        }
        if (\array_key_exists('meta', $data)) {
            $object->meta = $this->denormalizer->denormalize($data['meta'], \Jane\Component\OpenApi31\Tests\Expected\RequestBodySerialization\Model\MultipartPostBodyMeta::class, 'json', $context);
            unset($data['meta']);
        }
        if (\array_key_exists('avatar', $data)) {
            $object->avatar = $data['avatar'];
            unset($data['avatar']);
        }
        foreach ($data as $key => $value_2) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value_2;
            }
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('price', get_object_vars($data)) && null !== ($data->price ?? null)) {
            $dataArray['price'] = $data->price;
        }
        if (array_key_exists('active', get_object_vars($data)) && null !== ($data->active ?? null)) {
            $dataArray['active'] = $data->active;
        }
        if (array_key_exists('tags', get_object_vars($data)) && null !== ($data->tags ?? null)) {
            $values = [];
            foreach ($data->tags as $value) {
                $values[] = $value;
            }
            $dataArray['tags'] = $values;
        }
        if (array_key_exists('files', get_object_vars($data)) && null !== ($data->files ?? null)) {
            $values_1 = [];
            foreach ($data->files as $value_1) {
                $values_1[] = $value_1;
            }
            $dataArray['files'] = $values_1;
        }
        if (array_key_exists('meta', get_object_vars($data)) && null !== ($data->meta ?? null)) {
            $normalized = $this->normalizer->normalize($data->meta, 'json', $context);
            $dataArray['meta'] = \is_iterable($normalized) ? new \Jane\Component\OpenApi31\Tests\Expected\RequestBodySerialization\Runtime\JsonObject($normalized) : $normalized;
        }
        if (array_key_exists('avatar', get_object_vars($data)) && null !== ($data->avatar ?? null)) {
            $dataArray['avatar'] = $data->avatar;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value_2) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_2;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Jane\Component\OpenApi31\Tests\Expected\RequestBodySerialization\Model\MultipartPostBody::class => false];
    }
}