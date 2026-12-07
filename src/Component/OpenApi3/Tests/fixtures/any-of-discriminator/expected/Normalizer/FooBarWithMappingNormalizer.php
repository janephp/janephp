<?php

namespace Jane\Component\OpenApi3\Tests\Expected\AnyOfDiscriminator\Normalizer;

use Jane\Component\JsonSchemaRuntime\Reference;
use Jane\Component\OpenApi3\Tests\Expected\AnyOfDiscriminator\Runtime\Normalizer\CheckArray;
use Jane\Component\OpenApi3\Tests\Expected\AnyOfDiscriminator\Runtime\Normalizer\ValidatorTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;
class FooBarWithMappingNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Jane\Component\OpenApi3\Tests\Expected\AnyOfDiscriminator\Model\FooBarWithMapping::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Jane\Component\OpenApi3\Tests\Expected\AnyOfDiscriminator\Model\FooBarWithMapping::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Jane\Component\OpenApi3\Tests\Expected\AnyOfDiscriminator\Model\FooBarWithMapping();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Jane\Component\OpenApi3\Tests\Expected\AnyOfDiscriminator\Model\FooBarWithMapping::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('what', $data)) {
            $value = $data['what'];
            if (is_array($data['what']) and (isset($data['what']['type']) and $data['what']['type'] == 'foo')) {
                $value = $this->denormalizer->denormalize($data['what'], \Jane\Component\OpenApi3\Tests\Expected\AnyOfDiscriminator\Model\Foo::class, 'json', $context);
            } elseif (is_array($data['what']) and (isset($data['what']['type']) and $data['what']['type'] == 'bar')) {
                $value = $this->denormalizer->denormalize($data['what'], \Jane\Component\OpenApi3\Tests\Expected\AnyOfDiscriminator\Model\Bar::class, 'json', $context);
            }
            $object->what = $value;
            unset($data['what']);
        }
        foreach ($data as $key => $value_1) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value_1;
            }
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('what', get_object_vars($data)) && null !== ($data->what ?? null)) {
            $value = $data->what;
            if (is_object($data->what)) {
                $normalized = $this->normalizer->normalize($data->what, 'json', $context);
                $value = \is_iterable($normalized) ? new \Jane\Component\OpenApi3\Tests\Expected\AnyOfDiscriminator\Runtime\JsonObject($normalized) : $normalized;
            } elseif (is_object($data->what)) {
                $normalized_1 = $this->normalizer->normalize($data->what, 'json', $context);
                $value = \is_iterable($normalized_1) ? new \Jane\Component\OpenApi3\Tests\Expected\AnyOfDiscriminator\Runtime\JsonObject($normalized_1) : $normalized_1;
            }
            $dataArray['what'] = $value;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value_1) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_1;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Jane\Component\OpenApi3\Tests\Expected\AnyOfDiscriminator\Model\FooBarWithMapping::class => false];
    }
}