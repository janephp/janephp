<?php

namespace Jane\Component\JsonSchema\Tests\Expected\TestDefault\Normalizer;

use Jane\Component\JsonSchemaRuntime\Reference;
use Jane\Component\JsonSchema\Tests\Expected\TestDefault\Runtime\Normalizer\CheckArray;
use Jane\Component\JsonSchema\Tests\Expected\TestDefault\Runtime\Normalizer\ValidatorTrait;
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
        return $type === \Jane\Component\JsonSchema\Tests\Expected\TestDefault\Model\Test::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return $data instanceof \Jane\Component\JsonSchema\Tests\Expected\TestDefault\Model\Test;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Jane\Component\JsonSchema\Tests\Expected\TestDefault\Model\Test();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Jane\Component\JsonSchema\Tests\Expected\TestDefault\Model\Test::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('float', $data) && \is_int($data['float'])) {
            $data['float'] = (float) $data['float'];
        }
        if (\array_key_exists('bool', $data) && \is_int($data['bool'])) {
            $data['bool'] = (bool) $data['bool'];
        }
        if (\array_key_exists('string', $data) && $data['string'] !== null) {
            $object->string = $data['string'];
        }
        elseif (\array_key_exists('string', $data)) {
            $object->string = null;
        }
        if (\array_key_exists('bool', $data) && $data['bool'] !== null) {
            $object->bool = $data['bool'];
        }
        elseif (\array_key_exists('bool', $data)) {
            $object->bool = null;
        }
        if (\array_key_exists('integer', $data) && $data['integer'] !== null) {
            $object->integer = $data['integer'];
        }
        elseif (\array_key_exists('integer', $data)) {
            $object->integer = null;
        }
        if (\array_key_exists('float', $data) && $data['float'] !== null) {
            $object->float = $data['float'];
        }
        elseif (\array_key_exists('float', $data)) {
            $object->float = null;
        }
        if (\array_key_exists('array', $data) && $data['array'] !== null) {
            $values = [];
            foreach ($data['array'] as $value) {
                $values[] = $value;
            }
            $object->array = $values;
        }
        elseif (\array_key_exists('array', $data)) {
            $object->array = null;
        }
        if (\array_key_exists('object', $data) && $data['object'] !== null) {
            $values_1 = [];
            foreach ($data['object'] as $value_1) {
                $values_1[] = $value_1;
            }
            $object->object = $values_1;
        }
        elseif (\array_key_exists('object', $data)) {
            $object->object = null;
        }
        if (\array_key_exists('subObject', $data) && $data['subObject'] !== null) {
            $object->subObject = $this->denormalizer->denormalize($data['subObject'], \Jane\Component\JsonSchema\Tests\Expected\TestDefault\Model\TestSubObject::class, 'json', $context);
        }
        elseif (\array_key_exists('subObject', $data)) {
            $object->subObject = null;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('string', get_object_vars($data)) && null !== ($data->string ?? null) && $data->string !== 'content') {
            $dataArray['string'] = $data->string;
        }
        if (array_key_exists('bool', get_object_vars($data)) && null !== ($data->bool ?? null) && $data->bool !== true) {
            $dataArray['bool'] = $data->bool;
        }
        if (array_key_exists('integer', get_object_vars($data)) && null !== ($data->integer ?? null) && $data->integer !== 10) {
            $dataArray['integer'] = $data->integer;
        }
        if (array_key_exists('float', get_object_vars($data)) && null !== ($data->float ?? null) && $data->float !== 3.4) {
            $dataArray['float'] = $data->float;
        }
        if (array_key_exists('array', get_object_vars($data)) && null !== ($data->array ?? null) && $data->array !== array(0 => 'value')) {
            $values = [];
            foreach ($data->array as $value) {
                $values[] = $value;
            }
            $dataArray['array'] = $values;
        }
        if (array_key_exists('object', get_object_vars($data)) && null !== ($data->object ?? null) && $data->object !== array('key' => 'value')) {
            $values_1 = [];
            foreach ($data->object as $value_1) {
                $values_1[] = $value_1;
            }
            $dataArray['object'] = $values_1;
        }
        if (array_key_exists('subObject', get_object_vars($data)) && null !== ($data->subObject ?? null)) {
            $normalized = $this->normalizer->normalize($data->subObject, 'json', $context);
            $dataArray['subObject'] = \is_iterable($normalized) ? new \Jane\Component\JsonSchema\Tests\Expected\TestDefault\Runtime\JsonObject($normalized) : $normalized;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Jane\Component\JsonSchema\Tests\Expected\TestDefault\Model\Test::class => false];
    }
}