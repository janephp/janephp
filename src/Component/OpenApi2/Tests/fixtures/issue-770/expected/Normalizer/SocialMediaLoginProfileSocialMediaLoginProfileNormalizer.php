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
class SocialMediaLoginProfileSocialMediaLoginProfileNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Jane\Component\OpenApi3\Tests\Expected\Issue770\Model\SocialMediaLoginProfileSocialMediaLoginProfile::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Jane\Component\OpenApi3\Tests\Expected\Issue770\Model\SocialMediaLoginProfileSocialMediaLoginProfile::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Jane\Component\OpenApi3\Tests\Expected\Issue770\Model\SocialMediaLoginProfileSocialMediaLoginProfile();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Jane\Component\OpenApi3\Tests\Expected\Issue770\Model\SocialMediaLoginProfileSocialMediaLoginProfile::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('linkedinEnabled', $data) && \is_int($data['linkedinEnabled'])) {
            $data['linkedinEnabled'] = (bool) $data['linkedinEnabled'];
        }
        if (\array_key_exists('googleEnabled', $data) && \is_int($data['googleEnabled'])) {
            $data['googleEnabled'] = (bool) $data['googleEnabled'];
        }
        if (\array_key_exists('microsoftEnabled', $data) && \is_int($data['microsoftEnabled'])) {
            $data['microsoftEnabled'] = (bool) $data['microsoftEnabled'];
        }
        if (\array_key_exists('facebookEnabled', $data) && \is_int($data['facebookEnabled'])) {
            $data['facebookEnabled'] = (bool) $data['facebookEnabled'];
        }
        if (\array_key_exists('name', $data)) {
            $object->name = $data['name'];
        }
        if (\array_key_exists('description', $data)) {
            $object->description = $data['description'];
        }
        if (\array_key_exists('linkedinEnabled', $data)) {
            $object->linkedinEnabled = $data['linkedinEnabled'];
        }
        if (\array_key_exists('linkedinClientId', $data)) {
            $object->linkedinClientId = $data['linkedinClientId'];
        }
        if (\array_key_exists('linkedinSecret', $data)) {
            $object->linkedinSecret = $data['linkedinSecret'];
        }
        if (\array_key_exists('googleEnabled', $data)) {
            $object->googleEnabled = $data['googleEnabled'];
        }
        if (\array_key_exists('googleClientId', $data)) {
            $object->googleClientId = $data['googleClientId'];
        }
        if (\array_key_exists('googleSecret', $data)) {
            $object->googleSecret = $data['googleSecret'];
        }
        if (\array_key_exists('microsoftEnabled', $data)) {
            $object->microsoftEnabled = $data['microsoftEnabled'];
        }
        if (\array_key_exists('microsoftClientId', $data)) {
            $object->microsoftClientId = $data['microsoftClientId'];
        }
        if (\array_key_exists('microsoftSecret', $data)) {
            $object->microsoftSecret = $data['microsoftSecret'];
        }
        if (\array_key_exists('facebookEnabled', $data)) {
            $object->facebookEnabled = $data['facebookEnabled'];
        }
        if (\array_key_exists('facebookClientId', $data)) {
            $object->facebookClientId = $data['facebookClientId'];
        }
        if (\array_key_exists('facebookSecret', $data)) {
            $object->facebookSecret = $data['facebookSecret'];
        }
        if (\array_key_exists('whitelistedDomains', $data)) {
            $values = [];
            foreach ($data['whitelistedDomains'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \Jane\Component\OpenApi3\Tests\Expected\Issue770\Model\SocialMediaLoginProfileWhitelistedDomain::class, 'json', $context);
            }
            $object->whitelistedDomains = $values;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (!array_key_exists('name', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Jane\Component\OpenApi3\Tests\Expected\Issue770\Model\SocialMediaLoginProfileSocialMediaLoginProfile::class, 'name');
        }
        $dataArray['name'] = $data->name;
        if (array_key_exists('description', get_object_vars($data)) && null !== ($data->description ?? null)) {
            $dataArray['description'] = $data->description;
        }
        if (array_key_exists('linkedinEnabled', get_object_vars($data)) && null !== ($data->linkedinEnabled ?? null)) {
            $dataArray['linkedinEnabled'] = $data->linkedinEnabled;
        }
        if (array_key_exists('linkedinClientId', get_object_vars($data)) && null !== ($data->linkedinClientId ?? null)) {
            $dataArray['linkedinClientId'] = $data->linkedinClientId;
        }
        if (array_key_exists('linkedinSecret', get_object_vars($data)) && null !== ($data->linkedinSecret ?? null)) {
            $dataArray['linkedinSecret'] = $data->linkedinSecret;
        }
        if (array_key_exists('googleEnabled', get_object_vars($data)) && null !== ($data->googleEnabled ?? null)) {
            $dataArray['googleEnabled'] = $data->googleEnabled;
        }
        if (array_key_exists('googleClientId', get_object_vars($data)) && null !== ($data->googleClientId ?? null)) {
            $dataArray['googleClientId'] = $data->googleClientId;
        }
        if (array_key_exists('googleSecret', get_object_vars($data)) && null !== ($data->googleSecret ?? null)) {
            $dataArray['googleSecret'] = $data->googleSecret;
        }
        if (array_key_exists('microsoftEnabled', get_object_vars($data)) && null !== ($data->microsoftEnabled ?? null)) {
            $dataArray['microsoftEnabled'] = $data->microsoftEnabled;
        }
        if (array_key_exists('microsoftClientId', get_object_vars($data)) && null !== ($data->microsoftClientId ?? null)) {
            $dataArray['microsoftClientId'] = $data->microsoftClientId;
        }
        if (array_key_exists('microsoftSecret', get_object_vars($data)) && null !== ($data->microsoftSecret ?? null)) {
            $dataArray['microsoftSecret'] = $data->microsoftSecret;
        }
        if (array_key_exists('facebookEnabled', get_object_vars($data)) && null !== ($data->facebookEnabled ?? null)) {
            $dataArray['facebookEnabled'] = $data->facebookEnabled;
        }
        if (array_key_exists('facebookClientId', get_object_vars($data)) && null !== ($data->facebookClientId ?? null)) {
            $dataArray['facebookClientId'] = $data->facebookClientId;
        }
        if (array_key_exists('facebookSecret', get_object_vars($data)) && null !== ($data->facebookSecret ?? null)) {
            $dataArray['facebookSecret'] = $data->facebookSecret;
        }
        if (!array_key_exists('whitelistedDomains', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Jane\Component\OpenApi3\Tests\Expected\Issue770\Model\SocialMediaLoginProfileSocialMediaLoginProfile::class, 'whitelistedDomains');
        }
        $values = null;
        if (null !== $data->whitelistedDomains) {
            $values = [];
            foreach ($data->whitelistedDomains as $value) {
                $normalized = $value === null ? null : $this->normalizer->normalize($value, 'json', $context);
                $values[] = \is_iterable($normalized) ? new \Jane\Component\OpenApi3\Tests\Expected\Issue770\Runtime\JsonObject($normalized) : $normalized;
            }
        }
        $dataArray['whitelistedDomains'] = $values;
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Jane\Component\OpenApi3\Tests\Expected\Issue770\Model\SocialMediaLoginProfileSocialMediaLoginProfile::class => false];
    }
}