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
class ProfileProviderExternalOSUNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Jane\Component\OpenApi3\Tests\Expected\Issue770\Model\ProfileProviderExternalOSU::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Jane\Component\OpenApi3\Tests\Expected\Issue770\Model\ProfileProviderExternalOSU::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Jane\Component\OpenApi3\Tests\Expected\Issue770\Model\ProfileProviderExternalOSU();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Jane\Component\OpenApi3\Tests\Expected\Issue770\Model\ProfileProviderExternalOSU::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('provisioningProtocals', $data)) {
            $values = [];
            foreach ($data['provisioningProtocals'] as $value) {
                $values[] = $value;
            }
            $object->provisioningProtocals = $values;
        }
        if (\array_key_exists('osuServiceUrl', $data)) {
            $object->osuServiceUrl = $data['osuServiceUrl'];
        }
        if (\array_key_exists('osuNaiRealm', $data)) {
            $object->osuNaiRealm = $data['osuNaiRealm'];
        }
        if (\array_key_exists('singleSsidNai', $data)) {
            $object->singleSsidNai = $data['singleSsidNai'];
        }
        if (\array_key_exists('commonLanguageIcon', $data)) {
            $object->commonLanguageIcon = $data['commonLanguageIcon'];
        }
        if (\array_key_exists('subscriptionDescriptions', $data)) {
            $values_1 = [];
            foreach ($data['subscriptionDescriptions'] as $value_1) {
                $values_1[] = $this->denormalizer->denormalize($value_1, \Jane\Component\OpenApi3\Tests\Expected\Issue770\Model\ProfileProviderSubscriptionDescription::class, 'json', $context);
            }
            $object->subscriptionDescriptions = $values_1;
        }
        if (\array_key_exists('whitelistedDomains', $data)) {
            $values_2 = [];
            foreach ($data['whitelistedDomains'] as $value_2) {
                $values_2[] = $value_2;
            }
            $object->whitelistedDomains = $values_2;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (!array_key_exists('provisioningProtocals', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Jane\Component\OpenApi3\Tests\Expected\Issue770\Model\ProfileProviderExternalOSU::class, 'provisioningProtocals');
        }
        $values = null;
        if (null !== $data->provisioningProtocals) {
            $values = [];
            foreach ($data->provisioningProtocals as $value) {
                $values[] = $value;
            }
        }
        $dataArray['provisioningProtocals'] = $values;
        if (!array_key_exists('osuServiceUrl', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Jane\Component\OpenApi3\Tests\Expected\Issue770\Model\ProfileProviderExternalOSU::class, 'osuServiceUrl');
        }
        $dataArray['osuServiceUrl'] = $data->osuServiceUrl;
        if (!array_key_exists('osuNaiRealm', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Jane\Component\OpenApi3\Tests\Expected\Issue770\Model\ProfileProviderExternalOSU::class, 'osuNaiRealm');
        }
        $dataArray['osuNaiRealm'] = $data->osuNaiRealm;
        if (array_key_exists('singleSsidNai', get_object_vars($data)) && null !== ($data->singleSsidNai ?? null)) {
            $dataArray['singleSsidNai'] = $data->singleSsidNai;
        }
        if (!array_key_exists('commonLanguageIcon', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Jane\Component\OpenApi3\Tests\Expected\Issue770\Model\ProfileProviderExternalOSU::class, 'commonLanguageIcon');
        }
        $dataArray['commonLanguageIcon'] = $data->commonLanguageIcon;
        if (!array_key_exists('subscriptionDescriptions', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Jane\Component\OpenApi3\Tests\Expected\Issue770\Model\ProfileProviderExternalOSU::class, 'subscriptionDescriptions');
        }
        $values_1 = null;
        if (null !== $data->subscriptionDescriptions) {
            $values_1 = [];
            foreach ($data->subscriptionDescriptions as $value_1) {
                $normalized = $value_1 === null ? null : $this->normalizer->normalize($value_1, 'json', $context);
                $values_1[] = \is_iterable($normalized) ? new \Jane\Component\OpenApi3\Tests\Expected\Issue770\Runtime\JsonObject($normalized) : $normalized;
            }
        }
        $dataArray['subscriptionDescriptions'] = $values_1;
        if (array_key_exists('whitelistedDomains', get_object_vars($data)) && null !== ($data->whitelistedDomains ?? null)) {
            $values_2 = [];
            foreach ($data->whitelistedDomains as $value_2) {
                $values_2[] = $value_2;
            }
            $dataArray['whitelistedDomains'] = $values_2;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Jane\Component\OpenApi3\Tests\Expected\Issue770\Model\ProfileProviderExternalOSU::class => false];
    }
}