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
class SystemModifyControlPlaneNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Jane\Component\OpenApi3\Tests\Expected\Issue770\Model\SystemModifyControlPlane::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Jane\Component\OpenApi3\Tests\Expected\Issue770\Model\SystemModifyControlPlane::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Jane\Component\OpenApi3\Tests\Expected\Issue770\Model\SystemModifyControlPlane();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Jane\Component\OpenApi3\Tests\Expected\Issue770\Model\SystemModifyControlPlane::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('enableAccessAndCoreSeparation', $data) && \is_int($data['enableAccessAndCoreSeparation'])) {
            $data['enableAccessAndCoreSeparation'] = (bool) $data['enableAccessAndCoreSeparation'];
        }
        if (\array_key_exists('ipv4ControlInterface', $data)) {
            $object->ipv4ControlInterface = $this->denormalizer->denormalize($data['ipv4ControlInterface'], \Jane\Component\OpenApi3\Tests\Expected\Issue770\Model\SystemIpv4ControlInterface::class, 'json', $context);
        }
        if (\array_key_exists('ipv4ClusterInterface', $data)) {
            $object->ipv4ClusterInterface = $this->denormalizer->denormalize($data['ipv4ClusterInterface'], \Jane\Component\OpenApi3\Tests\Expected\Issue770\Model\SystemIpv4ClusterInterface::class, 'json', $context);
        }
        if (\array_key_exists('ipv4ManagementInterface', $data)) {
            $object->ipv4ManagementInterface = $this->denormalizer->denormalize($data['ipv4ManagementInterface'], \Jane\Component\OpenApi3\Tests\Expected\Issue770\Model\SystemIpv4ManagementInterface::class, 'json', $context);
        }
        if (\array_key_exists('ipv6ControlInterface', $data)) {
            $object->ipv6ControlInterface = $this->denormalizer->denormalize($data['ipv6ControlInterface'], \Jane\Component\OpenApi3\Tests\Expected\Issue770\Model\SystemIpv6ControlInterface::class, 'json', $context);
        }
        if (\array_key_exists('ipv6ManagementInterface', $data)) {
            $object->ipv6ManagementInterface = $this->denormalizer->denormalize($data['ipv6ManagementInterface'], \Jane\Component\OpenApi3\Tests\Expected\Issue770\Model\SystemIpv6ManagementInterface::class, 'json', $context);
        }
        if (\array_key_exists('enableAccessAndCoreSeparation', $data)) {
            $object->enableAccessAndCoreSeparation = $data['enableAccessAndCoreSeparation'];
        }
        if (\array_key_exists('ipv4AccessAndCoreSeparation', $data)) {
            $object->ipv4AccessAndCoreSeparation = $this->denormalizer->denormalize($data['ipv4AccessAndCoreSeparation'], \Jane\Component\OpenApi3\Tests\Expected\Issue770\Model\SystemIpv4AccessAndCoreSeparation::class, 'json', $context);
        }
        if (\array_key_exists('ipv6AccessAndCoreSeparation', $data)) {
            $object->ipv6AccessAndCoreSeparation = $this->denormalizer->denormalize($data['ipv6AccessAndCoreSeparation'], \Jane\Component\OpenApi3\Tests\Expected\Issue770\Model\SystemIpv6AccessAndCoreSeparation::class, 'json', $context);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('ipv4ControlInterface', get_object_vars($data)) && null !== ($data->ipv4ControlInterface ?? null)) {
            $normalized = $this->normalizer->normalize($data->ipv4ControlInterface, 'json', $context);
            $dataArray['ipv4ControlInterface'] = \is_iterable($normalized) ? new \Jane\Component\OpenApi3\Tests\Expected\Issue770\Runtime\JsonObject($normalized) : $normalized;
        }
        if (array_key_exists('ipv4ClusterInterface', get_object_vars($data)) && null !== ($data->ipv4ClusterInterface ?? null)) {
            $normalized_1 = $this->normalizer->normalize($data->ipv4ClusterInterface, 'json', $context);
            $dataArray['ipv4ClusterInterface'] = \is_iterable($normalized_1) ? new \Jane\Component\OpenApi3\Tests\Expected\Issue770\Runtime\JsonObject($normalized_1) : $normalized_1;
        }
        if (array_key_exists('ipv4ManagementInterface', get_object_vars($data)) && null !== ($data->ipv4ManagementInterface ?? null)) {
            $normalized_2 = $this->normalizer->normalize($data->ipv4ManagementInterface, 'json', $context);
            $dataArray['ipv4ManagementInterface'] = \is_iterable($normalized_2) ? new \Jane\Component\OpenApi3\Tests\Expected\Issue770\Runtime\JsonObject($normalized_2) : $normalized_2;
        }
        if (array_key_exists('ipv6ControlInterface', get_object_vars($data)) && null !== ($data->ipv6ControlInterface ?? null)) {
            $normalized_3 = $this->normalizer->normalize($data->ipv6ControlInterface, 'json', $context);
            $dataArray['ipv6ControlInterface'] = \is_iterable($normalized_3) ? new \Jane\Component\OpenApi3\Tests\Expected\Issue770\Runtime\JsonObject($normalized_3) : $normalized_3;
        }
        if (array_key_exists('ipv6ManagementInterface', get_object_vars($data)) && null !== ($data->ipv6ManagementInterface ?? null)) {
            $normalized_4 = $this->normalizer->normalize($data->ipv6ManagementInterface, 'json', $context);
            $dataArray['ipv6ManagementInterface'] = \is_iterable($normalized_4) ? new \Jane\Component\OpenApi3\Tests\Expected\Issue770\Runtime\JsonObject($normalized_4) : $normalized_4;
        }
        if (array_key_exists('enableAccessAndCoreSeparation', get_object_vars($data)) && null !== ($data->enableAccessAndCoreSeparation ?? null)) {
            $dataArray['enableAccessAndCoreSeparation'] = $data->enableAccessAndCoreSeparation;
        }
        if (array_key_exists('ipv4AccessAndCoreSeparation', get_object_vars($data)) && null !== ($data->ipv4AccessAndCoreSeparation ?? null)) {
            $normalized_5 = $this->normalizer->normalize($data->ipv4AccessAndCoreSeparation, 'json', $context);
            $dataArray['ipv4AccessAndCoreSeparation'] = \is_iterable($normalized_5) ? new \Jane\Component\OpenApi3\Tests\Expected\Issue770\Runtime\JsonObject($normalized_5) : $normalized_5;
        }
        if (array_key_exists('ipv6AccessAndCoreSeparation', get_object_vars($data)) && null !== ($data->ipv6AccessAndCoreSeparation ?? null)) {
            $normalized_6 = $this->normalizer->normalize($data->ipv6AccessAndCoreSeparation, 'json', $context);
            $dataArray['ipv6AccessAndCoreSeparation'] = \is_iterable($normalized_6) ? new \Jane\Component\OpenApi3\Tests\Expected\Issue770\Runtime\JsonObject($normalized_6) : $normalized_6;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Jane\Component\OpenApi3\Tests\Expected\Issue770\Model\SystemModifyControlPlane::class => false];
    }
}