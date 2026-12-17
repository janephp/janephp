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
class PluginConfigNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Docker\Api\Model\PluginConfig::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Docker\Api\Model\PluginConfig::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Docker\Api\Model\PluginConfig();
        if (null === $data || false === \is_array($data)) {
            if (!($context['skip_validation'] ?? false)) {
                $this->validate($data, $this->getValidationConstraint(\Docker\Api\Validator\PluginConfigConstraint::class, static fn() => new \Docker\Api\Validator\PluginConfigConstraint()));
            }
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Docker\Api\Model\PluginConfig::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (!($context['skip_validation'] ?? false)) {
            $this->validate($data, $this->getValidationConstraint(\Docker\Api\Validator\PluginConfigConstraint::class, static fn() => new \Docker\Api\Validator\PluginConfigConstraint()));
        }
        if (\array_key_exists('IpcHost', $data) && \is_int($data['IpcHost'])) {
            $data['IpcHost'] = (bool) $data['IpcHost'];
        }
        if (\array_key_exists('PidHost', $data) && \is_int($data['PidHost'])) {
            $data['PidHost'] = (bool) $data['PidHost'];
        }
        $nestedContext = ['skip_validation' => true] + $context + ['caller_skip_validation' => $context['skip_validation'] ?? false];
        $ownValidationContext = ['skip_validation' => $context['caller_skip_validation'] ?? $context['skip_validation'] ?? false] + $context;
        if (\array_key_exists('DockerVersion', $data)) {
            $object->dockerVersion = $data['DockerVersion'];
        }
        if (\array_key_exists('Description', $data)) {
            $object->description = $data['Description'];
        }
        if (\array_key_exists('Documentation', $data)) {
            $object->documentation = $data['Documentation'];
        }
        if (\array_key_exists('Interface', $data)) {
            $object->interface = $this->denormalizer->denormalize($data['Interface'], \Docker\Api\Model\PluginConfigInterface::class, 'json', $ownValidationContext);
        }
        if (\array_key_exists('Entrypoint', $data)) {
            $values = [];
            foreach ($data['Entrypoint'] as $value) {
                $values[] = $value;
            }
            $object->entrypoint = $values;
        }
        if (\array_key_exists('WorkDir', $data)) {
            $object->workDir = $data['WorkDir'];
        }
        if (\array_key_exists('User', $data)) {
            $object->user = $this->denormalizer->denormalize($data['User'], \Docker\Api\Model\PluginConfigUser::class, 'json', $ownValidationContext);
        }
        if (\array_key_exists('Network', $data)) {
            $object->network = $this->denormalizer->denormalize($data['Network'], \Docker\Api\Model\PluginConfigNetwork::class, 'json', $ownValidationContext);
        }
        if (\array_key_exists('Linux', $data)) {
            $object->linux = $this->denormalizer->denormalize($data['Linux'], \Docker\Api\Model\PluginConfigLinux::class, 'json', $ownValidationContext);
        }
        if (\array_key_exists('PropagatedMount', $data)) {
            $object->propagatedMount = $data['PropagatedMount'];
        }
        if (\array_key_exists('IpcHost', $data)) {
            $object->ipcHost = $data['IpcHost'];
        }
        if (\array_key_exists('PidHost', $data)) {
            $object->pidHost = $data['PidHost'];
        }
        if (\array_key_exists('Mounts', $data)) {
            $values_1 = [];
            foreach ($data['Mounts'] as $value_1) {
                $values_1[] = $this->denormalizer->denormalize($value_1, \Docker\Api\Model\PluginMount::class, 'json', $nestedContext);
            }
            $object->mounts = $values_1;
        }
        if (\array_key_exists('Env', $data)) {
            $values_2 = [];
            foreach ($data['Env'] as $value_2) {
                $values_2[] = $this->denormalizer->denormalize($value_2, \Docker\Api\Model\PluginEnv::class, 'json', $nestedContext);
            }
            $object->env = $values_2;
        }
        if (\array_key_exists('Args', $data)) {
            $object->args = $this->denormalizer->denormalize($data['Args'], \Docker\Api\Model\PluginConfigArgs::class, 'json', $ownValidationContext);
        }
        if (\array_key_exists('rootfs', $data)) {
            $object->rootfs = $this->denormalizer->denormalize($data['rootfs'], \Docker\Api\Model\PluginConfigRootfs::class, 'json', $ownValidationContext);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $nestedContext = ['skip_validation' => true] + $context + ['caller_skip_validation' => $context['skip_validation'] ?? false];
        $ownValidationContext = ['skip_validation' => $context['caller_skip_validation'] ?? $context['skip_validation'] ?? false] + $context;
        if (array_key_exists('dockerVersion', get_object_vars($data)) && null !== ($data->dockerVersion ?? null)) {
            $dataArray['DockerVersion'] = $data->dockerVersion;
        }
        if (!array_key_exists('description', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Docker\Api\Model\PluginConfig::class, 'description');
        }
        $dataArray['Description'] = $data->description;
        if (!array_key_exists('documentation', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Docker\Api\Model\PluginConfig::class, 'documentation');
        }
        $dataArray['Documentation'] = $data->documentation;
        if (!array_key_exists('interface', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Docker\Api\Model\PluginConfig::class, 'interface');
        }
        $normalized = $data->interface === null ? null : $this->normalizer->normalize($data->interface, 'json', $ownValidationContext);
        $dataArray['Interface'] = \is_iterable($normalized) ? new \Docker\Api\Runtime\JsonObject($normalized) : $normalized;
        if (!array_key_exists('entrypoint', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Docker\Api\Model\PluginConfig::class, 'entrypoint');
        }
        $values = null;
        if (null !== $data->entrypoint) {
            $values = [];
            foreach ($data->entrypoint as $value) {
                $values[] = $value;
            }
        }
        $dataArray['Entrypoint'] = $values;
        if (!array_key_exists('workDir', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Docker\Api\Model\PluginConfig::class, 'workDir');
        }
        $dataArray['WorkDir'] = $data->workDir;
        if (array_key_exists('user', get_object_vars($data)) && null !== ($data->user ?? null)) {
            $normalized_1 = $this->normalizer->normalize($data->user, 'json', $ownValidationContext);
            $dataArray['User'] = \is_iterable($normalized_1) ? new \Docker\Api\Runtime\JsonObject($normalized_1) : $normalized_1;
        }
        if (!array_key_exists('network', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Docker\Api\Model\PluginConfig::class, 'network');
        }
        $normalized_2 = $data->network === null ? null : $this->normalizer->normalize($data->network, 'json', $ownValidationContext);
        $dataArray['Network'] = \is_iterable($normalized_2) ? new \Docker\Api\Runtime\JsonObject($normalized_2) : $normalized_2;
        if (!array_key_exists('linux', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Docker\Api\Model\PluginConfig::class, 'linux');
        }
        $normalized_3 = $data->linux === null ? null : $this->normalizer->normalize($data->linux, 'json', $ownValidationContext);
        $dataArray['Linux'] = \is_iterable($normalized_3) ? new \Docker\Api\Runtime\JsonObject($normalized_3) : $normalized_3;
        if (!array_key_exists('propagatedMount', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Docker\Api\Model\PluginConfig::class, 'propagatedMount');
        }
        $dataArray['PropagatedMount'] = $data->propagatedMount;
        if (!array_key_exists('ipcHost', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Docker\Api\Model\PluginConfig::class, 'ipcHost');
        }
        $dataArray['IpcHost'] = $data->ipcHost;
        if (!array_key_exists('pidHost', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Docker\Api\Model\PluginConfig::class, 'pidHost');
        }
        $dataArray['PidHost'] = $data->pidHost;
        if (!array_key_exists('mounts', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Docker\Api\Model\PluginConfig::class, 'mounts');
        }
        $values_1 = null;
        if (null !== $data->mounts) {
            $values_1 = [];
            foreach ($data->mounts as $value_1) {
                $normalized_4 = $value_1 === null ? null : $this->normalizer->normalize($value_1, 'json', $nestedContext);
                $values_1[] = \is_iterable($normalized_4) ? new \Docker\Api\Runtime\JsonObject($normalized_4) : $normalized_4;
            }
        }
        $dataArray['Mounts'] = $values_1;
        if (!array_key_exists('env', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Docker\Api\Model\PluginConfig::class, 'env');
        }
        $values_2 = null;
        if (null !== $data->env) {
            $values_2 = [];
            foreach ($data->env as $value_2) {
                $normalized_5 = $value_2 === null ? null : $this->normalizer->normalize($value_2, 'json', $nestedContext);
                $values_2[] = \is_iterable($normalized_5) ? new \Docker\Api\Runtime\JsonObject($normalized_5) : $normalized_5;
            }
        }
        $dataArray['Env'] = $values_2;
        if (!array_key_exists('args', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Docker\Api\Model\PluginConfig::class, 'args');
        }
        $normalized_6 = $data->args === null ? null : $this->normalizer->normalize($data->args, 'json', $ownValidationContext);
        $dataArray['Args'] = \is_iterable($normalized_6) ? new \Docker\Api\Runtime\JsonObject($normalized_6) : $normalized_6;
        if (array_key_exists('rootfs', get_object_vars($data)) && null !== ($data->rootfs ?? null)) {
            $normalized_7 = $this->normalizer->normalize($data->rootfs, 'json', $ownValidationContext);
            $dataArray['rootfs'] = \is_iterable($normalized_7) ? new \Docker\Api\Runtime\JsonObject($normalized_7) : $normalized_7;
        }
        if (!($context['skip_validation'] ?? false)) {
            $this->validate($dataArray, $this->getValidationConstraint(\Docker\Api\Validator\PluginConfigConstraint::class, static fn() => new \Docker\Api\Validator\PluginConfigConstraint()));
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Docker\Api\Model\PluginConfig::class => false];
    }
}