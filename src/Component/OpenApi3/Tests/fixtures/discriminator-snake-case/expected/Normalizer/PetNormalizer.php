<?php

namespace Jane\Component\OpenApi3\Tests\Expected\DiscriminatorSnakeCase\Normalizer;

use Jane\Component\JsonSchemaRuntime\Reference;
use Jane\Component\OpenApi3\Tests\Expected\DiscriminatorSnakeCase\Runtime\Normalizer\CheckArray;
use Jane\Component\OpenApi3\Tests\Expected\DiscriminatorSnakeCase\Runtime\Normalizer\ValidatorTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;
class PetNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Jane\Component\OpenApi3\Tests\Expected\DiscriminatorSnakeCase\Model\Pet::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Jane\Component\OpenApi3\Tests\Expected\DiscriminatorSnakeCase\Model\Pet::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Jane\Component\OpenApi3\Tests\Expected\DiscriminatorSnakeCase\Model\Pet();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Jane\Component\OpenApi3\Tests\Expected\DiscriminatorSnakeCase\Model\Pet::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (array_key_exists('petType', $data) and 'cat_in_snake_case' === $data['petType']) {
            return $this->denormalizer->denormalize($data, 'Jane\Component\OpenApi3\Tests\Expected\DiscriminatorSnakeCase\Model\CatInSnakeCase', $format, $context);
        }
        if (array_key_exists('petType', $data) and 'dog_in_snake_case' === $data['petType']) {
            return $this->denormalizer->denormalize($data, 'Jane\Component\OpenApi3\Tests\Expected\DiscriminatorSnakeCase\Model\DogInSnakeCase', $format, $context);
        }
        if (\array_key_exists('name', $data)) {
            $object->name = $data['name'];
            unset($data['name']);
        }
        if (\array_key_exists('petType', $data)) {
            $object->petType = $data['petType'];
            unset($data['petType']);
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
        if (null !== ($data->petType ?? null) and 'cat_in_snake_case' === $data->petType and $data instanceof \Jane\Component\OpenApi3\Tests\Expected\DiscriminatorSnakeCase\Model\CatInSnakeCase) {
            return $this->normalizer->normalize($data, $format, $context);
        }
        if (null !== ($data->petType ?? null) and 'dog_in_snake_case' === $data->petType and $data instanceof \Jane\Component\OpenApi3\Tests\Expected\DiscriminatorSnakeCase\Model\DogInSnakeCase) {
            return $this->normalizer->normalize($data, $format, $context);
        }
        if (!array_key_exists('name', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Jane\Component\OpenApi3\Tests\Expected\DiscriminatorSnakeCase\Model\Pet::class, 'name');
        }
        $dataArray['name'] = $data->name;
        if (!array_key_exists('petType', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Jane\Component\OpenApi3\Tests\Expected\DiscriminatorSnakeCase\Model\Pet::class, 'petType');
        }
        $dataArray['petType'] = $data->petType;
        foreach ($data->additionalPropertyEntries() as $key => $value) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Jane\Component\OpenApi3\Tests\Expected\DiscriminatorSnakeCase\Model\Pet::class => false];
    }
}