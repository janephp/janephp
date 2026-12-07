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
class AppDomainSpecNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Jane\Generated\DigitalOcean\Model\AppDomainSpec::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Jane\Generated\DigitalOcean\Model\AppDomainSpec::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Jane\Generated\DigitalOcean\Model\AppDomainSpec();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Jane\Generated\DigitalOcean\Model\AppDomainSpec::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('wildcard', $data) && \is_int($data['wildcard'])) {
            $data['wildcard'] = (bool) $data['wildcard'];
        }
        if (\array_key_exists('domain', $data)) {
            $object->domain = $data['domain'];
            unset($data['domain']);
        }
        if (\array_key_exists('type', $data)) {
            $object->type = $data['type'];
            unset($data['type']);
        }
        if (\array_key_exists('wildcard', $data)) {
            $object->wildcard = $data['wildcard'];
            unset($data['wildcard']);
        }
        if (\array_key_exists('zone', $data)) {
            $object->zone = $data['zone'];
            unset($data['zone']);
        }
        if (\array_key_exists('minimum_tls_version', $data)) {
            $object->minimumTlsVersion = $data['minimum_tls_version'];
            unset($data['minimum_tls_version']);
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
        if (!array_key_exists('domain', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Jane\Generated\DigitalOcean\Model\AppDomainSpec::class, 'domain');
        }
        $dataArray['domain'] = $data->domain;
        if (array_key_exists('type', get_object_vars($data)) && null !== ($data->type ?? null) && $data->type !== 'UNSPECIFIED') {
            $dataArray['type'] = $data->type;
        }
        if (array_key_exists('wildcard', get_object_vars($data)) && null !== ($data->wildcard ?? null)) {
            $dataArray['wildcard'] = $data->wildcard;
        }
        if (array_key_exists('zone', get_object_vars($data)) && null !== ($data->zone ?? null)) {
            $dataArray['zone'] = $data->zone;
        }
        if (array_key_exists('minimumTlsVersion', get_object_vars($data)) && null !== ($data->minimumTlsVersion ?? null)) {
            $dataArray['minimum_tls_version'] = $data->minimumTlsVersion;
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
        return [\Jane\Generated\DigitalOcean\Model\AppDomainSpec::class => false];
    }
}