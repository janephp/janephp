<?php

namespace Docker\Api\Normalizer;

use Jane\Component\JsonSchemaRuntime\Reference;
use Docker\Api\Runtime\Normalizer\CheckArray;
use Docker\Api\Runtime\Normalizer\ValidatorTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;
class RegistryServiceConfigNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Docker\Api\Model\RegistryServiceConfig::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Docker\Api\Model\RegistryServiceConfig::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Docker\Api\Model\RegistryServiceConfig();
        if (null === $data || false === \is_array($data)) {
            if (!($context['skip_validation'] ?? false)) {
                $this->validate($data, $this->getValidationConstraint(\Docker\Api\Validator\RegistryServiceConfigConstraint::class, static fn() => new \Docker\Api\Validator\RegistryServiceConfigConstraint()));
            }
            if (null === $data) {
                return null;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Docker\Api\Model\RegistryServiceConfig::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (!($context['skip_validation'] ?? false)) {
            $this->validate($data, $this->getValidationConstraint(\Docker\Api\Validator\RegistryServiceConfigConstraint::class, static fn() => new \Docker\Api\Validator\RegistryServiceConfigConstraint()));
        }
        $ownValidationContext = ['skip_validation' => $context['caller_skip_validation'] ?? $context['skip_validation'] ?? false] + $context;
        if (\array_key_exists('AllowNondistributableArtifactsCIDRs', $data)) {
            $values = [];
            foreach ($data['AllowNondistributableArtifactsCIDRs'] as $value) {
                $values[] = $value;
            }
            $object->allowNondistributableArtifactsCIDRs = $values;
        }
        if (\array_key_exists('AllowNondistributableArtifactsHostnames', $data)) {
            $values_1 = [];
            foreach ($data['AllowNondistributableArtifactsHostnames'] as $value_1) {
                $values_1[] = $value_1;
            }
            $object->allowNondistributableArtifactsHostnames = $values_1;
        }
        if (\array_key_exists('InsecureRegistryCIDRs', $data)) {
            $values_2 = [];
            foreach ($data['InsecureRegistryCIDRs'] as $value_2) {
                $values_2[] = $value_2;
            }
            $object->insecureRegistryCIDRs = $values_2;
        }
        if (\array_key_exists('IndexConfigs', $data)) {
            $values_3 = new \Docker\Api\Runtime\JsonObject();
            foreach ($data['IndexConfigs'] as $key => $value_3) {
                $values_3[$key] = $this->denormalizer->denormalize($value_3, \Docker\Api\Model\IndexInfo::class, 'json', $ownValidationContext);
            }
            $object->indexConfigs = $values_3;
        }
        if (\array_key_exists('Mirrors', $data)) {
            $values_4 = [];
            foreach ($data['Mirrors'] as $value_4) {
                $values_4[] = $value_4;
            }
            $object->mirrors = $values_4;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $ownValidationContext = ['skip_validation' => $context['caller_skip_validation'] ?? $context['skip_validation'] ?? false] + $context;
        if (array_key_exists('allowNondistributableArtifactsCIDRs', get_object_vars($data)) && null !== ($data->allowNondistributableArtifactsCIDRs ?? null)) {
            $values = [];
            foreach ($data->allowNondistributableArtifactsCIDRs as $value) {
                $values[] = $value;
            }
            $dataArray['AllowNondistributableArtifactsCIDRs'] = $values;
        }
        if (array_key_exists('allowNondistributableArtifactsHostnames', get_object_vars($data)) && null !== ($data->allowNondistributableArtifactsHostnames ?? null)) {
            $values_1 = [];
            foreach ($data->allowNondistributableArtifactsHostnames as $value_1) {
                $values_1[] = $value_1;
            }
            $dataArray['AllowNondistributableArtifactsHostnames'] = $values_1;
        }
        if (array_key_exists('insecureRegistryCIDRs', get_object_vars($data)) && null !== ($data->insecureRegistryCIDRs ?? null)) {
            $values_2 = [];
            foreach ($data->insecureRegistryCIDRs as $value_2) {
                $values_2[] = $value_2;
            }
            $dataArray['InsecureRegistryCIDRs'] = $values_2;
        }
        if (array_key_exists('indexConfigs', get_object_vars($data)) && null !== ($data->indexConfigs ?? null)) {
            $values_3 = new \Docker\Api\Runtime\JsonObject();
            foreach ($data->indexConfigs as $key => $value_3) {
                $normalized = $value_3 === null ? null : $this->normalizer->normalize($value_3, 'json', $ownValidationContext);
                $values_3[$key] = \is_iterable($normalized) ? new \Docker\Api\Runtime\JsonObject($normalized) : $normalized;
            }
            $dataArray['IndexConfigs'] = $values_3;
        }
        if (array_key_exists('mirrors', get_object_vars($data)) && null !== ($data->mirrors ?? null)) {
            $values_4 = [];
            foreach ($data->mirrors as $value_4) {
                $values_4[] = $value_4;
            }
            $dataArray['Mirrors'] = $values_4;
        }
        if (!($context['skip_validation'] ?? false)) {
            $this->validate($dataArray, $this->getValidationConstraint(\Docker\Api\Validator\RegistryServiceConfigConstraint::class, static fn() => new \Docker\Api\Validator\RegistryServiceConfigConstraint()));
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Docker\Api\Model\RegistryServiceConfig::class => false];
    }
}