<?php

namespace Jane\Component\OpenApi3\Tests\Expected\RecursiveAnyJsonValue\Normalizer;

use Jane\Component\JsonSchemaRuntime\Reference;
use Jane\Component\OpenApi3\Tests\Expected\RecursiveAnyJsonValue\Runtime\Normalizer\CheckArray;
use Jane\Component\OpenApi3\Tests\Expected\RecursiveAnyJsonValue\Runtime\Normalizer\ValidatorTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;
class DocumentNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Jane\Component\OpenApi3\Tests\Expected\RecursiveAnyJsonValue\Model\Document::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Jane\Component\OpenApi3\Tests\Expected\RecursiveAnyJsonValue\Model\Document::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Jane\Component\OpenApi3\Tests\Expected\RecursiveAnyJsonValue\Model\Document();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Jane\Component\OpenApi3\Tests\Expected\RecursiveAnyJsonValue\Model\Document::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('data', $data) && $data['data'] !== null) {
            $value = $data['data'];
            if (is_array($data['data']) && $this->isOnlyNumericKeys($data['data'])) {
                $values = [];
                foreach ($data['data'] as $value_1) {
                    $values[] = $value_1;
                }
                $value = $values;
            } elseif (is_string($data['data'])) {
                $value = $data['data'];
            } elseif (is_float($data['data'])) {
                $value = $data['data'];
            } elseif (is_bool($data['data'])) {
                $value = $data['data'];
            } elseif (is_array($data['data'])) {
                $values_1 = new \Jane\Component\OpenApi3\Tests\Expected\RecursiveAnyJsonValue\Runtime\JsonObject();
                foreach ($data['data'] as $key => $value_2) {
                    $values_1[$key] = $value_2;
                }
                $value = $values_1;
            }
            $object->data = $value;
            unset($data['data']);
        }
        elseif (\array_key_exists('data', $data)) {
            $object->data = null;
            unset($data['data']);
        }
        foreach ($data as $key_1 => $value_3) {
            if (preg_match('/.*/', (string) $key_1)) {
                $object[$key_1] = $value_3;
            }
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('data', get_object_vars($data)) && null !== ($data->data ?? null)) {
            $value = $data->data;
            if (is_array($data->data)) {
                $values = [];
                foreach ($data->data as $value_1) {
                    $values[] = $value_1;
                }
                $value = $values;
            } elseif (is_string($data->data)) {
                $value = $data->data;
            } elseif (is_float($data->data)) {
                $value = $data->data;
            } elseif (is_bool($data->data)) {
                $value = $data->data;
            } elseif (is_iterable($data->data)) {
                $values_1 = new \Jane\Component\OpenApi3\Tests\Expected\RecursiveAnyJsonValue\Runtime\JsonObject();
                foreach ($data->data as $key => $value_2) {
                    $values_1[$key] = $value_2;
                }
                $value = $values_1;
            }
            $dataArray['data'] = $value;
        }
        foreach ($data->additionalPropertyEntries() as $key_1 => $value_3) {
            if (preg_match('/.*/', (string) $key_1)) {
                $dataArray[$key_1] = $value_3;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Jane\Component\OpenApi3\Tests\Expected\RecursiveAnyJsonValue\Model\Document::class => false];
    }
}