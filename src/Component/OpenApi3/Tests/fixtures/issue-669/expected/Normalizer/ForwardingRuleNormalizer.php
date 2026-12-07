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
class ForwardingRuleNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Jane\Generated\DigitalOcean\Model\ForwardingRule::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Jane\Generated\DigitalOcean\Model\ForwardingRule::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Jane\Generated\DigitalOcean\Model\ForwardingRule();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Jane\Generated\DigitalOcean\Model\ForwardingRule::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('tls_passthrough', $data) && \is_int($data['tls_passthrough'])) {
            $data['tls_passthrough'] = (bool) $data['tls_passthrough'];
        }
        if (\array_key_exists('entry_protocol', $data)) {
            $object->entryProtocol = $data['entry_protocol'];
            unset($data['entry_protocol']);
        }
        if (\array_key_exists('entry_port', $data)) {
            $object->entryPort = $data['entry_port'];
            unset($data['entry_port']);
        }
        if (\array_key_exists('target_protocol', $data)) {
            $object->targetProtocol = $data['target_protocol'];
            unset($data['target_protocol']);
        }
        if (\array_key_exists('target_port', $data)) {
            $object->targetPort = $data['target_port'];
            unset($data['target_port']);
        }
        if (\array_key_exists('certificate_id', $data)) {
            $object->certificateId = $data['certificate_id'];
            unset($data['certificate_id']);
        }
        if (\array_key_exists('tls_passthrough', $data)) {
            $object->tlsPassthrough = $data['tls_passthrough'];
            unset($data['tls_passthrough']);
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
        if (!array_key_exists('entryProtocol', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Jane\Generated\DigitalOcean\Model\ForwardingRule::class, 'entryProtocol');
        }
        $dataArray['entry_protocol'] = $data->entryProtocol;
        if (!array_key_exists('entryPort', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Jane\Generated\DigitalOcean\Model\ForwardingRule::class, 'entryPort');
        }
        $dataArray['entry_port'] = $data->entryPort;
        if (!array_key_exists('targetProtocol', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Jane\Generated\DigitalOcean\Model\ForwardingRule::class, 'targetProtocol');
        }
        $dataArray['target_protocol'] = $data->targetProtocol;
        if (!array_key_exists('targetPort', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Jane\Generated\DigitalOcean\Model\ForwardingRule::class, 'targetPort');
        }
        $dataArray['target_port'] = $data->targetPort;
        if (array_key_exists('certificateId', get_object_vars($data)) && null !== ($data->certificateId ?? null)) {
            $dataArray['certificate_id'] = $data->certificateId;
        }
        if (array_key_exists('tlsPassthrough', get_object_vars($data)) && null !== ($data->tlsPassthrough ?? null)) {
            $dataArray['tls_passthrough'] = $data->tlsPassthrough;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Jane\Generated\DigitalOcean\Model\ForwardingRule::class => false];
    }
}