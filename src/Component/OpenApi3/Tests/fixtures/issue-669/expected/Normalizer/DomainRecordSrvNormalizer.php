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
class DomainRecordSrvNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Jane\Generated\DigitalOcean\Model\DomainRecordSrv::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Jane\Generated\DigitalOcean\Model\DomainRecordSrv::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Jane\Generated\DigitalOcean\Model\DomainRecordSrv();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('id', $data)) {
            $object->id = $data['id'];
            unset($data['id']);
        }
        if (\array_key_exists('type', $data)) {
            $object->type = $data['type'];
            unset($data['type']);
        }
        if (\array_key_exists('name', $data)) {
            $object->name = $data['name'];
            unset($data['name']);
        }
        if (\array_key_exists('data', $data)) {
            $object->data = $data['data'];
            unset($data['data']);
        }
        if (\array_key_exists('priority', $data) && $data['priority'] !== null) {
            $object->priority = $data['priority'];
            unset($data['priority']);
        }
        elseif (\array_key_exists('priority', $data)) {
            $object->priority = null;
            unset($data['priority']);
        }
        if (\array_key_exists('port', $data) && $data['port'] !== null) {
            $object->port = $data['port'];
            unset($data['port']);
        }
        elseif (\array_key_exists('port', $data)) {
            $object->port = null;
            unset($data['port']);
        }
        if (\array_key_exists('ttl', $data)) {
            $object->ttl = $data['ttl'];
            unset($data['ttl']);
        }
        if (\array_key_exists('weight', $data) && $data['weight'] !== null) {
            $object->weight = $data['weight'];
            unset($data['weight']);
        }
        elseif (\array_key_exists('weight', $data)) {
            $object->weight = null;
            unset($data['weight']);
        }
        if (\array_key_exists('flags', $data) && $data['flags'] !== null) {
            $object->flags = $data['flags'];
            unset($data['flags']);
        }
        elseif (\array_key_exists('flags', $data)) {
            $object->flags = null;
            unset($data['flags']);
        }
        if (\array_key_exists('tag', $data) && $data['tag'] !== null) {
            $object->tag = $data['tag'];
            unset($data['tag']);
        }
        elseif (\array_key_exists('tag', $data)) {
            $object->tag = null;
            unset($data['tag']);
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
        if (!array_key_exists('type', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Jane\Generated\DigitalOcean\Model\DomainRecordSrv::class, 'type');
        }
        $dataArray['type'] = $data->type;
        if (!array_key_exists('name', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Jane\Generated\DigitalOcean\Model\DomainRecordSrv::class, 'name');
        }
        $dataArray['name'] = $data->name;
        if (!array_key_exists('data', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Jane\Generated\DigitalOcean\Model\DomainRecordSrv::class, 'data');
        }
        $dataArray['data'] = $data->data;
        if (!array_key_exists('priority', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Jane\Generated\DigitalOcean\Model\DomainRecordSrv::class, 'priority');
        }
        $dataArray['priority'] = $data->priority;
        if (!array_key_exists('port', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Jane\Generated\DigitalOcean\Model\DomainRecordSrv::class, 'port');
        }
        $dataArray['port'] = $data->port;
        if (array_key_exists('ttl', get_object_vars($data)) && null !== ($data->ttl ?? null)) {
            $dataArray['ttl'] = $data->ttl;
        }
        if (array_key_exists('weight', get_object_vars($data)) && null !== ($data->weight ?? null)) {
            $dataArray['weight'] = $data->weight;
        }
        if (!array_key_exists('flags', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Jane\Generated\DigitalOcean\Model\DomainRecordSrv::class, 'flags');
        }
        $dataArray['flags'] = $data->flags;
        if (!array_key_exists('tag', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Jane\Generated\DigitalOcean\Model\DomainRecordSrv::class, 'tag');
        }
        $dataArray['tag'] = $data->tag;
        foreach ($data->additionalPropertyEntries() as $key => $value) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Jane\Generated\DigitalOcean\Model\DomainRecordSrv::class => false];
    }
}