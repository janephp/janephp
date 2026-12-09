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
class FormPostBodyNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Jane\Component\OpenApi31\Tests\Expected\RequestBodySerialization\Model\FormPostBody::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Jane\Component\OpenApi31\Tests\Expected\RequestBodySerialization\Model\FormPostBody::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Jane\Component\OpenApi31\Tests\Expected\RequestBodySerialization\Model\FormPostBody();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Jane\Component\OpenApi31\Tests\Expected\RequestBodySerialization\Model\FormPostBody::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('exploded', $data)) {
            $values = [];
            foreach ($data['exploded'] as $value) {
                $values[] = $value;
            }
            $object->exploded = $values;
            unset($data['exploded']);
        }
        if (\array_key_exists('piped', $data)) {
            $values_1 = [];
            foreach ($data['piped'] as $value_1) {
                $values_1[] = $value_1;
            }
            $object->piped = $values_1;
            unset($data['piped']);
        }
        if (\array_key_exists('filter', $data)) {
            $object->filter = $this->denormalizer->denormalize($data['filter'], \Jane\Component\OpenApi31\Tests\Expected\RequestBodySerialization\Model\FormPostBodyFilter::class, 'json', $context);
            unset($data['filter']);
        }
        if (\array_key_exists('meta', $data)) {
            $object->meta = $this->denormalizer->denormalize($data['meta'], \Jane\Component\OpenApi31\Tests\Expected\RequestBodySerialization\Model\FormPostBodyMeta::class, 'json', $context);
            unset($data['meta']);
        }
        if (\array_key_exists('plain', $data)) {
            $values_2 = [];
            foreach ($data['plain'] as $value_2) {
                $values_2[] = $value_2;
            }
            $object->plain = $values_2;
            unset($data['plain']);
        }
        foreach ($data as $key => $value_3) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value_3;
            }
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('exploded', get_object_vars($data)) && null !== ($data->exploded ?? null)) {
            $values = [];
            foreach ($data->exploded as $value) {
                $values[] = $value;
            }
            $dataArray['exploded'] = $values;
        }
        if (array_key_exists('piped', get_object_vars($data)) && null !== ($data->piped ?? null)) {
            $values_1 = [];
            foreach ($data->piped as $value_1) {
                $values_1[] = $value_1;
            }
            $dataArray['piped'] = $values_1;
        }
        if (array_key_exists('filter', get_object_vars($data)) && null !== ($data->filter ?? null)) {
            $normalized = $this->normalizer->normalize($data->filter, 'json', $context);
            $dataArray['filter'] = \is_iterable($normalized) ? new \Jane\Component\OpenApi31\Tests\Expected\RequestBodySerialization\Runtime\JsonObject($normalized) : $normalized;
        }
        if (array_key_exists('meta', get_object_vars($data)) && null !== ($data->meta ?? null)) {
            $normalized_1 = $this->normalizer->normalize($data->meta, 'json', $context);
            $dataArray['meta'] = \is_iterable($normalized_1) ? new \Jane\Component\OpenApi31\Tests\Expected\RequestBodySerialization\Runtime\JsonObject($normalized_1) : $normalized_1;
        }
        if (array_key_exists('plain', get_object_vars($data)) && null !== ($data->plain ?? null)) {
            $values_2 = [];
            foreach ($data->plain as $value_2) {
                $values_2[] = $value_2;
            }
            $dataArray['plain'] = $values_2;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value_3) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_3;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Jane\Component\OpenApi31\Tests\Expected\RequestBodySerialization\Model\FormPostBody::class => false];
    }
}