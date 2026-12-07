<?php

namespace Jane\Generated\DigitalOcean\Normalizer;

use Jane\Component\JsonSchemaRuntime\Reference;
use Jane\Generated\DigitalOcean\Runtime\Normalizer\CheckArray;
use Jane\Generated\DigitalOcean\Runtime\Normalizer\ValidatorTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;
class ClusterReadNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Jane\Generated\DigitalOcean\Model\ClusterRead::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Jane\Generated\DigitalOcean\Model\ClusterRead::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Jane\Generated\DigitalOcean\Model\ClusterRead();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Jane\Generated\DigitalOcean\Model\ClusterRead::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('auto_upgrade', $data) && \is_int($data['auto_upgrade'])) {
            $data['auto_upgrade'] = (bool) $data['auto_upgrade'];
        }
        if (\array_key_exists('surge_upgrade', $data) && \is_int($data['surge_upgrade'])) {
            $data['surge_upgrade'] = (bool) $data['surge_upgrade'];
        }
        if (\array_key_exists('ha', $data) && \is_int($data['ha'])) {
            $data['ha'] = (bool) $data['ha'];
        }
        if (\array_key_exists('registry_enabled', $data) && \is_int($data['registry_enabled'])) {
            $data['registry_enabled'] = (bool) $data['registry_enabled'];
        }
        if (\array_key_exists('id', $data)) {
            $object->id = $data['id'];
            unset($data['id']);
        }
        if (\array_key_exists('name', $data)) {
            $object->name = $data['name'];
            unset($data['name']);
        }
        if (\array_key_exists('region', $data)) {
            $object->region = $data['region'];
            unset($data['region']);
        }
        if (\array_key_exists('version', $data)) {
            $object->version = $data['version'];
            unset($data['version']);
        }
        if (\array_key_exists('cluster_subnet', $data)) {
            $object->clusterSubnet = $data['cluster_subnet'];
            unset($data['cluster_subnet']);
        }
        if (\array_key_exists('service_subnet', $data)) {
            $object->serviceSubnet = $data['service_subnet'];
            unset($data['service_subnet']);
        }
        if (\array_key_exists('vpc_uuid', $data)) {
            $object->vpcUuid = $data['vpc_uuid'];
            unset($data['vpc_uuid']);
        }
        if (\array_key_exists('ipv4', $data)) {
            $object->ipv4 = $data['ipv4'];
            unset($data['ipv4']);
        }
        if (\array_key_exists('endpoint', $data)) {
            $object->endpoint = $data['endpoint'];
            unset($data['endpoint']);
        }
        if (\array_key_exists('tags', $data)) {
            $values = [];
            foreach ($data['tags'] as $value) {
                $values[] = $value;
            }
            $object->tags = $values;
            unset($data['tags']);
        }
        if (\array_key_exists('node_pools', $data)) {
            $values_1 = [];
            foreach ($data['node_pools'] as $value_1) {
                $values_2 = new \Jane\Generated\DigitalOcean\Runtime\JsonObject();
                foreach ($value_1 as $key => $value_2) {
                    $values_2[$key] = $value_2;
                }
                $values_1[] = $values_2;
            }
            $object->nodePools = $values_1;
            unset($data['node_pools']);
        }
        if (\array_key_exists('maintenance_policy', $data) && $data['maintenance_policy'] !== null) {
            $object->maintenancePolicy = $this->denormalizer->denormalize($data['maintenance_policy'], \Jane\Generated\DigitalOcean\Model\MaintenancePolicy::class, 'json', $context);
            unset($data['maintenance_policy']);
        }
        elseif (\array_key_exists('maintenance_policy', $data)) {
            $object->maintenancePolicy = null;
            unset($data['maintenance_policy']);
        }
        if (\array_key_exists('auto_upgrade', $data)) {
            $object->autoUpgrade = $data['auto_upgrade'];
            unset($data['auto_upgrade']);
        }
        if (\array_key_exists('status', $data)) {
            $object->status = $this->denormalizer->denormalize($data['status'], \Jane\Generated\DigitalOcean\Model\ClusterReadStatus::class, 'json', $context);
            unset($data['status']);
        }
        if (\array_key_exists('created_at', $data)) {
            $date = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['created_at']);
            if (false === $date) {
                if (is_string($data['created_at']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['created_at'])) {
                    try {
                        $date = new \DateTime($data['created_at']);
                    } catch (\Exception) {
                        throw new \Jane\Generated\DigitalOcean\Runtime\Normalizer\InvalidDateException($data['created_at'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Jane\Generated\DigitalOcean\Runtime\Normalizer\InvalidDateException($data['created_at'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->createdAt = $date;
            unset($data['created_at']);
        }
        if (\array_key_exists('updated_at', $data)) {
            $date_1 = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['updated_at']);
            if (false === $date_1) {
                if (is_string($data['updated_at']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['updated_at'])) {
                    try {
                        $date_1 = new \DateTime($data['updated_at']);
                    } catch (\Exception) {
                        throw new \Jane\Generated\DigitalOcean\Runtime\Normalizer\InvalidDateException($data['updated_at'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Jane\Generated\DigitalOcean\Runtime\Normalizer\InvalidDateException($data['updated_at'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->updatedAt = $date_1;
            unset($data['updated_at']);
        }
        if (\array_key_exists('surge_upgrade', $data)) {
            $object->surgeUpgrade = $data['surge_upgrade'];
            unset($data['surge_upgrade']);
        }
        if (\array_key_exists('ha', $data)) {
            $object->ha = $data['ha'];
            unset($data['ha']);
        }
        if (\array_key_exists('registry_enabled', $data)) {
            $object->registryEnabled = $data['registry_enabled'];
            unset($data['registry_enabled']);
        }
        if (\array_key_exists('registries', $data) && $data['registries'] !== null) {
            $values_3 = [];
            foreach ($data['registries'] as $value_3) {
                $values_3[] = $value_3;
            }
            $object->registries = $values_3;
            unset($data['registries']);
        }
        elseif (\array_key_exists('registries', $data)) {
            $object->registries = null;
            unset($data['registries']);
        }
        if (\array_key_exists('control_plane_firewall', $data) && $data['control_plane_firewall'] !== null) {
            $object->controlPlaneFirewall = $this->denormalizer->denormalize($data['control_plane_firewall'], \Jane\Generated\DigitalOcean\Model\ControlPlaneFirewall::class, 'json', $context);
            unset($data['control_plane_firewall']);
        }
        elseif (\array_key_exists('control_plane_firewall', $data)) {
            $object->controlPlaneFirewall = null;
            unset($data['control_plane_firewall']);
        }
        if (\array_key_exists('cluster_autoscaler_configuration', $data) && $data['cluster_autoscaler_configuration'] !== null) {
            $object->clusterAutoscalerConfiguration = $this->denormalizer->denormalize($data['cluster_autoscaler_configuration'], \Jane\Generated\DigitalOcean\Model\ClusterAutoscalerConfiguration::class, 'json', $context);
            unset($data['cluster_autoscaler_configuration']);
        }
        elseif (\array_key_exists('cluster_autoscaler_configuration', $data)) {
            $object->clusterAutoscalerConfiguration = null;
            unset($data['cluster_autoscaler_configuration']);
        }
        if (\array_key_exists('routing_agent', $data) && $data['routing_agent'] !== null) {
            $object->routingAgent = $this->denormalizer->denormalize($data['routing_agent'], \Jane\Generated\DigitalOcean\Model\RoutingAgent::class, 'json', $context);
            unset($data['routing_agent']);
        }
        elseif (\array_key_exists('routing_agent', $data)) {
            $object->routingAgent = null;
            unset($data['routing_agent']);
        }
        if (\array_key_exists('amd_gpu_device_plugin', $data) && $data['amd_gpu_device_plugin'] !== null) {
            $object->amdGpuDevicePlugin = $this->denormalizer->denormalize($data['amd_gpu_device_plugin'], \Jane\Generated\DigitalOcean\Model\AmdGpuDevicePlugin::class, 'json', $context);
            unset($data['amd_gpu_device_plugin']);
        }
        elseif (\array_key_exists('amd_gpu_device_plugin', $data)) {
            $object->amdGpuDevicePlugin = null;
            unset($data['amd_gpu_device_plugin']);
        }
        if (\array_key_exists('amd_gpu_device_metrics_exporter_plugin', $data) && $data['amd_gpu_device_metrics_exporter_plugin'] !== null) {
            $object->amdGpuDeviceMetricsExporterPlugin = $this->denormalizer->denormalize($data['amd_gpu_device_metrics_exporter_plugin'], \Jane\Generated\DigitalOcean\Model\AmdGpuDeviceMetricsExporterPlugin::class, 'json', $context);
            unset($data['amd_gpu_device_metrics_exporter_plugin']);
        }
        elseif (\array_key_exists('amd_gpu_device_metrics_exporter_plugin', $data)) {
            $object->amdGpuDeviceMetricsExporterPlugin = null;
            unset($data['amd_gpu_device_metrics_exporter_plugin']);
        }
        if (\array_key_exists('nvidia_gpu_device_plugin', $data) && $data['nvidia_gpu_device_plugin'] !== null) {
            $object->nvidiaGpuDevicePlugin = $this->denormalizer->denormalize($data['nvidia_gpu_device_plugin'], \Jane\Generated\DigitalOcean\Model\NvidiaGpuDevicePlugin::class, 'json', $context);
            unset($data['nvidia_gpu_device_plugin']);
        }
        elseif (\array_key_exists('nvidia_gpu_device_plugin', $data)) {
            $object->nvidiaGpuDevicePlugin = null;
            unset($data['nvidia_gpu_device_plugin']);
        }
        if (\array_key_exists('rdma_shared_dev_plugin', $data) && $data['rdma_shared_dev_plugin'] !== null) {
            $object->rdmaSharedDevPlugin = $this->denormalizer->denormalize($data['rdma_shared_dev_plugin'], \Jane\Generated\DigitalOcean\Model\RdmaSharedDevPlugin::class, 'json', $context);
            unset($data['rdma_shared_dev_plugin']);
        }
        elseif (\array_key_exists('rdma_shared_dev_plugin', $data)) {
            $object->rdmaSharedDevPlugin = null;
            unset($data['rdma_shared_dev_plugin']);
        }
        foreach ($data as $key_1 => $value_4) {
            if (preg_match('/.*/', (string) $key_1)) {
                $object[$key_1] = $value_4;
            }
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (!array_key_exists('name', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Jane\Generated\DigitalOcean\Model\ClusterRead::class, 'name');
        }
        $dataArray['name'] = $data->name;
        if (!array_key_exists('region', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Jane\Generated\DigitalOcean\Model\ClusterRead::class, 'region');
        }
        $dataArray['region'] = $data->region;
        if (!array_key_exists('version', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Jane\Generated\DigitalOcean\Model\ClusterRead::class, 'version');
        }
        $dataArray['version'] = $data->version;
        if (array_key_exists('clusterSubnet', get_object_vars($data)) && null !== ($data->clusterSubnet ?? null)) {
            $dataArray['cluster_subnet'] = $data->clusterSubnet;
        }
        if (array_key_exists('serviceSubnet', get_object_vars($data)) && null !== ($data->serviceSubnet ?? null)) {
            $dataArray['service_subnet'] = $data->serviceSubnet;
        }
        if (array_key_exists('vpcUuid', get_object_vars($data)) && null !== ($data->vpcUuid ?? null)) {
            $dataArray['vpc_uuid'] = $data->vpcUuid;
        }
        if (array_key_exists('tags', get_object_vars($data)) && null !== ($data->tags ?? null)) {
            $values = [];
            foreach ($data->tags as $value) {
                $values[] = $value;
            }
            $dataArray['tags'] = $values;
        }
        if (!array_key_exists('nodePools', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Jane\Generated\DigitalOcean\Model\ClusterRead::class, 'nodePools');
        }
        $values_1 = null;
        if (null !== $data->nodePools) {
            $values_1 = [];
            foreach ($data->nodePools as $value_1) {
                $values_2 = null;
                if (null !== $value_1) {
                    $values_2 = new \Jane\Generated\DigitalOcean\Runtime\JsonObject();
                    foreach ($value_1 as $key => $value_2) {
                        $values_2[$key] = $value_2;
                    }
                }
                $values_1[] = $values_2;
            }
        }
        $dataArray['node_pools'] = $values_1;
        if (array_key_exists('maintenancePolicy', get_object_vars($data)) && null !== ($data->maintenancePolicy ?? null)) {
            $normalized = $this->normalizer->normalize($data->maintenancePolicy, 'json', $context);
            $dataArray['maintenance_policy'] = \is_iterable($normalized) ? new \Jane\Generated\DigitalOcean\Runtime\JsonObject($normalized) : $normalized;
        }
        if (array_key_exists('autoUpgrade', get_object_vars($data)) && null !== ($data->autoUpgrade ?? null) && $data->autoUpgrade !== false) {
            $dataArray['auto_upgrade'] = $data->autoUpgrade;
        }
        if (array_key_exists('surgeUpgrade', get_object_vars($data)) && null !== ($data->surgeUpgrade ?? null) && $data->surgeUpgrade !== false) {
            $dataArray['surge_upgrade'] = $data->surgeUpgrade;
        }
        if (array_key_exists('ha', get_object_vars($data)) && null !== ($data->ha ?? null) && $data->ha !== false) {
            $dataArray['ha'] = $data->ha;
        }
        if (array_key_exists('registries', get_object_vars($data)) && null !== ($data->registries ?? null)) {
            $values_3 = [];
            foreach ($data->registries as $value_3) {
                $values_3[] = $value_3;
            }
            $dataArray['registries'] = $values_3;
        }
        if (array_key_exists('controlPlaneFirewall', get_object_vars($data)) && null !== ($data->controlPlaneFirewall ?? null)) {
            $normalized_1 = $this->normalizer->normalize($data->controlPlaneFirewall, 'json', $context);
            $dataArray['control_plane_firewall'] = \is_iterable($normalized_1) ? new \Jane\Generated\DigitalOcean\Runtime\JsonObject($normalized_1) : $normalized_1;
        }
        if (array_key_exists('clusterAutoscalerConfiguration', get_object_vars($data)) && null !== ($data->clusterAutoscalerConfiguration ?? null)) {
            $normalized_2 = $this->normalizer->normalize($data->clusterAutoscalerConfiguration, 'json', $context);
            $dataArray['cluster_autoscaler_configuration'] = \is_iterable($normalized_2) ? new \Jane\Generated\DigitalOcean\Runtime\JsonObject($normalized_2) : $normalized_2;
        }
        if (array_key_exists('routingAgent', get_object_vars($data)) && null !== ($data->routingAgent ?? null)) {
            $normalized_3 = $this->normalizer->normalize($data->routingAgent, 'json', $context);
            $dataArray['routing_agent'] = \is_iterable($normalized_3) ? new \Jane\Generated\DigitalOcean\Runtime\JsonObject($normalized_3) : $normalized_3;
        }
        if (array_key_exists('amdGpuDevicePlugin', get_object_vars($data)) && null !== ($data->amdGpuDevicePlugin ?? null)) {
            $normalized_4 = $this->normalizer->normalize($data->amdGpuDevicePlugin, 'json', $context);
            $dataArray['amd_gpu_device_plugin'] = \is_iterable($normalized_4) ? new \Jane\Generated\DigitalOcean\Runtime\JsonObject($normalized_4) : $normalized_4;
        }
        if (array_key_exists('amdGpuDeviceMetricsExporterPlugin', get_object_vars($data)) && null !== ($data->amdGpuDeviceMetricsExporterPlugin ?? null)) {
            $normalized_5 = $this->normalizer->normalize($data->amdGpuDeviceMetricsExporterPlugin, 'json', $context);
            $dataArray['amd_gpu_device_metrics_exporter_plugin'] = \is_iterable($normalized_5) ? new \Jane\Generated\DigitalOcean\Runtime\JsonObject($normalized_5) : $normalized_5;
        }
        if (array_key_exists('nvidiaGpuDevicePlugin', get_object_vars($data)) && null !== ($data->nvidiaGpuDevicePlugin ?? null)) {
            $normalized_6 = $this->normalizer->normalize($data->nvidiaGpuDevicePlugin, 'json', $context);
            $dataArray['nvidia_gpu_device_plugin'] = \is_iterable($normalized_6) ? new \Jane\Generated\DigitalOcean\Runtime\JsonObject($normalized_6) : $normalized_6;
        }
        if (array_key_exists('rdmaSharedDevPlugin', get_object_vars($data)) && null !== ($data->rdmaSharedDevPlugin ?? null)) {
            $normalized_7 = $this->normalizer->normalize($data->rdmaSharedDevPlugin, 'json', $context);
            $dataArray['rdma_shared_dev_plugin'] = \is_iterable($normalized_7) ? new \Jane\Generated\DigitalOcean\Runtime\JsonObject($normalized_7) : $normalized_7;
        }
        foreach ($data->additionalPropertyEntries() as $key_1 => $value_4) {
            if (preg_match('/.*/', (string) $key_1)) {
                $dataArray[$key_1] = $value_4;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Jane\Generated\DigitalOcean\Model\ClusterRead::class => false];
    }
}