<?php

namespace Jane\Component\OpenApi31\Tests\Expected\AnyOfScalarNullFirst\Normalizer;

use Jane\Component\JsonSchemaRuntime\Reference;
use Jane\Component\OpenApi31\Tests\Expected\AnyOfScalarNullFirst\Runtime\Normalizer\CheckArray;
use Jane\Component\OpenApi31\Tests\Expected\AnyOfScalarNullFirst\Runtime\Normalizer\ValidatorTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;
class OwnerNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Jane\Component\OpenApi31\Tests\Expected\AnyOfScalarNullFirst\Model\Owner::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Jane\Component\OpenApi31\Tests\Expected\AnyOfScalarNullFirst\Model\Owner::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Jane\Component\OpenApi31\Tests\Expected\AnyOfScalarNullFirst\Model\Owner();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Jane\Component\OpenApi31\Tests\Expected\AnyOfScalarNullFirst\Model\Owner::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('scalar', $data)) {
            $value = $data['scalar'];
            if (is_string($data['scalar'])) {
                $value = $data['scalar'];
            } elseif (is_int($data['scalar'])) {
                $value = $data['scalar'];
            }
            $object->scalar = $value;
            unset($data['scalar']);
        }
        if (\array_key_exists('nullFirst', $data) && $data['nullFirst'] !== null) {
            $value_1 = $data['nullFirst'];
            if (is_null($data['nullFirst'])) {
                $value_1 = $data['nullFirst'];
            } elseif (is_array($data['nullFirst']) and \array_key_exists('petType', $data['nullFirst'])) {
                $value_1 = $this->denormalizer->denormalize($data['nullFirst'], \Jane\Component\OpenApi31\Tests\Expected\AnyOfScalarNullFirst\Model\Cat::class, 'json', $context);
            }
            $object->nullFirst = $value_1;
            unset($data['nullFirst']);
        }
        elseif (\array_key_exists('nullFirst', $data)) {
            $object->nullFirst = null;
            unset($data['nullFirst']);
        }
        if (\array_key_exists('bareNameMapping', $data)) {
            $value_2 = $data['bareNameMapping'];
            if (is_array($data['bareNameMapping']) and \array_key_exists('petType', $data['bareNameMapping']) and (isset($data['bareNameMapping']['petType']) and $data['bareNameMapping']['petType'] == 'cat')) {
                $value_2 = $this->denormalizer->denormalize($data['bareNameMapping'], \Jane\Component\OpenApi31\Tests\Expected\AnyOfScalarNullFirst\Model\Cat::class, 'json', $context);
            } elseif (is_array($data['bareNameMapping']) and \array_key_exists('petType', $data['bareNameMapping']) and (isset($data['bareNameMapping']['petType']) and $data['bareNameMapping']['petType'] == 'dog')) {
                $value_2 = $this->denormalizer->denormalize($data['bareNameMapping'], \Jane\Component\OpenApi31\Tests\Expected\AnyOfScalarNullFirst\Model\Dog::class, 'json', $context);
            }
            $object->bareNameMapping = $value_2;
            unset($data['bareNameMapping']);
        }
        if (\array_key_exists('noMapping', $data)) {
            $value_3 = $data['noMapping'];
            if (is_array($data['noMapping']) and \array_key_exists('petType', $data['noMapping']) and (isset($data['noMapping']['petType']) and $data['noMapping']['petType'] == 'Cat')) {
                $value_3 = $this->denormalizer->denormalize($data['noMapping'], \Jane\Component\OpenApi31\Tests\Expected\AnyOfScalarNullFirst\Model\Cat::class, 'json', $context);
            } elseif (is_array($data['noMapping']) and \array_key_exists('petType', $data['noMapping']) and (isset($data['noMapping']['petType']) and $data['noMapping']['petType'] == 'Dog')) {
                $value_3 = $this->denormalizer->denormalize($data['noMapping'], \Jane\Component\OpenApi31\Tests\Expected\AnyOfScalarNullFirst\Model\Dog::class, 'json', $context);
            }
            $object->noMapping = $value_3;
            unset($data['noMapping']);
        }
        foreach ($data as $key => $value_4) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value_4;
            }
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('scalar', get_object_vars($data)) && null !== ($data->scalar ?? null)) {
            $value = $data->scalar;
            if (is_string($data->scalar)) {
                $value = $data->scalar;
            } elseif (is_int($data->scalar)) {
                $value = $data->scalar;
            }
            $dataArray['scalar'] = $value;
        }
        if (array_key_exists('nullFirst', get_object_vars($data)) && null !== ($data->nullFirst ?? null)) {
            $value_1 = $data->nullFirst;
            if (is_null($data->nullFirst)) {
                $value_1 = $data->nullFirst;
            } elseif (is_object($data->nullFirst)) {
                $normalized = $this->normalizer->normalize($data->nullFirst, 'json', $context);
                $value_1 = \is_iterable($normalized) ? new \Jane\Component\OpenApi31\Tests\Expected\AnyOfScalarNullFirst\Runtime\JsonObject($normalized) : $normalized;
            }
            $dataArray['nullFirst'] = $value_1;
        }
        if (array_key_exists('bareNameMapping', get_object_vars($data)) && null !== ($data->bareNameMapping ?? null)) {
            $value_2 = $data->bareNameMapping;
            if (is_object($data->bareNameMapping)) {
                $normalized_1 = $this->normalizer->normalize($data->bareNameMapping, 'json', $context);
                $value_2 = \is_iterable($normalized_1) ? new \Jane\Component\OpenApi31\Tests\Expected\AnyOfScalarNullFirst\Runtime\JsonObject($normalized_1) : $normalized_1;
            } elseif (is_object($data->bareNameMapping)) {
                $normalized_2 = $this->normalizer->normalize($data->bareNameMapping, 'json', $context);
                $value_2 = \is_iterable($normalized_2) ? new \Jane\Component\OpenApi31\Tests\Expected\AnyOfScalarNullFirst\Runtime\JsonObject($normalized_2) : $normalized_2;
            }
            $dataArray['bareNameMapping'] = $value_2;
        }
        if (array_key_exists('noMapping', get_object_vars($data)) && null !== ($data->noMapping ?? null)) {
            $value_3 = $data->noMapping;
            if (is_object($data->noMapping)) {
                $normalized_3 = $this->normalizer->normalize($data->noMapping, 'json', $context);
                $value_3 = \is_iterable($normalized_3) ? new \Jane\Component\OpenApi31\Tests\Expected\AnyOfScalarNullFirst\Runtime\JsonObject($normalized_3) : $normalized_3;
            } elseif (is_object($data->noMapping)) {
                $normalized_4 = $this->normalizer->normalize($data->noMapping, 'json', $context);
                $value_3 = \is_iterable($normalized_4) ? new \Jane\Component\OpenApi31\Tests\Expected\AnyOfScalarNullFirst\Runtime\JsonObject($normalized_4) : $normalized_4;
            }
            $dataArray['noMapping'] = $value_3;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value_4) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_4;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Jane\Component\OpenApi31\Tests\Expected\AnyOfScalarNullFirst\Model\Owner::class => false];
    }
}