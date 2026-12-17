<?php

namespace Jane\Component\OpenApi31\Tests\Expected\Issue1007\Normalizer;

use Jane\Component\JsonSchemaRuntime\Reference;
use Jane\Component\OpenApi31\Tests\Expected\Issue1007\Runtime\Normalizer\CheckArray;
use Jane\Component\OpenApi31\Tests\Expected\Issue1007\Runtime\Normalizer\ValidatorTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;
class ThingCollectionNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Jane\Component\OpenApi31\Tests\Expected\Issue1007\Model\ThingCollection::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Jane\Component\OpenApi31\Tests\Expected\Issue1007\Model\ThingCollection::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Jane\Component\OpenApi31\Tests\Expected\Issue1007\Model\ThingCollection();
        if (null === $data || false === \is_array($data)) {
            if (!($context['skip_validation'] ?? false)) {
                $this->validate($data, $this->getValidationConstraint(\Jane\Component\OpenApi31\Tests\Expected\Issue1007\Validator\ThingCollectionConstraint::class, static fn() => new \Jane\Component\OpenApi31\Tests\Expected\Issue1007\Validator\ThingCollectionConstraint()));
            }
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Jane\Component\OpenApi31\Tests\Expected\Issue1007\Model\ThingCollection::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (!($context['skip_validation'] ?? false)) {
            $this->validate($data, $this->getValidationConstraint(\Jane\Component\OpenApi31\Tests\Expected\Issue1007\Validator\ThingCollectionConstraint::class, static fn() => new \Jane\Component\OpenApi31\Tests\Expected\Issue1007\Validator\ThingCollectionConstraint()));
        }
        $nestedContext = ['skip_validation' => true] + $context + ['caller_skip_validation' => $context['skip_validation'] ?? false];
        if (\array_key_exists('absent', $data)) {
            $object->absent = $this->denormalizer->denormalize($data['absent'], \Jane\Component\OpenApi31\Tests\Expected\Issue1007\Model\AbsentAdditionalPropertiesSchema::class, 'json', $nestedContext);
            unset($data['absent']);
        }
        if (\array_key_exists('explicitOpen', $data)) {
            $object->explicitOpen = $this->denormalizer->denormalize($data['explicitOpen'], \Jane\Component\OpenApi31\Tests\Expected\Issue1007\Model\ExplicitOpenSchema::class, 'json', $nestedContext);
            unset($data['explicitOpen']);
        }
        if (\array_key_exists('closed', $data)) {
            $object->closed = $this->denormalizer->denormalize($data['closed'], \Jane\Component\OpenApi31\Tests\Expected\Issue1007\Model\ClosedSchema::class, 'json', $nestedContext);
            unset($data['closed']);
        }
        if (\array_key_exists('typedMap', $data)) {
            $object->typedMap = $this->denormalizer->denormalize($data['typedMap'], \Jane\Component\OpenApi31\Tests\Expected\Issue1007\Model\TypedMapSchema::class, 'json', $nestedContext);
            unset($data['typedMap']);
        }
        if (\array_key_exists('patternOnly', $data)) {
            $object->patternOnly = $this->denormalizer->denormalize($data['patternOnly'], \Jane\Component\OpenApi31\Tests\Expected\Issue1007\Model\PatternOnlySchema::class, 'json', $nestedContext);
            unset($data['patternOnly']);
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
        $nestedContext = ['skip_validation' => true] + $context + ['caller_skip_validation' => $context['skip_validation'] ?? false];
        if (array_key_exists('absent', get_object_vars($data)) && null !== ($data->absent ?? null)) {
            $normalized = $this->normalizer->normalize($data->absent, 'json', $nestedContext);
            $dataArray['absent'] = \is_iterable($normalized) ? new \Jane\Component\OpenApi31\Tests\Expected\Issue1007\Runtime\JsonObject($normalized) : $normalized;
        }
        if (array_key_exists('explicitOpen', get_object_vars($data)) && null !== ($data->explicitOpen ?? null)) {
            $normalized_1 = $this->normalizer->normalize($data->explicitOpen, 'json', $nestedContext);
            $dataArray['explicitOpen'] = \is_iterable($normalized_1) ? new \Jane\Component\OpenApi31\Tests\Expected\Issue1007\Runtime\JsonObject($normalized_1) : $normalized_1;
        }
        if (array_key_exists('closed', get_object_vars($data)) && null !== ($data->closed ?? null)) {
            $normalized_2 = $this->normalizer->normalize($data->closed, 'json', $nestedContext);
            $dataArray['closed'] = \is_iterable($normalized_2) ? new \Jane\Component\OpenApi31\Tests\Expected\Issue1007\Runtime\JsonObject($normalized_2) : $normalized_2;
        }
        if (array_key_exists('typedMap', get_object_vars($data)) && null !== ($data->typedMap ?? null)) {
            $normalized_3 = $this->normalizer->normalize($data->typedMap, 'json', $nestedContext);
            $dataArray['typedMap'] = \is_iterable($normalized_3) ? new \Jane\Component\OpenApi31\Tests\Expected\Issue1007\Runtime\JsonObject($normalized_3) : $normalized_3;
        }
        if (array_key_exists('patternOnly', get_object_vars($data)) && null !== ($data->patternOnly ?? null)) {
            $normalized_4 = $this->normalizer->normalize($data->patternOnly, 'json', $nestedContext);
            $dataArray['patternOnly'] = \is_iterable($normalized_4) ? new \Jane\Component\OpenApi31\Tests\Expected\Issue1007\Runtime\JsonObject($normalized_4) : $normalized_4;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value;
            }
        }
        if (!($context['skip_validation'] ?? false)) {
            $this->validate($dataArray, $this->getValidationConstraint(\Jane\Component\OpenApi31\Tests\Expected\Issue1007\Validator\ThingCollectionConstraint::class, static fn() => new \Jane\Component\OpenApi31\Tests\Expected\Issue1007\Validator\ThingCollectionConstraint()));
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Jane\Component\OpenApi31\Tests\Expected\Issue1007\Model\ThingCollection::class => false];
    }
}