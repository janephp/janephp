<?php

namespace Jane\Component\OpenApi3\Tests\Expected\NullHandling\Normalizer;

use Jane\Component\JsonSchemaRuntime\Reference;
use Jane\Component\OpenApi3\Tests\Expected\NullHandling\Runtime\Normalizer\CheckArray;
use Jane\Component\OpenApi3\Tests\Expected\NullHandling\Runtime\Normalizer\ValidatorTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;
class ThingNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Jane\Component\OpenApi3\Tests\Expected\NullHandling\Model\Thing::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Jane\Component\OpenApi3\Tests\Expected\NullHandling\Model\Thing::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Jane\Component\OpenApi3\Tests\Expected\NullHandling\Model\Thing();
        if (null === $data || false === \is_array($data)) {
            if (!($context['skip_validation'] ?? false)) {
                $this->validate($data, $this->getValidationConstraint(\Jane\Component\OpenApi3\Tests\Expected\NullHandling\Validator\ThingConstraint::class, static fn() => new \Jane\Component\OpenApi3\Tests\Expected\NullHandling\Validator\ThingConstraint()));
            }
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Jane\Component\OpenApi3\Tests\Expected\NullHandling\Model\Thing::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (!($context['skip_validation'] ?? false)) {
            $this->validate($data, $this->getValidationConstraint(\Jane\Component\OpenApi3\Tests\Expected\NullHandling\Validator\ThingConstraint::class, static fn() => new \Jane\Component\OpenApi3\Tests\Expected\NullHandling\Validator\ThingConstraint()));
        }
        $nestedContext = ['skip_validation' => true] + $context + ['caller_skip_validation' => $context['skip_validation'] ?? false];
        $ownValidationContext = ['skip_validation' => $context['caller_skip_validation'] ?? $context['skip_validation'] ?? false] + $context;
        if (\array_key_exists('reqNullable', $data) && $data['reqNullable'] !== null) {
            $object->reqNullable = $data['reqNullable'];
            unset($data['reqNullable']);
        }
        elseif (\array_key_exists('reqNullable', $data)) {
            $object->reqNullable = null;
            unset($data['reqNullable']);
        }
        if (\array_key_exists('when', $data)) {
            $date = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['when']);
            if (false === $date) {
                if (is_string($data['when']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['when'])) {
                    try {
                        $date = new \DateTime($data['when']);
                    } catch (\Exception) {
                        throw new \Jane\Component\OpenApi3\Tests\Expected\NullHandling\Runtime\Normalizer\InvalidDateException($data['when'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Jane\Component\OpenApi3\Tests\Expected\NullHandling\Runtime\Normalizer\InvalidDateException($data['when'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->when = $date;
            unset($data['when']);
        }
        if (\array_key_exists('nullableThings', $data)) {
            $values = [];
            foreach ($data['nullableThings'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \Jane\Component\OpenApi3\Tests\Expected\NullHandling\Model\NullableThing::class, 'json', $nestedContext);
            }
            $object->nullableThings = $values;
            unset($data['nullableThings']);
        }
        if (\array_key_exists('lists', $data)) {
            $values_1 = [];
            foreach ($data['lists'] as $value_1) {
                if (null === $value_1) {
                    $values_1[] = null;
                    continue;
                }
                $values_2 = [];
                foreach ($value_1 as $value_2) {
                    $values_2[] = $value_2;
                }
                $values_1[] = $values_2;
            }
            $object->lists = $values_1;
            unset($data['lists']);
        }
        if (\array_key_exists('listMap', $data)) {
            $values_3 = new \Jane\Component\OpenApi3\Tests\Expected\NullHandling\Runtime\JsonObject();
            foreach ($data['listMap'] as $key => $value_3) {
                if (null === $value_3) {
                    $values_3[$key] = null;
                    continue;
                }
                $values_4 = [];
                foreach ($value_3 as $value_4) {
                    $values_4[] = $value_4;
                }
                $values_3[$key] = $values_4;
            }
            $object->listMap = $values_3;
            unset($data['listMap']);
        }
        if (\array_key_exists('aliasedPets', $data)) {
            $values_5 = [];
            foreach ($data['aliasedPets'] as $value_5) {
                if (null === $value_5) {
                    $values_5[] = null;
                    continue;
                }
                $values_5[] = $this->denormalizer->denormalize($value_5, \Jane\Component\OpenApi3\Tests\Expected\NullHandling\Model\Pet::class, 'json', $ownValidationContext);
            }
            $object->aliasedPets = $values_5;
            unset($data['aliasedPets']);
        }
        if (\array_key_exists('aliasedPetMap', $data)) {
            $values_6 = new \Jane\Component\OpenApi3\Tests\Expected\NullHandling\Runtime\JsonObject();
            foreach ($data['aliasedPetMap'] as $key_1 => $value_6) {
                if (null === $value_6) {
                    $values_6[$key_1] = null;
                    continue;
                }
                $values_6[$key_1] = $this->denormalizer->denormalize($value_6, \Jane\Component\OpenApi3\Tests\Expected\NullHandling\Model\Pet::class, 'json', $ownValidationContext);
            }
            $object->aliasedPetMap = $values_6;
            unset($data['aliasedPetMap']);
        }
        if (\array_key_exists('anything', $data)) {
            $object->anything = $data['anything'];
            unset($data['anything']);
        }
        foreach ($data as $key_2 => $value_7) {
            if (preg_match('/.*/', (string) $key_2)) {
                $object[$key_2] = $value_7;
            }
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $nestedContext = ['skip_validation' => true] + $context + ['caller_skip_validation' => $context['skip_validation'] ?? false];
        $ownValidationContext = ['skip_validation' => $context['caller_skip_validation'] ?? $context['skip_validation'] ?? false] + $context;
        if (!array_key_exists('reqNullable', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Jane\Component\OpenApi3\Tests\Expected\NullHandling\Model\Thing::class, 'reqNullable');
        }
        $dataArray['reqNullable'] = $data->reqNullable;
        if (!array_key_exists('when', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Jane\Component\OpenApi3\Tests\Expected\NullHandling\Model\Thing::class, 'when');
        }
        $dataArray['when'] = $data->when->format('000000' === $data->when->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        if (array_key_exists('nullableThings', get_object_vars($data)) && null !== ($data->nullableThings ?? null)) {
            $values = [];
            foreach ($data->nullableThings as $value) {
                $normalized = $value === null ? null : $this->normalizer->normalize($value, 'json', $nestedContext);
                $values[] = \is_iterable($normalized) ? new \Jane\Component\OpenApi3\Tests\Expected\NullHandling\Runtime\JsonObject($normalized) : $normalized;
            }
            $dataArray['nullableThings'] = $values;
        }
        if (array_key_exists('lists', get_object_vars($data)) && null !== ($data->lists ?? null)) {
            $values_1 = [];
            foreach ($data->lists as $value_1) {
                $values_2 = null;
                if (null !== $value_1) {
                    $values_2 = [];
                    foreach ($value_1 as $value_2) {
                        $values_2[] = $value_2;
                    }
                }
                $values_1[] = $values_2;
            }
            $dataArray['lists'] = $values_1;
        }
        if (array_key_exists('listMap', get_object_vars($data)) && null !== ($data->listMap ?? null)) {
            $values_3 = new \Jane\Component\OpenApi3\Tests\Expected\NullHandling\Runtime\JsonObject();
            foreach ($data->listMap as $key => $value_3) {
                $values_4 = null;
                if (null !== $value_3) {
                    $values_4 = [];
                    foreach ($value_3 as $value_4) {
                        $values_4[] = $value_4;
                    }
                }
                $values_3[$key] = $values_4;
            }
            $dataArray['listMap'] = $values_3;
        }
        if (array_key_exists('aliasedPets', get_object_vars($data)) && null !== ($data->aliasedPets ?? null)) {
            $values_5 = [];
            foreach ($data->aliasedPets as $value_5) {
                $normalized_1 = $value_5 === null ? null : $this->normalizer->normalize($value_5, 'json', $ownValidationContext);
                $values_5[] = \is_iterable($normalized_1) ? new \Jane\Component\OpenApi3\Tests\Expected\NullHandling\Runtime\JsonObject($normalized_1) : $normalized_1;
            }
            $dataArray['aliasedPets'] = $values_5;
        }
        if (array_key_exists('aliasedPetMap', get_object_vars($data)) && null !== ($data->aliasedPetMap ?? null)) {
            $values_6 = new \Jane\Component\OpenApi3\Tests\Expected\NullHandling\Runtime\JsonObject();
            foreach ($data->aliasedPetMap as $key_1 => $value_6) {
                $normalized_2 = $value_6 === null ? null : $this->normalizer->normalize($value_6, 'json', $ownValidationContext);
                $values_6[$key_1] = \is_iterable($normalized_2) ? new \Jane\Component\OpenApi3\Tests\Expected\NullHandling\Runtime\JsonObject($normalized_2) : $normalized_2;
            }
            $dataArray['aliasedPetMap'] = $values_6;
        }
        if (array_key_exists('anything', get_object_vars($data)) && null !== ($data->anything ?? null)) {
            $dataArray['anything'] = $data->anything;
        }
        foreach ($data->additionalPropertyEntries() as $key_2 => $value_7) {
            if (preg_match('/.*/', (string) $key_2)) {
                $dataArray[$key_2] = $value_7;
            }
        }
        if (!($context['skip_validation'] ?? false)) {
            $this->validate($dataArray, $this->getValidationConstraint(\Jane\Component\OpenApi3\Tests\Expected\NullHandling\Validator\ThingConstraint::class, static fn() => new \Jane\Component\OpenApi3\Tests\Expected\NullHandling\Validator\ThingConstraint()));
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Jane\Component\OpenApi3\Tests\Expected\NullHandling\Model\Thing::class => false];
    }
}