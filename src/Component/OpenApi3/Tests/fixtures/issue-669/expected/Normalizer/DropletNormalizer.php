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
class DropletNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Jane\Generated\DigitalOcean\Model\Droplet::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Jane\Generated\DigitalOcean\Model\Droplet::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Jane\Generated\DigitalOcean\Model\Droplet();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Jane\Generated\DigitalOcean\Model\Droplet::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('locked', $data) && \is_int($data['locked'])) {
            $data['locked'] = (bool) $data['locked'];
        }
        if (\array_key_exists('id', $data)) {
            $object->id = $data['id'];
            unset($data['id']);
        }
        if (\array_key_exists('name', $data)) {
            $object->name = $data['name'];
            unset($data['name']);
        }
        if (\array_key_exists('memory', $data)) {
            $object->memory = $data['memory'];
            unset($data['memory']);
        }
        if (\array_key_exists('vcpus', $data)) {
            $object->vcpus = $data['vcpus'];
            unset($data['vcpus']);
        }
        if (\array_key_exists('disk', $data)) {
            $object->disk = $data['disk'];
            unset($data['disk']);
        }
        if (\array_key_exists('disk_info', $data)) {
            $values = [];
            foreach ($data['disk_info'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \Jane\Generated\DigitalOcean\Model\DiskInfo::class, 'json', $context);
            }
            $object->diskInfo = $values;
            unset($data['disk_info']);
        }
        if (\array_key_exists('locked', $data)) {
            $object->locked = $data['locked'];
            unset($data['locked']);
        }
        if (\array_key_exists('status', $data)) {
            $object->status = $data['status'];
            unset($data['status']);
        }
        if (\array_key_exists('kernel', $data) && $data['kernel'] !== null) {
            $object->kernel = $this->denormalizer->denormalize($data['kernel'], \Jane\Generated\DigitalOcean\Model\Kernel::class, 'json', $context);
            unset($data['kernel']);
        }
        elseif (\array_key_exists('kernel', $data)) {
            $object->kernel = null;
            unset($data['kernel']);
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
        if (\array_key_exists('features', $data)) {
            $values_1 = [];
            foreach ($data['features'] as $value_1) {
                $values_1[] = $value_1;
            }
            $object->features = $values_1;
            unset($data['features']);
        }
        if (\array_key_exists('backup_ids', $data)) {
            $values_2 = [];
            foreach ($data['backup_ids'] as $value_2) {
                $values_2[] = $value_2;
            }
            $object->backupIds = $values_2;
            unset($data['backup_ids']);
        }
        if (\array_key_exists('next_backup_window', $data)) {
            $object->nextBackupWindow = $this->denormalizer->denormalize($data['next_backup_window'], \Jane\Generated\DigitalOcean\Model\DropletNextBackupWindow::class, 'json', $context);
            unset($data['next_backup_window']);
        }
        if (\array_key_exists('snapshot_ids', $data)) {
            $values_3 = [];
            foreach ($data['snapshot_ids'] as $value_3) {
                $values_3[] = $value_3;
            }
            $object->snapshotIds = $values_3;
            unset($data['snapshot_ids']);
        }
        if (\array_key_exists('image', $data)) {
            $object->image = $this->denormalizer->denormalize($data['image'], \Jane\Generated\DigitalOcean\Model\DropletImage::class, 'json', $context);
            unset($data['image']);
        }
        if (\array_key_exists('volume_ids', $data)) {
            $values_4 = [];
            foreach ($data['volume_ids'] as $value_4) {
                $values_4[] = $value_4;
            }
            $object->volumeIds = $values_4;
            unset($data['volume_ids']);
        }
        if (\array_key_exists('size', $data)) {
            $object->size = $this->denormalizer->denormalize($data['size'], \Jane\Generated\DigitalOcean\Model\Size::class, 'json', $context);
            unset($data['size']);
        }
        if (\array_key_exists('size_slug', $data)) {
            $object->sizeSlug = $data['size_slug'];
            unset($data['size_slug']);
        }
        if (\array_key_exists('networks', $data)) {
            $object->networks = $this->denormalizer->denormalize($data['networks'], \Jane\Generated\DigitalOcean\Model\DropletNetworks::class, 'json', $context);
            unset($data['networks']);
        }
        if (\array_key_exists('region', $data)) {
            $object->region = $this->denormalizer->denormalize($data['region'], \Jane\Generated\DigitalOcean\Model\Region::class, 'json', $context);
            unset($data['region']);
        }
        if (\array_key_exists('tags', $data)) {
            $values_5 = [];
            foreach ($data['tags'] as $value_5) {
                $values_5[] = $value_5;
            }
            $object->tags = $values_5;
            unset($data['tags']);
        }
        if (\array_key_exists('vpc_uuid', $data)) {
            $object->vpcUuid = $data['vpc_uuid'];
            unset($data['vpc_uuid']);
        }
        if (\array_key_exists('gpu_info', $data)) {
            $object->gpuInfo = $this->denormalizer->denormalize($data['gpu_info'], \Jane\Generated\DigitalOcean\Model\GpuInfo::class, 'json', $context);
            unset($data['gpu_info']);
        }
        foreach ($data as $key => $value_6) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value_6;
            }
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (!array_key_exists('id', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Jane\Generated\DigitalOcean\Model\Droplet::class, 'id');
        }
        $dataArray['id'] = $data->id;
        if (!array_key_exists('name', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Jane\Generated\DigitalOcean\Model\Droplet::class, 'name');
        }
        $dataArray['name'] = $data->name;
        if (!array_key_exists('memory', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Jane\Generated\DigitalOcean\Model\Droplet::class, 'memory');
        }
        $dataArray['memory'] = $data->memory;
        if (!array_key_exists('vcpus', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Jane\Generated\DigitalOcean\Model\Droplet::class, 'vcpus');
        }
        $dataArray['vcpus'] = $data->vcpus;
        if (!array_key_exists('disk', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Jane\Generated\DigitalOcean\Model\Droplet::class, 'disk');
        }
        $dataArray['disk'] = $data->disk;
        if (array_key_exists('diskInfo', get_object_vars($data)) && null !== ($data->diskInfo ?? null)) {
            $values = [];
            foreach ($data->diskInfo as $value) {
                $normalized = $value === null ? null : $this->normalizer->normalize($value, 'json', $context);
                $values[] = \is_iterable($normalized) ? new \Jane\Generated\DigitalOcean\Runtime\JsonObject($normalized) : $normalized;
            }
            $dataArray['disk_info'] = $values;
        }
        if (!array_key_exists('locked', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Jane\Generated\DigitalOcean\Model\Droplet::class, 'locked');
        }
        $dataArray['locked'] = $data->locked;
        if (!array_key_exists('status', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Jane\Generated\DigitalOcean\Model\Droplet::class, 'status');
        }
        $dataArray['status'] = $data->status;
        if (array_key_exists('kernel', get_object_vars($data)) && null !== ($data->kernel ?? null)) {
            $normalized_1 = $this->normalizer->normalize($data->kernel, 'json', $context);
            $dataArray['kernel'] = \is_iterable($normalized_1) ? new \Jane\Generated\DigitalOcean\Runtime\JsonObject($normalized_1) : $normalized_1;
        }
        if (!array_key_exists('createdAt', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Jane\Generated\DigitalOcean\Model\Droplet::class, 'createdAt');
        }
        $dataArray['created_at'] = $data->createdAt->format('000000' === $data->createdAt->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        if (!array_key_exists('features', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Jane\Generated\DigitalOcean\Model\Droplet::class, 'features');
        }
        $values_1 = null;
        if (null !== $data->features) {
            $values_1 = [];
            foreach ($data->features as $value_1) {
                $values_1[] = $value_1;
            }
        }
        $dataArray['features'] = $values_1;
        if (!array_key_exists('backupIds', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Jane\Generated\DigitalOcean\Model\Droplet::class, 'backupIds');
        }
        $values_2 = null;
        if (null !== $data->backupIds) {
            $values_2 = [];
            foreach ($data->backupIds as $value_2) {
                $values_2[] = $value_2;
            }
        }
        $dataArray['backup_ids'] = $values_2;
        if (!array_key_exists('nextBackupWindow', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Jane\Generated\DigitalOcean\Model\Droplet::class, 'nextBackupWindow');
        }
        $normalized_2 = $data->nextBackupWindow === null ? null : $this->normalizer->normalize($data->nextBackupWindow, 'json', $context);
        $dataArray['next_backup_window'] = \is_iterable($normalized_2) ? new \Jane\Generated\DigitalOcean\Runtime\JsonObject($normalized_2) : $normalized_2;
        if (!array_key_exists('snapshotIds', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Jane\Generated\DigitalOcean\Model\Droplet::class, 'snapshotIds');
        }
        $values_3 = null;
        if (null !== $data->snapshotIds) {
            $values_3 = [];
            foreach ($data->snapshotIds as $value_3) {
                $values_3[] = $value_3;
            }
        }
        $dataArray['snapshot_ids'] = $values_3;
        if (!array_key_exists('image', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Jane\Generated\DigitalOcean\Model\Droplet::class, 'image');
        }
        $normalized_3 = $data->image === null ? null : $this->normalizer->normalize($data->image, 'json', $context);
        $dataArray['image'] = \is_iterable($normalized_3) ? new \Jane\Generated\DigitalOcean\Runtime\JsonObject($normalized_3) : $normalized_3;
        if (!array_key_exists('volumeIds', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Jane\Generated\DigitalOcean\Model\Droplet::class, 'volumeIds');
        }
        $values_4 = null;
        if (null !== $data->volumeIds) {
            $values_4 = [];
            foreach ($data->volumeIds as $value_4) {
                $values_4[] = $value_4;
            }
        }
        $dataArray['volume_ids'] = $values_4;
        if (!array_key_exists('size', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Jane\Generated\DigitalOcean\Model\Droplet::class, 'size');
        }
        $normalized_4 = $data->size === null ? null : $this->normalizer->normalize($data->size, 'json', $context);
        $dataArray['size'] = \is_iterable($normalized_4) ? new \Jane\Generated\DigitalOcean\Runtime\JsonObject($normalized_4) : $normalized_4;
        if (!array_key_exists('sizeSlug', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Jane\Generated\DigitalOcean\Model\Droplet::class, 'sizeSlug');
        }
        $dataArray['size_slug'] = $data->sizeSlug;
        if (!array_key_exists('networks', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Jane\Generated\DigitalOcean\Model\Droplet::class, 'networks');
        }
        $normalized_5 = $data->networks === null ? null : $this->normalizer->normalize($data->networks, 'json', $context);
        $dataArray['networks'] = \is_iterable($normalized_5) ? new \Jane\Generated\DigitalOcean\Runtime\JsonObject($normalized_5) : $normalized_5;
        if (!array_key_exists('region', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Jane\Generated\DigitalOcean\Model\Droplet::class, 'region');
        }
        $normalized_6 = $data->region === null ? null : $this->normalizer->normalize($data->region, 'json', $context);
        $dataArray['region'] = \is_iterable($normalized_6) ? new \Jane\Generated\DigitalOcean\Runtime\JsonObject($normalized_6) : $normalized_6;
        if (!array_key_exists('tags', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Jane\Generated\DigitalOcean\Model\Droplet::class, 'tags');
        }
        $values_5 = null;
        if (null !== $data->tags) {
            $values_5 = [];
            foreach ($data->tags as $value_5) {
                $values_5[] = $value_5;
            }
        }
        $dataArray['tags'] = $values_5;
        if (array_key_exists('vpcUuid', get_object_vars($data)) && null !== ($data->vpcUuid ?? null)) {
            $dataArray['vpc_uuid'] = $data->vpcUuid;
        }
        if (array_key_exists('gpuInfo', get_object_vars($data)) && null !== ($data->gpuInfo ?? null)) {
            $normalized_7 = $this->normalizer->normalize($data->gpuInfo, 'json', $context);
            $dataArray['gpu_info'] = \is_iterable($normalized_7) ? new \Jane\Generated\DigitalOcean\Runtime\JsonObject($normalized_7) : $normalized_7;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value_6) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_6;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Jane\Generated\DigitalOcean\Model\Droplet::class => false];
    }
}