<?php

namespace Jane\OpenApi3\Tests\Expected\WhitelistedPathsArrayNotation\Normalizer;

use Jane\Component\JsonSchemaRuntime\Reference;
use Jane\OpenApi3\Tests\Expected\WhitelistedPathsArrayNotation\Runtime\Normalizer\CheckArray;
use Jane\OpenApi3\Tests\Expected\WhitelistedPathsArrayNotation\Runtime\Normalizer\ValidatorTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;
class DetailedUserFieldsStatsNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Jane\OpenApi3\Tests\Expected\WhitelistedPathsArrayNotation\Model\DetailedUserFieldsStats::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Jane\OpenApi3\Tests\Expected\WhitelistedPathsArrayNotation\Model\DetailedUserFieldsStats::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Jane\OpenApi3\Tests\Expected\WhitelistedPathsArrayNotation\Model\DetailedUserFieldsStats();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Jane\OpenApi3\Tests\Expected\WhitelistedPathsArrayNotation\Model\DetailedUserFieldsStats::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('followers_count', $data)) {
            $object->followersCount = $data['followers_count'];
            unset($data['followers_count']);
        }
        if (\array_key_exists('following_count', $data)) {
            $object->followingCount = $data['following_count'];
            unset($data['following_count']);
        }
        if (\array_key_exists('tweet_count', $data)) {
            $object->tweetCount = $data['tweet_count'];
            unset($data['tweet_count']);
        }
        if (\array_key_exists('listed_count', $data)) {
            $object->listedCount = $data['listed_count'];
            unset($data['listed_count']);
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
        if (!array_key_exists('followersCount', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Jane\OpenApi3\Tests\Expected\WhitelistedPathsArrayNotation\Model\DetailedUserFieldsStats::class, 'followersCount');
        }
        $dataArray['followers_count'] = $data->followersCount;
        if (!array_key_exists('followingCount', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Jane\OpenApi3\Tests\Expected\WhitelistedPathsArrayNotation\Model\DetailedUserFieldsStats::class, 'followingCount');
        }
        $dataArray['following_count'] = $data->followingCount;
        if (!array_key_exists('tweetCount', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Jane\OpenApi3\Tests\Expected\WhitelistedPathsArrayNotation\Model\DetailedUserFieldsStats::class, 'tweetCount');
        }
        $dataArray['tweet_count'] = $data->tweetCount;
        if (!array_key_exists('listedCount', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Jane\OpenApi3\Tests\Expected\WhitelistedPathsArrayNotation\Model\DetailedUserFieldsStats::class, 'listedCount');
        }
        $dataArray['listed_count'] = $data->listedCount;
        foreach ($data->additionalPropertyEntries() as $key => $value) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Jane\OpenApi3\Tests\Expected\WhitelistedPathsArrayNotation\Model\DetailedUserFieldsStats::class => false];
    }
}