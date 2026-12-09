<?php

namespace Jane\Component\JsonSchema\Tests\Expected\Composition\Normalizer;

use Jane\Component\JsonSchemaRuntime\Reference;
use Jane\Component\JsonSchema\Tests\Expected\Composition\Runtime\Normalizer\CheckArray;
use Jane\Component\JsonSchema\Tests\Expected\Composition\Runtime\Normalizer\ValidatorTrait;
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
        return $type === \Jane\Component\JsonSchema\Tests\Expected\Composition\Model\Test::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return $data instanceof \Jane\Component\JsonSchema\Tests\Expected\Composition\Model\Test;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Jane\Component\JsonSchema\Tests\Expected\Composition\Model\Test();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Jane\Component\JsonSchema\Tests\Expected\Composition\Model\Test::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('typeless', $data)) {
            $object->typeless = $this->denormalizer->denormalize($data['typeless'], \Jane\Component\JsonSchema\Tests\Expected\Composition\Model\TypelessMember::class, 'json', $context);
        }
        if (\array_key_exists('inherited', $data)) {
            $object->inherited = $this->denormalizer->denormalize($data['inherited'], \Jane\Component\JsonSchema\Tests\Expected\Composition\Model\InheritedRequired::class, 'json', $context);
        }
        if (\array_key_exists('single', $data)) {
            $object->single = $this->denormalizer->denormalize($data['single'], \Jane\Component\JsonSchema\Tests\Expected\Composition\Model\Cat::class, 'json', $context);
        }
        if (\array_key_exists('lists', $data)) {
            $value = $data['lists'];
            if (is_array($data['lists']) && $this->isOnlyNumericKeys($data['lists']) && \count(\array_filter($data['lists'], static fn($item) => is_array($item))) === \count($data['lists'])) {
                $values = [];
                foreach ($data['lists'] as $value_1) {
                    $values[] = $this->denormalizer->denormalize($value_1, \Jane\Component\JsonSchema\Tests\Expected\Composition\Model\Cat::class, 'json', $context);
                }
                $value = $values;
            } elseif (is_array($data['lists']) && $this->isOnlyNumericKeys($data['lists']) && \count(\array_filter($data['lists'], static fn($item) => is_int($item))) === \count($data['lists'])) {
                $values_1 = [];
                foreach ($data['lists'] as $value_2) {
                    $values_1[] = $value_2;
                }
                $value = $values_1;
            }
            $object->lists = $value;
        }
        if (\array_key_exists('mixedItems', $data)) {
            $values_2 = [];
            foreach ($data['mixedItems'] as $value_3) {
                $value_4 = $value_3;
                if (is_string($value_3)) {
                    $value_4 = $value_3;
                } elseif (is_int($value_3)) {
                    $value_4 = $value_3;
                }
                $values_2[] = $value_4;
            }
            $object->mixedItems = $values_2;
        }
        if (\array_key_exists('anything', $data)) {
            $object->anything = $data['anything'];
        }
        if (\array_key_exists('conditional', $data)) {
            $object->conditional = $this->denormalizer->denormalize($data['conditional'], \Jane\Component\JsonSchema\Tests\Expected\Composition\Model\Conditional::class, 'json', $context);
        }
        if (\array_key_exists('unevaluated', $data)) {
            $object->unevaluated = $this->denormalizer->denormalize($data['unevaluated'], \Jane\Component\JsonSchema\Tests\Expected\Composition\Model\Unevaluated::class, 'json', $context);
        }
        if (\array_key_exists('arrayOrObject', $data)) {
            $value_5 = $data['arrayOrObject'];
            if (is_array($data['arrayOrObject']) && $this->isOnlyNumericKeys($data['arrayOrObject'])) {
                $values_3 = [];
                foreach ($data['arrayOrObject'] as $value_6) {
                    $values_3[] = $value_6;
                }
                $value_5 = $values_3;
            } elseif (is_array($data['arrayOrObject'])) {
                $values_4 = new \Jane\Component\JsonSchema\Tests\Expected\Composition\Runtime\JsonObject();
                foreach ($data['arrayOrObject'] as $key => $value_7) {
                    $values_4[$key] = $value_7;
                }
                $value_5 = $values_4;
            }
            $object->arrayOrObject = $value_5;
        }
        if (\array_key_exists('tuple', $data)) {
            $values_5 = [];
            foreach ($data['tuple'] as $key_1 => $value_8) {
                if (0 === $key_1) {
                    $values_5[] = $value_8;
                } elseif (1 === $key_1) {
                    $values_5[] = $this->denormalizer->denormalize($value_8, \Jane\Component\JsonSchema\Tests\Expected\Composition\Model\Cat::class, 'json', $context);
                } else {
                    $values_5[] = $value_8;
                }
            }
            $object->tuple = $values_5;
        }
        if (\array_key_exists('prefixTuple', $data)) {
            $values_6 = [];
            foreach ($data['prefixTuple'] as $key_2 => $value_9) {
                if (0 === $key_2) {
                    $values_6[] = $value_9;
                } elseif (1 === $key_2) {
                    $values_6[] = $this->denormalizer->denormalize($value_9, \Jane\Component\JsonSchema\Tests\Expected\Composition\Model\TestPrefixTupleItem1::class, 'json', $context);
                } else {
                    $values_6[] = $value_9;
                }
            }
            $object->prefixTuple = $values_6;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('typeless', get_object_vars($data)) && null !== ($data->typeless ?? null)) {
            $normalized = $this->normalizer->normalize($data->typeless, 'json', $context);
            $dataArray['typeless'] = \is_iterable($normalized) ? new \Jane\Component\JsonSchema\Tests\Expected\Composition\Runtime\JsonObject($normalized) : $normalized;
        }
        if (array_key_exists('inherited', get_object_vars($data)) && null !== ($data->inherited ?? null)) {
            $normalized_1 = $this->normalizer->normalize($data->inherited, 'json', $context);
            $dataArray['inherited'] = \is_iterable($normalized_1) ? new \Jane\Component\JsonSchema\Tests\Expected\Composition\Runtime\JsonObject($normalized_1) : $normalized_1;
        }
        if (array_key_exists('single', get_object_vars($data)) && null !== ($data->single ?? null)) {
            $normalized_2 = $this->normalizer->normalize($data->single, 'json', $context);
            $dataArray['single'] = \is_iterable($normalized_2) ? new \Jane\Component\JsonSchema\Tests\Expected\Composition\Runtime\JsonObject($normalized_2) : $normalized_2;
        }
        if (array_key_exists('lists', get_object_vars($data)) && null !== ($data->lists ?? null)) {
            $value = $data->lists;
            if (is_array($data->lists) && \count(\array_filter($data->lists, static fn($item) => is_object($item))) === \count($data->lists)) {
                $values = [];
                foreach ($data->lists as $value_1) {
                    $normalized_3 = $value_1 === null ? null : $this->normalizer->normalize($value_1, 'json', $context);
                    $values[] = \is_iterable($normalized_3) ? new \Jane\Component\JsonSchema\Tests\Expected\Composition\Runtime\JsonObject($normalized_3) : $normalized_3;
                }
                $value = $values;
            } elseif (is_array($data->lists) && \count(\array_filter($data->lists, static fn($item) => is_int($item))) === \count($data->lists)) {
                $values_1 = [];
                foreach ($data->lists as $value_2) {
                    $values_1[] = $value_2;
                }
                $value = $values_1;
            }
            $dataArray['lists'] = $value;
        }
        if (array_key_exists('mixedItems', get_object_vars($data)) && null !== ($data->mixedItems ?? null)) {
            $values_2 = [];
            foreach ($data->mixedItems as $value_3) {
                $value_4 = $value_3;
                if (is_string($value_3)) {
                    $value_4 = $value_3;
                } elseif (is_int($value_3)) {
                    $value_4 = $value_3;
                }
                $values_2[] = $value_4;
            }
            $dataArray['mixedItems'] = $values_2;
        }
        if (array_key_exists('anything', get_object_vars($data)) && null !== ($data->anything ?? null)) {
            $dataArray['anything'] = $data->anything;
        }
        if (array_key_exists('conditional', get_object_vars($data)) && null !== ($data->conditional ?? null)) {
            $normalized_4 = $this->normalizer->normalize($data->conditional, 'json', $context);
            $dataArray['conditional'] = \is_iterable($normalized_4) ? new \Jane\Component\JsonSchema\Tests\Expected\Composition\Runtime\JsonObject($normalized_4) : $normalized_4;
        }
        if (array_key_exists('unevaluated', get_object_vars($data)) && null !== ($data->unevaluated ?? null)) {
            $normalized_5 = $this->normalizer->normalize($data->unevaluated, 'json', $context);
            $dataArray['unevaluated'] = \is_iterable($normalized_5) ? new \Jane\Component\JsonSchema\Tests\Expected\Composition\Runtime\JsonObject($normalized_5) : $normalized_5;
        }
        if (array_key_exists('arrayOrObject', get_object_vars($data)) && null !== ($data->arrayOrObject ?? null)) {
            $value_5 = $data->arrayOrObject;
            if (is_array($data->arrayOrObject)) {
                $values_3 = [];
                foreach ($data->arrayOrObject as $value_6) {
                    $values_3[] = $value_6;
                }
                $value_5 = $values_3;
            } elseif (is_iterable($data->arrayOrObject)) {
                $values_4 = new \Jane\Component\JsonSchema\Tests\Expected\Composition\Runtime\JsonObject();
                foreach ($data->arrayOrObject as $key => $value_7) {
                    $values_4[$key] = $value_7;
                }
                $value_5 = $values_4;
            }
            $dataArray['arrayOrObject'] = $value_5;
        }
        if (array_key_exists('tuple', get_object_vars($data)) && null !== ($data->tuple ?? null)) {
            $values_5 = [];
            foreach ($data->tuple as $key_1 => $value_8) {
                if (0 === $key_1) {
                    $values_5[] = $value_8;
                } elseif (1 === $key_1) {
                    $normalized_6 = $value_8 === null ? null : $this->normalizer->normalize($value_8, 'json', $context);
                    $values_5[] = \is_iterable($normalized_6) ? new \Jane\Component\JsonSchema\Tests\Expected\Composition\Runtime\JsonObject($normalized_6) : $normalized_6;
                } else {
                    $values_5[] = $value_8;
                }
            }
            $dataArray['tuple'] = $values_5;
        }
        if (array_key_exists('prefixTuple', get_object_vars($data)) && null !== ($data->prefixTuple ?? null)) {
            $values_6 = [];
            foreach ($data->prefixTuple as $key_2 => $value_9) {
                if (0 === $key_2) {
                    $values_6[] = $value_9;
                } elseif (1 === $key_2) {
                    $normalized_7 = $value_9 === null ? null : $this->normalizer->normalize($value_9, 'json', $context);
                    $values_6[] = \is_iterable($normalized_7) ? new \Jane\Component\JsonSchema\Tests\Expected\Composition\Runtime\JsonObject($normalized_7) : $normalized_7;
                } else {
                    $values_6[] = $value_9;
                }
            }
            $dataArray['prefixTuple'] = $values_6;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Jane\Component\JsonSchema\Tests\Expected\Composition\Model\Test::class => false];
    }
}