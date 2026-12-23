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
class SwarmInfoNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Docker\Api\Model\SwarmInfo::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Docker\Api\Model\SwarmInfo::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Docker\Api\Model\SwarmInfo();
        if (null === $data || false === \is_array($data)) {
            if (!($context['skip_validation'] ?? false)) {
                $this->validate($data, $this->getValidationConstraint(\Docker\Api\Validator\SwarmInfoConstraint::class, static fn() => new \Docker\Api\Validator\SwarmInfoConstraint()));
            }
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Docker\Api\Model\SwarmInfo::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (!($context['skip_validation'] ?? false)) {
            $this->validate($data, $this->getValidationConstraint(\Docker\Api\Validator\SwarmInfoConstraint::class, static fn() => new \Docker\Api\Validator\SwarmInfoConstraint()));
        }
        if (\array_key_exists('ControlAvailable', $data) && \is_int($data['ControlAvailable'])) {
            $data['ControlAvailable'] = (bool) $data['ControlAvailable'];
        }
        $nestedContext = ['skip_validation' => true] + $context + ['caller_skip_validation' => $context['skip_validation'] ?? false];
        if (\array_key_exists('NodeID', $data)) {
            $object->nodeID = $data['NodeID'];
        }
        if (\array_key_exists('NodeAddr', $data)) {
            $object->nodeAddr = $data['NodeAddr'];
        }
        if (\array_key_exists('LocalNodeState', $data)) {
            $object->localNodeState = $data['LocalNodeState'];
        }
        if (\array_key_exists('ControlAvailable', $data)) {
            $object->controlAvailable = $data['ControlAvailable'];
        }
        if (\array_key_exists('Error', $data)) {
            $object->error = $data['Error'];
        }
        if (\array_key_exists('RemoteManagers', $data) && $data['RemoteManagers'] !== null) {
            $values = [];
            foreach ($data['RemoteManagers'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \Docker\Api\Model\PeerNode::class, 'json', $nestedContext);
            }
            $object->remoteManagers = $values;
        }
        elseif (\array_key_exists('RemoteManagers', $data)) {
            $object->remoteManagers = null;
        }
        if (\array_key_exists('Nodes', $data) && $data['Nodes'] !== null) {
            $object->nodes = $data['Nodes'];
        }
        elseif (\array_key_exists('Nodes', $data)) {
            $object->nodes = null;
        }
        if (\array_key_exists('Managers', $data) && $data['Managers'] !== null) {
            $object->managers = $data['Managers'];
        }
        elseif (\array_key_exists('Managers', $data)) {
            $object->managers = null;
        }
        if (\array_key_exists('Cluster', $data) && $data['Cluster'] !== null) {
            $object->cluster = $this->denormalizer->denormalize($data['Cluster'], \Docker\Api\Model\ClusterInfo::class, 'json', $nestedContext);
        }
        elseif (\array_key_exists('Cluster', $data)) {
            $object->cluster = null;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $nestedContext = ['skip_validation' => true] + $context + ['caller_skip_validation' => $context['skip_validation'] ?? false];
        if (array_key_exists('nodeID', get_object_vars($data)) && null !== ($data->nodeID ?? null) && $data->nodeID !== '') {
            $dataArray['NodeID'] = $data->nodeID;
        }
        if (array_key_exists('nodeAddr', get_object_vars($data)) && null !== ($data->nodeAddr ?? null) && $data->nodeAddr !== '') {
            $dataArray['NodeAddr'] = $data->nodeAddr;
        }
        if (array_key_exists('localNodeState', get_object_vars($data)) && null !== ($data->localNodeState ?? null) && $data->localNodeState !== '') {
            $dataArray['LocalNodeState'] = $data->localNodeState;
        }
        if (array_key_exists('controlAvailable', get_object_vars($data)) && null !== ($data->controlAvailable ?? null) && $data->controlAvailable !== false) {
            $dataArray['ControlAvailable'] = $data->controlAvailable;
        }
        if (array_key_exists('error', get_object_vars($data)) && null !== ($data->error ?? null) && $data->error !== '') {
            $dataArray['Error'] = $data->error;
        }
        if (array_key_exists('remoteManagers', get_object_vars($data)) && null !== ($data->remoteManagers ?? null)) {
            $values = [];
            foreach ($data->remoteManagers as $value) {
                $normalized = $value === null ? null : $this->normalizer->normalize($value, 'json', $nestedContext);
                $values[] = \is_iterable($normalized) ? new \Docker\Api\Runtime\JsonObject($normalized) : $normalized;
            }
            $dataArray['RemoteManagers'] = $values;
        }
        if (array_key_exists('nodes', get_object_vars($data)) && null !== ($data->nodes ?? null)) {
            $dataArray['Nodes'] = $data->nodes;
        }
        if (array_key_exists('managers', get_object_vars($data)) && null !== ($data->managers ?? null)) {
            $dataArray['Managers'] = $data->managers;
        }
        if (array_key_exists('cluster', get_object_vars($data)) && null !== ($data->cluster ?? null)) {
            $normalized_1 = $this->normalizer->normalize($data->cluster, 'json', $nestedContext);
            $dataArray['Cluster'] = \is_iterable($normalized_1) ? new \Docker\Api\Runtime\JsonObject($normalized_1) : $normalized_1;
        }
        if (!($context['skip_validation'] ?? false)) {
            $this->validate($dataArray, $this->getValidationConstraint(\Docker\Api\Validator\SwarmInfoConstraint::class, static fn() => new \Docker\Api\Validator\SwarmInfoConstraint()));
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Docker\Api\Model\SwarmInfo::class => false];
    }
}