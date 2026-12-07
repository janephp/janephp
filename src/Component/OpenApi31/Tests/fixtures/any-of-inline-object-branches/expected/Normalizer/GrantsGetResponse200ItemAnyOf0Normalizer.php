<?php

namespace Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Normalizer;

use Jane\Component\JsonSchemaRuntime\Reference;
use Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Runtime\Normalizer\CheckArray;
use Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Runtime\Normalizer\ValidatorTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;
class GrantsGetResponse200ItemAnyOf0Normalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Model\GrantsGetResponse200ItemAnyOf0::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Model\GrantsGetResponse200ItemAnyOf0::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Model\GrantsGetResponse200ItemAnyOf0();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Model\GrantsGetResponse200ItemAnyOf0::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('token_type', $data)) {
            $object->tokenType = \Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Model\GrantsGetResponse200ItemAnyOf0TokenType::from($data['token_type']);
            unset($data['token_type']);
        }
        if (\array_key_exists('access_token', $data)) {
            $object->accessToken = $data['access_token'];
            unset($data['access_token']);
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
        if (!array_key_exists('tokenType', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Model\GrantsGetResponse200ItemAnyOf0::class, 'tokenType');
        }
        $dataArray['token_type'] = $data->tokenType->value;
        if (array_key_exists('accessToken', get_object_vars($data)) && null !== ($data->accessToken ?? null)) {
            $dataArray['access_token'] = $data->accessToken;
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
        return [\Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Model\GrantsGetResponse200ItemAnyOf0::class => false];
    }
}