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
class ApSyslogNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Jane\Component\OpenApi3\Tests\Expected\Issue770\Model\ApSyslog::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Jane\Component\OpenApi3\Tests\Expected\Issue770\Model\ApSyslog::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Jane\Component\OpenApi3\Tests\Expected\Issue770\Model\ApSyslog();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Jane\Component\OpenApi3\Tests\Expected\Issue770\Model\ApSyslog::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('enabled', $data) && \is_int($data['enabled'])) {
            $data['enabled'] = (bool) $data['enabled'];
        }
        if (\array_key_exists('enabled', $data)) {
            $object->enabled = $data['enabled'];
        }
        if (\array_key_exists('syslogConfigType', $data)) {
            $object->syslogConfigType = $data['syslogConfigType'];
        }
        if (\array_key_exists('syslogServerProfileId', $data)) {
            $object->syslogServerProfileId = $data['syslogServerProfileId'];
        }
        if (\array_key_exists('address', $data)) {
            $object->address = $data['address'];
        }
        if (\array_key_exists('port', $data)) {
            $object->port = $data['port'];
        }
        if (\array_key_exists('facility', $data)) {
            $object->facility = $data['facility'];
        }
        if (\array_key_exists('priority', $data)) {
            $object->priority = $data['priority'];
        }
        if (\array_key_exists('flowLevel', $data)) {
            $object->flowLevel = $data['flowLevel'];
        }
        if (\array_key_exists('protocol', $data)) {
            $object->protocol = $data['protocol'];
        }
        if (\array_key_exists('secondaryAddress', $data)) {
            $object->secondaryAddress = $data['secondaryAddress'];
        }
        if (\array_key_exists('secondaryPort', $data)) {
            $object->secondaryPort = $data['secondaryPort'];
        }
        if (\array_key_exists('secondaryProtocol', $data)) {
            $object->secondaryProtocol = $data['secondaryProtocol'];
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (!array_key_exists('enabled', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Jane\Component\OpenApi3\Tests\Expected\Issue770\Model\ApSyslog::class, 'enabled');
        }
        $dataArray['enabled'] = $data->enabled;
        if (array_key_exists('syslogConfigType', get_object_vars($data)) && null !== ($data->syslogConfigType ?? null) && $data->syslogConfigType !== 'CUSTOM') {
            $dataArray['syslogConfigType'] = $data->syslogConfigType;
        }
        if (array_key_exists('syslogServerProfileId', get_object_vars($data)) && null !== ($data->syslogServerProfileId ?? null)) {
            $dataArray['syslogServerProfileId'] = $data->syslogServerProfileId;
        }
        if (array_key_exists('address', get_object_vars($data)) && null !== ($data->address ?? null)) {
            $dataArray['address'] = $data->address;
        }
        if (array_key_exists('port', get_object_vars($data)) && null !== ($data->port ?? null) && $data->port !== 514) {
            $dataArray['port'] = $data->port;
        }
        if (array_key_exists('facility', get_object_vars($data)) && null !== ($data->facility ?? null) && $data->facility !== 'Keep_Original') {
            $dataArray['facility'] = $data->facility;
        }
        if (array_key_exists('priority', get_object_vars($data)) && null !== ($data->priority ?? null) && $data->priority !== 'Error') {
            $dataArray['priority'] = $data->priority;
        }
        if (array_key_exists('flowLevel', get_object_vars($data)) && null !== ($data->flowLevel ?? null) && $data->flowLevel !== 'GENERAL_LOGS') {
            $dataArray['flowLevel'] = $data->flowLevel;
        }
        if (array_key_exists('protocol', get_object_vars($data)) && null !== ($data->protocol ?? null) && $data->protocol !== 'IPPROTO_TCP') {
            $dataArray['protocol'] = $data->protocol;
        }
        if (array_key_exists('secondaryAddress', get_object_vars($data)) && null !== ($data->secondaryAddress ?? null)) {
            $dataArray['secondaryAddress'] = $data->secondaryAddress;
        }
        if (array_key_exists('secondaryPort', get_object_vars($data)) && null !== ($data->secondaryPort ?? null) && $data->secondaryPort !== 514) {
            $dataArray['secondaryPort'] = $data->secondaryPort;
        }
        if (array_key_exists('secondaryProtocol', get_object_vars($data)) && null !== ($data->secondaryProtocol ?? null) && $data->secondaryProtocol !== 'IPPROTO_TCP') {
            $dataArray['secondaryProtocol'] = $data->secondaryProtocol;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Jane\Component\OpenApi3\Tests\Expected\Issue770\Model\ApSyslog::class => false];
    }
}