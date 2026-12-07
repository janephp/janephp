<?php

namespace Jane\Component\JsonSchema\Tests\Expected\ArrayObjectNullable\Normalizer;

use Jane\Component\JsonSchemaRuntime\Reference;
use Jane\Component\JsonSchema\Tests\Expected\ArrayObjectNullable\Runtime\Normalizer\CheckArray;
use Jane\Component\JsonSchema\Tests\Expected\ArrayObjectNullable\Runtime\Normalizer\ValidatorTrait;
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
        return $type === \Jane\Component\JsonSchema\Tests\Expected\ArrayObjectNullable\Model\Document::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return $data instanceof \Jane\Component\JsonSchema\Tests\Expected\ArrayObjectNullable\Model\Document;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Jane\Component\JsonSchema\Tests\Expected\ArrayObjectNullable\Model\Document();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Jane\Component\JsonSchema\Tests\Expected\ArrayObjectNullable\Model\Document::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('attributes', $data) && $data['attributes'] !== null) {
            $value = $data['attributes'];
            if (is_array($data['attributes']) && $this->isOnlyNumericKeys($data['attributes'])) {
                $values = [];
                foreach ($data['attributes'] as $value_1) {
                    $values[] = $this->denormalizer->denormalize($value_1, \Jane\Component\JsonSchema\Tests\Expected\ArrayObjectNullable\Model\Attributes::class, 'json', $context);
                }
                $value = $values;
            } elseif (is_null($data['attributes'])) {
                $value = $data['attributes'];
            }
            $object->attributes = $value;
        }
        elseif (\array_key_exists('attributes', $data)) {
            $object->attributes = null;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('attributes', get_object_vars($data)) && null !== ($data->attributes ?? null)) {
            $value = $data->attributes;
            if (is_array($data->attributes)) {
                $values = [];
                foreach ($data->attributes as $value_1) {
                    $normalized = $value_1 === null ? null : $this->normalizer->normalize($value_1, 'json', $context);
                    $values[] = \is_iterable($normalized) ? new \Jane\Component\JsonSchema\Tests\Expected\ArrayObjectNullable\Runtime\JsonObject($normalized) : $normalized;
                }
                $value = $values;
            } elseif (is_null($data->attributes)) {
                $value = $data->attributes;
            }
            $dataArray['attributes'] = $value;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Jane\Component\JsonSchema\Tests\Expected\ArrayObjectNullable\Model\Document::class => false];
    }
}