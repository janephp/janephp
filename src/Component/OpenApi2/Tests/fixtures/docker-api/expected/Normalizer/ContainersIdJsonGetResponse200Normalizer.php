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
class ContainersIdJsonGetResponse200Normalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Docker\Api\Model\ContainersIdJsonGetResponse200::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Docker\Api\Model\ContainersIdJsonGetResponse200::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Docker\Api\Model\ContainersIdJsonGetResponse200();
        if (null === $data || false === \is_array($data)) {
            if (!($context['skip_validation'] ?? false)) {
                $this->validate($data, $this->getValidationConstraint(\Docker\Api\Validator\ContainersIdJsonGetResponse200Constraint::class, static fn() => new \Docker\Api\Validator\ContainersIdJsonGetResponse200Constraint()));
            }
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Docker\Api\Model\ContainersIdJsonGetResponse200::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (!($context['skip_validation'] ?? false)) {
            $this->validate($data, $this->getValidationConstraint(\Docker\Api\Validator\ContainersIdJsonGetResponse200Constraint::class, static fn() => new \Docker\Api\Validator\ContainersIdJsonGetResponse200Constraint()));
        }
        $nestedContext = ['skip_validation' => true] + $context + ['caller_skip_validation' => $context['skip_validation'] ?? false];
        $ownValidationContext = ['skip_validation' => $context['caller_skip_validation'] ?? $context['skip_validation'] ?? false] + $context;
        if (\array_key_exists('Id', $data)) {
            $object->id = $data['Id'];
        }
        if (\array_key_exists('Created', $data)) {
            $object->created = $data['Created'];
        }
        if (\array_key_exists('Path', $data)) {
            $object->path = $data['Path'];
        }
        if (\array_key_exists('Args', $data)) {
            $values = [];
            foreach ($data['Args'] as $value) {
                $values[] = $value;
            }
            $object->args = $values;
        }
        if (\array_key_exists('State', $data)) {
            $object->state = $this->denormalizer->denormalize($data['State'], \Docker\Api\Model\ContainerState::class, 'json', $nestedContext);
        }
        if (\array_key_exists('Image', $data)) {
            $object->image = $data['Image'];
        }
        if (\array_key_exists('ResolvConfPath', $data)) {
            $object->resolvConfPath = $data['ResolvConfPath'];
        }
        if (\array_key_exists('HostnamePath', $data)) {
            $object->hostnamePath = $data['HostnamePath'];
        }
        if (\array_key_exists('HostsPath', $data)) {
            $object->hostsPath = $data['HostsPath'];
        }
        if (\array_key_exists('LogPath', $data)) {
            $object->logPath = $data['LogPath'];
        }
        if (\array_key_exists('Name', $data)) {
            $object->name = $data['Name'];
        }
        if (\array_key_exists('RestartCount', $data)) {
            $object->restartCount = $data['RestartCount'];
        }
        if (\array_key_exists('Driver', $data)) {
            $object->driver = $data['Driver'];
        }
        if (\array_key_exists('Platform', $data)) {
            $object->platform = $data['Platform'];
        }
        if (\array_key_exists('MountLabel', $data)) {
            $object->mountLabel = $data['MountLabel'];
        }
        if (\array_key_exists('ProcessLabel', $data)) {
            $object->processLabel = $data['ProcessLabel'];
        }
        if (\array_key_exists('AppArmorProfile', $data)) {
            $object->appArmorProfile = $data['AppArmorProfile'];
        }
        if (\array_key_exists('ExecIDs', $data) && $data['ExecIDs'] !== null) {
            $values_1 = [];
            foreach ($data['ExecIDs'] as $value_1) {
                $values_1[] = $value_1;
            }
            $object->execIDs = $values_1;
        }
        elseif (\array_key_exists('ExecIDs', $data)) {
            $object->execIDs = null;
        }
        if (\array_key_exists('HostConfig', $data)) {
            $object->hostConfig = $this->denormalizer->denormalize($data['HostConfig'], \Docker\Api\Model\HostConfig::class, 'json', $ownValidationContext);
        }
        if (\array_key_exists('GraphDriver', $data)) {
            $object->graphDriver = $this->denormalizer->denormalize($data['GraphDriver'], \Docker\Api\Model\GraphDriverData::class, 'json', $nestedContext);
        }
        if (\array_key_exists('SizeRw', $data)) {
            $object->sizeRw = $data['SizeRw'];
        }
        if (\array_key_exists('SizeRootFs', $data)) {
            $object->sizeRootFs = $data['SizeRootFs'];
        }
        if (\array_key_exists('Mounts', $data)) {
            $values_2 = [];
            foreach ($data['Mounts'] as $value_2) {
                $values_2[] = $this->denormalizer->denormalize($value_2, \Docker\Api\Model\MountPoint::class, 'json', $nestedContext);
            }
            $object->mounts = $values_2;
        }
        if (\array_key_exists('Config', $data)) {
            $object->config = $this->denormalizer->denormalize($data['Config'], \Docker\Api\Model\ContainerConfig::class, 'json', $nestedContext);
        }
        if (\array_key_exists('NetworkSettings', $data)) {
            $object->networkSettings = $this->denormalizer->denormalize($data['NetworkSettings'], \Docker\Api\Model\NetworkSettings::class, 'json', $nestedContext);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $nestedContext = ['skip_validation' => true] + $context + ['caller_skip_validation' => $context['skip_validation'] ?? false];
        $ownValidationContext = ['skip_validation' => $context['caller_skip_validation'] ?? $context['skip_validation'] ?? false] + $context;
        if (array_key_exists('id', get_object_vars($data)) && null !== ($data->id ?? null)) {
            $dataArray['Id'] = $data->id;
        }
        if (array_key_exists('created', get_object_vars($data)) && null !== ($data->created ?? null)) {
            $dataArray['Created'] = $data->created;
        }
        if (array_key_exists('path', get_object_vars($data)) && null !== ($data->path ?? null)) {
            $dataArray['Path'] = $data->path;
        }
        if (array_key_exists('args', get_object_vars($data)) && null !== ($data->args ?? null)) {
            $values = [];
            foreach ($data->args as $value) {
                $values[] = $value;
            }
            $dataArray['Args'] = $values;
        }
        if (array_key_exists('state', get_object_vars($data)) && null !== ($data->state ?? null)) {
            $normalized = $this->normalizer->normalize($data->state, 'json', $nestedContext);
            $dataArray['State'] = \is_iterable($normalized) ? new \Docker\Api\Runtime\JsonObject($normalized) : $normalized;
        }
        if (array_key_exists('image', get_object_vars($data)) && null !== ($data->image ?? null)) {
            $dataArray['Image'] = $data->image;
        }
        if (array_key_exists('resolvConfPath', get_object_vars($data)) && null !== ($data->resolvConfPath ?? null)) {
            $dataArray['ResolvConfPath'] = $data->resolvConfPath;
        }
        if (array_key_exists('hostnamePath', get_object_vars($data)) && null !== ($data->hostnamePath ?? null)) {
            $dataArray['HostnamePath'] = $data->hostnamePath;
        }
        if (array_key_exists('hostsPath', get_object_vars($data)) && null !== ($data->hostsPath ?? null)) {
            $dataArray['HostsPath'] = $data->hostsPath;
        }
        if (array_key_exists('logPath', get_object_vars($data)) && null !== ($data->logPath ?? null)) {
            $dataArray['LogPath'] = $data->logPath;
        }
        if (array_key_exists('name', get_object_vars($data)) && null !== ($data->name ?? null)) {
            $dataArray['Name'] = $data->name;
        }
        if (array_key_exists('restartCount', get_object_vars($data)) && null !== ($data->restartCount ?? null)) {
            $dataArray['RestartCount'] = $data->restartCount;
        }
        if (array_key_exists('driver', get_object_vars($data)) && null !== ($data->driver ?? null)) {
            $dataArray['Driver'] = $data->driver;
        }
        if (array_key_exists('platform', get_object_vars($data)) && null !== ($data->platform ?? null)) {
            $dataArray['Platform'] = $data->platform;
        }
        if (array_key_exists('mountLabel', get_object_vars($data)) && null !== ($data->mountLabel ?? null)) {
            $dataArray['MountLabel'] = $data->mountLabel;
        }
        if (array_key_exists('processLabel', get_object_vars($data)) && null !== ($data->processLabel ?? null)) {
            $dataArray['ProcessLabel'] = $data->processLabel;
        }
        if (array_key_exists('appArmorProfile', get_object_vars($data)) && null !== ($data->appArmorProfile ?? null)) {
            $dataArray['AppArmorProfile'] = $data->appArmorProfile;
        }
        if (array_key_exists('execIDs', get_object_vars($data)) && null !== ($data->execIDs ?? null)) {
            $values_1 = [];
            foreach ($data->execIDs as $value_1) {
                $values_1[] = $value_1;
            }
            $dataArray['ExecIDs'] = $values_1;
        }
        if (array_key_exists('hostConfig', get_object_vars($data)) && null !== ($data->hostConfig ?? null)) {
            $normalized_1 = $this->normalizer->normalize($data->hostConfig, 'json', $ownValidationContext);
            $dataArray['HostConfig'] = \is_iterable($normalized_1) ? new \Docker\Api\Runtime\JsonObject($normalized_1) : $normalized_1;
        }
        if (array_key_exists('graphDriver', get_object_vars($data)) && null !== ($data->graphDriver ?? null)) {
            $normalized_2 = $this->normalizer->normalize($data->graphDriver, 'json', $nestedContext);
            $dataArray['GraphDriver'] = \is_iterable($normalized_2) ? new \Docker\Api\Runtime\JsonObject($normalized_2) : $normalized_2;
        }
        if (array_key_exists('sizeRw', get_object_vars($data)) && null !== ($data->sizeRw ?? null)) {
            $dataArray['SizeRw'] = $data->sizeRw;
        }
        if (array_key_exists('sizeRootFs', get_object_vars($data)) && null !== ($data->sizeRootFs ?? null)) {
            $dataArray['SizeRootFs'] = $data->sizeRootFs;
        }
        if (array_key_exists('mounts', get_object_vars($data)) && null !== ($data->mounts ?? null)) {
            $values_2 = [];
            foreach ($data->mounts as $value_2) {
                $normalized_3 = $value_2 === null ? null : $this->normalizer->normalize($value_2, 'json', $nestedContext);
                $values_2[] = \is_iterable($normalized_3) ? new \Docker\Api\Runtime\JsonObject($normalized_3) : $normalized_3;
            }
            $dataArray['Mounts'] = $values_2;
        }
        if (array_key_exists('config', get_object_vars($data)) && null !== ($data->config ?? null)) {
            $normalized_4 = $this->normalizer->normalize($data->config, 'json', $nestedContext);
            $dataArray['Config'] = \is_iterable($normalized_4) ? new \Docker\Api\Runtime\JsonObject($normalized_4) : $normalized_4;
        }
        if (array_key_exists('networkSettings', get_object_vars($data)) && null !== ($data->networkSettings ?? null)) {
            $normalized_5 = $this->normalizer->normalize($data->networkSettings, 'json', $nestedContext);
            $dataArray['NetworkSettings'] = \is_iterable($normalized_5) ? new \Docker\Api\Runtime\JsonObject($normalized_5) : $normalized_5;
        }
        if (!($context['skip_validation'] ?? false)) {
            $this->validate($dataArray, $this->getValidationConstraint(\Docker\Api\Validator\ContainersIdJsonGetResponse200Constraint::class, static fn() => new \Docker\Api\Validator\ContainersIdJsonGetResponse200Constraint()));
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Docker\Api\Model\ContainersIdJsonGetResponse200::class => false];
    }
}