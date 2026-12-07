<?php

namespace Jane\Component\JsonSchema\Tests\Expected\RecursiveAnyJsonValue\Normalizer;

use Jane\Component\JsonSchemaRuntime\Reference;
use Jane\Component\JsonSchema\Tests\Expected\RecursiveAnyJsonValue\Runtime\Normalizer\CheckArray;
use Jane\Component\JsonSchema\Tests\Expected\RecursiveAnyJsonValue\Runtime\Normalizer\ValidatorTrait;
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
        return $type === \Jane\Component\JsonSchema\Tests\Expected\RecursiveAnyJsonValue\Model\Test::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return $data instanceof \Jane\Component\JsonSchema\Tests\Expected\RecursiveAnyJsonValue\Model\Test;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Jane\Component\JsonSchema\Tests\Expected\RecursiveAnyJsonValue\Model\Test();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Jane\Component\JsonSchema\Tests\Expected\RecursiveAnyJsonValue\Model\Test::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('value', $data) && $data['value'] !== null) {
            $value = $data['value'];
            if (is_array($data['value']) && $this->isOnlyNumericKeys($data['value'])) {
                $values = [];
                foreach ($data['value'] as $value_1) {
                    $values[] = $value_1;
                }
                $value = $values;
            } elseif (is_string($data['value'])) {
                $value = $data['value'];
            } elseif (is_float($data['value'])) {
                $value = $data['value'];
            } elseif (is_bool($data['value'])) {
                $value = $data['value'];
            } elseif (is_null($data['value'])) {
                $value = $data['value'];
            } elseif (is_array($data['value'])) {
                $values_1 = new \Jane\Component\JsonSchema\Tests\Expected\RecursiveAnyJsonValue\Runtime\JsonObject();
                foreach ($data['value'] as $key => $value_2) {
                    $values_1[$key] = $value_2;
                }
                $value = $values_1;
            }
            $object->value = $value;
        }
        elseif (\array_key_exists('value', $data)) {
            $object->value = null;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('value', get_object_vars($data)) && null !== ($data->value ?? null)) {
            $value = $data->value;
            if (is_array($data->value)) {
                $values = [];
                foreach ($data->value as $value_1) {
                    $values[] = $value_1;
                }
                $value = $values;
            } elseif (is_string($data->value)) {
                $value = $data->value;
            } elseif (is_float($data->value)) {
                $value = $data->value;
            } elseif (is_bool($data->value)) {
                $value = $data->value;
            } elseif (is_null($data->value)) {
                $value = $data->value;
            } elseif (is_iterable($data->value)) {
                $values_1 = new \Jane\Component\JsonSchema\Tests\Expected\RecursiveAnyJsonValue\Runtime\JsonObject();
                foreach ($data->value as $key => $value_2) {
                    $values_1[$key] = $value_2;
                }
                $value = $values_1;
            }
            $dataArray['value'] = $value;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Jane\Component\JsonSchema\Tests\Expected\RecursiveAnyJsonValue\Model\Test::class => false];
    }
}