<?php

namespace Jane\Component\JsonSchema\Tests\Expected\AnyOfBranchModels\Normalizer;

use Jane\Component\JsonSchemaRuntime\Reference;
use Jane\Component\JsonSchema\Tests\Expected\AnyOfBranchModels\Runtime\Normalizer\CheckArray;
use Jane\Component\JsonSchema\Tests\Expected\AnyOfBranchModels\Runtime\Normalizer\ValidatorTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;
class TestNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Jane\Component\JsonSchema\Tests\Expected\AnyOfBranchModels\Model\Test::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return $data instanceof \Jane\Component\JsonSchema\Tests\Expected\AnyOfBranchModels\Model\Test;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Jane\Component\JsonSchema\Tests\Expected\AnyOfBranchModels\Model\Test();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Jane\Component\JsonSchema\Tests\Expected\AnyOfBranchModels\Model\Test::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('credentials', $data)) {
            $value = $data['credentials'];
            if (is_array($data['credentials']) && ([] !== \array_intersect_key($data['credentials'], ['username' => true, 'password' => true]) && [] === \array_intersect_key($data['credentials'], ['token' => true, 'fingerprint' => true]))) {
                $value = $this->denormalizer->denormalize($data['credentials'], \Jane\Component\JsonSchema\Tests\Expected\AnyOfBranchModels\Model\TestCredentialsAnyOf0::class, 'json', $context);
            } elseif (is_array($data['credentials']) && ([] !== \array_intersect_key($data['credentials'], ['token' => true]) && [] === \array_intersect_key($data['credentials'], ['username' => true, 'password' => true, 'fingerprint' => true]))) {
                $value = $this->denormalizer->denormalize($data['credentials'], \Jane\Component\JsonSchema\Tests\Expected\AnyOfBranchModels\Model\TestCredentialsAnyOf1::class, 'json', $context);
            } elseif (is_array($data['credentials']) && ([] !== \array_intersect_key($data['credentials'], ['fingerprint' => true]) && [] === \array_intersect_key($data['credentials'], ['username' => true, 'password' => true, 'token' => true]))) {
                $value = $this->denormalizer->denormalize($data['credentials'], \Jane\Component\JsonSchema\Tests\Expected\AnyOfBranchModels\Model\Certificate::class, 'json', $context);
            }
            $object->credentials = $value;
        }
        if (\array_key_exists('payment', $data)) {
            $value_1 = $data['payment'];
            if (is_array($data['payment']) && ($data['payment']['method'] ?? null) === 'card') {
                $value_1 = $this->denormalizer->denormalize($data['payment'], \Jane\Component\JsonSchema\Tests\Expected\AnyOfBranchModels\Model\TestPaymentOneOf0::class, 'json', $context);
            } elseif (is_array($data['payment']) && ($data['payment']['method'] ?? null) === 'iban') {
                $value_1 = $this->denormalizer->denormalize($data['payment'], \Jane\Component\JsonSchema\Tests\Expected\AnyOfBranchModels\Model\TestPaymentOneOf1::class, 'json', $context);
            } elseif (is_array($data['payment']) && ([] !== \array_intersect_key($data['payment'], ['fingerprint' => true]) && [] === \array_intersect_key($data['payment'], ['number' => true, 'iban' => true]))) {
                $value_1 = $this->denormalizer->denormalize($data['payment'], \Jane\Component\JsonSchema\Tests\Expected\AnyOfBranchModels\Model\Certificate::class, 'json', $context);
            }
            $object->payment = $value_1;
        }
        if (\array_key_exists('shape', $data)) {
            $object->shape = $this->denormalizer->denormalize($data['shape'], \Jane\Component\JsonSchema\Tests\Expected\AnyOfBranchModels\Model\TestShape::class, 'json', $context);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('credentials', get_object_vars($data)) && null !== ($data->credentials ?? null)) {
            $value = $data->credentials;
            if (is_object($data->credentials)) {
                $normalized = $this->normalizer->normalize($data->credentials, 'json', $context);
                $value = \is_iterable($normalized) ? new \Jane\Component\JsonSchema\Tests\Expected\AnyOfBranchModels\Runtime\JsonObject($normalized) : $normalized;
            } elseif (is_object($data->credentials)) {
                $normalized_1 = $this->normalizer->normalize($data->credentials, 'json', $context);
                $value = \is_iterable($normalized_1) ? new \Jane\Component\JsonSchema\Tests\Expected\AnyOfBranchModels\Runtime\JsonObject($normalized_1) : $normalized_1;
            } elseif (is_object($data->credentials)) {
                $normalized_2 = $this->normalizer->normalize($data->credentials, 'json', $context);
                $value = \is_iterable($normalized_2) ? new \Jane\Component\JsonSchema\Tests\Expected\AnyOfBranchModels\Runtime\JsonObject($normalized_2) : $normalized_2;
            }
            $dataArray['credentials'] = $value;
        }
        if (array_key_exists('payment', get_object_vars($data)) && null !== ($data->payment ?? null)) {
            $value_1 = $data->payment;
            if (is_object($data->payment)) {
                $normalized_3 = $this->normalizer->normalize($data->payment, 'json', $context);
                $value_1 = \is_iterable($normalized_3) ? new \Jane\Component\JsonSchema\Tests\Expected\AnyOfBranchModels\Runtime\JsonObject($normalized_3) : $normalized_3;
            } elseif (is_object($data->payment)) {
                $normalized_4 = $this->normalizer->normalize($data->payment, 'json', $context);
                $value_1 = \is_iterable($normalized_4) ? new \Jane\Component\JsonSchema\Tests\Expected\AnyOfBranchModels\Runtime\JsonObject($normalized_4) : $normalized_4;
            } elseif (is_object($data->payment)) {
                $normalized_5 = $this->normalizer->normalize($data->payment, 'json', $context);
                $value_1 = \is_iterable($normalized_5) ? new \Jane\Component\JsonSchema\Tests\Expected\AnyOfBranchModels\Runtime\JsonObject($normalized_5) : $normalized_5;
            }
            $dataArray['payment'] = $value_1;
        }
        if (array_key_exists('shape', get_object_vars($data)) && null !== ($data->shape ?? null)) {
            $normalized_6 = $this->normalizer->normalize($data->shape, 'json', $context);
            $dataArray['shape'] = \is_iterable($normalized_6) ? new \Jane\Component\JsonSchema\Tests\Expected\AnyOfBranchModels\Runtime\JsonObject($normalized_6) : $normalized_6;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Jane\Component\JsonSchema\Tests\Expected\AnyOfBranchModels\Model\Test::class => false];
    }
}