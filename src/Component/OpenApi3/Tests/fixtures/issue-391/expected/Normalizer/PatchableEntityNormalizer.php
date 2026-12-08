<?php

namespace Gounlaf\JanephpBug\Normalizer;

use Jane\Component\JsonSchemaRuntime\Reference;
use Gounlaf\JanephpBug\Runtime\Normalizer\CheckArray;
use Gounlaf\JanephpBug\Runtime\Normalizer\ValidatorTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;
class PatchableEntityNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Gounlaf\JanephpBug\Model\PatchableEntity::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Gounlaf\JanephpBug\Model\PatchableEntity::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Gounlaf\JanephpBug\Model\PatchableEntity();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Gounlaf\JanephpBug\Model\PatchableEntity::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('nullable_property', $data) && $data['nullable_property'] !== null) {
            $object->nullableProperty = $data['nullable_property'];
            unset($data['nullable_property']);
        }
        elseif (\array_key_exists('nullable_property', $data)) {
            $object->nullableProperty = null;
            unset($data['nullable_property']);
        }
        if (\array_key_exists('nullable_and_required_property', $data) && $data['nullable_and_required_property'] !== null) {
            $object->nullableAndRequiredProperty = $data['nullable_and_required_property'];
            unset($data['nullable_and_required_property']);
        }
        elseif (\array_key_exists('nullable_and_required_property', $data)) {
            $object->nullableAndRequiredProperty = null;
            unset($data['nullable_and_required_property']);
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
        if (array_key_exists('nullableProperty', get_object_vars($data)) && null !== ($data->nullableProperty ?? null)) {
            $dataArray['nullable_property'] = $data->nullableProperty;
        }
        if (!array_key_exists('nullableAndRequiredProperty', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Gounlaf\JanephpBug\Model\PatchableEntity::class, 'nullableAndRequiredProperty');
        }
        $dataArray['nullable_and_required_property'] = $data->nullableAndRequiredProperty;
        foreach ($data->additionalPropertyEntries() as $key => $value) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Gounlaf\JanephpBug\Model\PatchableEntity::class => false];
    }
}