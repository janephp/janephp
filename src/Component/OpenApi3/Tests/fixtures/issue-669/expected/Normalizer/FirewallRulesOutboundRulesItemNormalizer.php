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
class FirewallRulesOutboundRulesItemNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Jane\Generated\DigitalOcean\Model\FirewallRulesOutboundRulesItem::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Jane\Generated\DigitalOcean\Model\FirewallRulesOutboundRulesItem::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Jane\Generated\DigitalOcean\Model\FirewallRulesOutboundRulesItem();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('protocol', $data)) {
            $object->protocol = $data['protocol'];
            unset($data['protocol']);
        }
        if (\array_key_exists('ports', $data)) {
            $object->ports = $data['ports'];
            unset($data['ports']);
        }
        if (\array_key_exists('destinations', $data)) {
            $object->destinations = $this->denormalizer->denormalize($data['destinations'], \Jane\Generated\DigitalOcean\Model\FirewallRulesOutboundRulesItemDestinations::class, 'json', $context);
            unset($data['destinations']);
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
        if (!array_key_exists('protocol', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Jane\Generated\DigitalOcean\Model\FirewallRulesOutboundRulesItem::class, 'protocol');
        }
        $dataArray['protocol'] = $data->protocol;
        if (!array_key_exists('ports', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Jane\Generated\DigitalOcean\Model\FirewallRulesOutboundRulesItem::class, 'ports');
        }
        $dataArray['ports'] = $data->ports;
        if (!array_key_exists('destinations', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Jane\Generated\DigitalOcean\Model\FirewallRulesOutboundRulesItem::class, 'destinations');
        }
        $normalized = $data->destinations === null ? null : $this->normalizer->normalize($data->destinations, 'json', $context);
        $dataArray['destinations'] = \is_iterable($normalized) ? new \Jane\Generated\DigitalOcean\Runtime\JsonObject($normalized) : $normalized;
        foreach ($data->additionalPropertyEntries() as $key => $value) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Jane\Generated\DigitalOcean\Model\FirewallRulesOutboundRulesItem::class => false];
    }
}