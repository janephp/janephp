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
class DpskWlanDpskSettingNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Jane\Component\OpenApi3\Tests\Expected\Issue770\Model\DpskWlanDpskSetting::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Jane\Component\OpenApi3\Tests\Expected\Issue770\Model\DpskWlanDpskSetting::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Jane\Component\OpenApi3\Tests\Expected\Issue770\Model\DpskWlanDpskSetting();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Jane\Component\OpenApi3\Tests\Expected\Issue770\Model\DpskWlanDpskSetting::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('dpskEnabled', $data) && \is_int($data['dpskEnabled'])) {
            $data['dpskEnabled'] = (bool) $data['dpskEnabled'];
        }
        if (\array_key_exists('dpskEnabled', $data)) {
            $object->dpskEnabled = $data['dpskEnabled'];
        }
        if (\array_key_exists('length', $data)) {
            $object->length = $data['length'];
        }
        if (\array_key_exists('dpskType', $data)) {
            $object->dpskType = $data['dpskType'];
        }
        if (\array_key_exists('expiration', $data)) {
            $object->expiration = $data['expiration'];
        }
        if (\array_key_exists('dpskFromType', $data)) {
            $object->dpskFromType = $data['dpskFromType'];
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('dpskEnabled', get_object_vars($data)) && null !== ($data->dpskEnabled ?? null) && $data->dpskEnabled !== false) {
            $dataArray['dpskEnabled'] = $data->dpskEnabled;
        }
        if (array_key_exists('length', get_object_vars($data)) && null !== ($data->length ?? null) && $data->length !== 62) {
            $dataArray['length'] = $data->length;
        }
        if (array_key_exists('dpskType', get_object_vars($data)) && null !== ($data->dpskType ?? null) && $data->dpskType !== 'Secure') {
            $dataArray['dpskType'] = $data->dpskType;
        }
        if (array_key_exists('expiration', get_object_vars($data)) && null !== ($data->expiration ?? null) && $data->expiration !== 'Unlimited') {
            $dataArray['expiration'] = $data->expiration;
        }
        if (array_key_exists('dpskFromType', get_object_vars($data)) && null !== ($data->dpskFromType ?? null) && $data->dpskFromType !== 'CreateTime') {
            $dataArray['dpskFromType'] = $data->dpskFromType;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Jane\Component\OpenApi3\Tests\Expected\Issue770\Model\DpskWlanDpskSetting::class => false];
    }
}