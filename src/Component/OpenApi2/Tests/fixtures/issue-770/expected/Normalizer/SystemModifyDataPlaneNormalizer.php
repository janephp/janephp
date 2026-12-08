<?php

namespace Jane\Component\OpenApi3\Tests\Expected\Issue770\Normalizer;

use Jane\Component\JsonSchemaRuntime\Reference;
use Jane\Component\OpenApi3\Tests\Expected\Issue770\Runtime\Normalizer\CheckArray;
use Jane\Component\OpenApi3\Tests\Expected\Issue770\Runtime\Normalizer\ValidatorTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;
class SystemModifyDataPlaneNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Jane\Component\OpenApi3\Tests\Expected\Issue770\Model\SystemModifyDataPlane::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Jane\Component\OpenApi3\Tests\Expected\Issue770\Model\SystemModifyDataPlane::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Jane\Component\OpenApi3\Tests\Expected\Issue770\Model\SystemModifyDataPlane();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Jane\Component\OpenApi3\Tests\Expected\Issue770\Model\SystemModifyDataPlane::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('keepConfig', $data) && \is_int($data['keepConfig'])) {
            $data['keepConfig'] = (bool) $data['keepConfig'];
        }
        if (\array_key_exists('isDataCenter', $data) && \is_int($data['isDataCenter'])) {
            $data['isDataCenter'] = (bool) $data['isDataCenter'];
        }
        if (\array_key_exists('interfaceMode', $data)) {
            $object->interfaceMode = $data['interfaceMode'];
        }
        if (\array_key_exists('primaryInterface', $data)) {
            $object->primaryInterface = $this->denormalizer->denormalize($data['primaryInterface'], \Jane\Component\OpenApi3\Tests\Expected\Issue770\Model\SystemPrimaryInterface::class, 'json', $context);
        }
        if (\array_key_exists('ipv6PrimaryInterface', $data)) {
            $object->ipv6PrimaryInterface = $this->denormalizer->denormalize($data['ipv6PrimaryInterface'], \Jane\Component\OpenApi3\Tests\Expected\Issue770\Model\SystemIpv6PrimaryInterface::class, 'json', $context);
        }
        if (\array_key_exists('ipv6SecondaryInterface', $data)) {
            $object->ipv6SecondaryInterface = $this->denormalizer->denormalize($data['ipv6SecondaryInterface'], \Jane\Component\OpenApi3\Tests\Expected\Issue770\Model\SystemIpv6SecondaryInterface::class, 'json', $context);
        }
        if (\array_key_exists('secondaryInterface', $data)) {
            $object->secondaryInterface = $this->denormalizer->denormalize($data['secondaryInterface'], \Jane\Component\OpenApi3\Tests\Expected\Issue770\Model\SystemSecondaryInterface::class, 'json', $context);
        }
        if (\array_key_exists('staticRoute', $data)) {
            $values = [];
            foreach ($data['staticRoute'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \Jane\Component\OpenApi3\Tests\Expected\Issue770\Model\SystemStaticRoute::class, 'json', $context);
            }
            $object->staticRoute = $values;
        }
        if (\array_key_exists('keepConfig', $data)) {
            $object->keepConfig = $data['keepConfig'];
        }
        if (\array_key_exists('isDataCenter', $data)) {
            $object->isDataCenter = $data['isDataCenter'];
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (!array_key_exists('interfaceMode', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Jane\Component\OpenApi3\Tests\Expected\Issue770\Model\SystemModifyDataPlane::class, 'interfaceMode');
        }
        $dataArray['interfaceMode'] = $data->interfaceMode;
        if (!array_key_exists('primaryInterface', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Jane\Component\OpenApi3\Tests\Expected\Issue770\Model\SystemModifyDataPlane::class, 'primaryInterface');
        }
        $normalized = $data->primaryInterface === null ? null : $this->normalizer->normalize($data->primaryInterface, 'json', $context);
        $dataArray['primaryInterface'] = \is_iterable($normalized) ? new \Jane\Component\OpenApi3\Tests\Expected\Issue770\Runtime\JsonObject($normalized) : $normalized;
        if (!array_key_exists('ipv6PrimaryInterface', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Jane\Component\OpenApi3\Tests\Expected\Issue770\Model\SystemModifyDataPlane::class, 'ipv6PrimaryInterface');
        }
        $normalized_1 = $data->ipv6PrimaryInterface === null ? null : $this->normalizer->normalize($data->ipv6PrimaryInterface, 'json', $context);
        $dataArray['ipv6PrimaryInterface'] = \is_iterable($normalized_1) ? new \Jane\Component\OpenApi3\Tests\Expected\Issue770\Runtime\JsonObject($normalized_1) : $normalized_1;
        if (array_key_exists('ipv6SecondaryInterface', get_object_vars($data)) && null !== ($data->ipv6SecondaryInterface ?? null)) {
            $normalized_2 = $this->normalizer->normalize($data->ipv6SecondaryInterface, 'json', $context);
            $dataArray['ipv6SecondaryInterface'] = \is_iterable($normalized_2) ? new \Jane\Component\OpenApi3\Tests\Expected\Issue770\Runtime\JsonObject($normalized_2) : $normalized_2;
        }
        if (array_key_exists('secondaryInterface', get_object_vars($data)) && null !== ($data->secondaryInterface ?? null)) {
            $normalized_3 = $this->normalizer->normalize($data->secondaryInterface, 'json', $context);
            $dataArray['secondaryInterface'] = \is_iterable($normalized_3) ? new \Jane\Component\OpenApi3\Tests\Expected\Issue770\Runtime\JsonObject($normalized_3) : $normalized_3;
        }
        if (array_key_exists('staticRoute', get_object_vars($data)) && null !== ($data->staticRoute ?? null)) {
            $values = [];
            foreach ($data->staticRoute as $value) {
                $normalized_4 = $value === null ? null : $this->normalizer->normalize($value, 'json', $context);
                $values[] = \is_iterable($normalized_4) ? new \Jane\Component\OpenApi3\Tests\Expected\Issue770\Runtime\JsonObject($normalized_4) : $normalized_4;
            }
            $dataArray['staticRoute'] = $values;
        }
        if (array_key_exists('keepConfig', get_object_vars($data)) && null !== ($data->keepConfig ?? null)) {
            $dataArray['keepConfig'] = $data->keepConfig;
        }
        if (array_key_exists('isDataCenter', get_object_vars($data)) && null !== ($data->isDataCenter ?? null)) {
            $dataArray['isDataCenter'] = $data->isDataCenter;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Jane\Component\OpenApi3\Tests\Expected\Issue770\Model\SystemModifyDataPlane::class => false];
    }
}