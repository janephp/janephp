<?php

namespace Jane\Component\OpenApi31\Tests\Expected\NullHandling\Normalizer;

use Jane\Component\JsonSchemaRuntime\Reference;
use Jane\Component\OpenApi31\Tests\Expected\NullHandling\Runtime\Normalizer\CheckArray;
use Jane\Component\OpenApi31\Tests\Expected\NullHandling\Runtime\Normalizer\ValidatorTrait;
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
        return $type === \Jane\Component\OpenApi31\Tests\Expected\NullHandling\Model\Thing::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Jane\Component\OpenApi31\Tests\Expected\NullHandling\Model\Thing::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Jane\Component\OpenApi31\Tests\Expected\NullHandling\Model\Thing();
        if (null === $data || false === \is_array($data)) {
            if (!($context['skip_validation'] ?? false)) {
                $this->validate($data, $this->getValidationConstraint(\Jane\Component\OpenApi31\Tests\Expected\NullHandling\Validator\ThingConstraint::class, static fn() => new \Jane\Component\OpenApi31\Tests\Expected\NullHandling\Validator\ThingConstraint()));
            }
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Jane\Component\OpenApi31\Tests\Expected\NullHandling\Model\Thing::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (!($context['skip_validation'] ?? false)) {
            $this->validate($data, $this->getValidationConstraint(\Jane\Component\OpenApi31\Tests\Expected\NullHandling\Validator\ThingConstraint::class, static fn() => new \Jane\Component\OpenApi31\Tests\Expected\NullHandling\Validator\ThingConstraint()));
        }
        $nestedContext = ['skip_validation' => true] + $context + ['caller_skip_validation' => $context['skip_validation'] ?? false];
        $ownValidationContext = ['skip_validation' => $context['caller_skip_validation'] ?? $context['skip_validation'] ?? false] + $context;
        if (\array_key_exists('reqNullable', $data) && $data['reqNullable'] !== null) {
            $value = $data['reqNullable'];
            if (is_string($data['reqNullable'])) {
                $value = $data['reqNullable'];
            } elseif (is_null($data['reqNullable'])) {
                $value = $data['reqNullable'];
            }
            $object->reqNullable = $value;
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
                        throw new \Jane\Component\OpenApi31\Tests\Expected\NullHandling\Runtime\Normalizer\InvalidDateException($data['when'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Jane\Component\OpenApi31\Tests\Expected\NullHandling\Runtime\Normalizer\InvalidDateException($data['when'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->when = $date;
            unset($data['when']);
        }
        if (\array_key_exists('oneOfChild', $data) && $data['oneOfChild'] !== null) {
            $value_1 = $data['oneOfChild'];
            if (is_array($data['oneOfChild'])) {
                $value_1 = $this->denormalizer->denormalize($data['oneOfChild'], \Jane\Component\OpenApi31\Tests\Expected\NullHandling\Model\Child::class, 'json', $ownValidationContext);
            } elseif (is_null($data['oneOfChild'])) {
                $value_1 = $data['oneOfChild'];
            }
            $object->oneOfChild = $value_1;
            unset($data['oneOfChild']);
        }
        elseif (\array_key_exists('oneOfChild', $data)) {
            $object->oneOfChild = null;
            unset($data['oneOfChild']);
        }
        if (\array_key_exists('anyOfChild', $data) && $data['anyOfChild'] !== null) {
            $value_2 = $data['anyOfChild'];
            if (is_array($data['anyOfChild'])) {
                $value_2 = $this->denormalizer->denormalize($data['anyOfChild'], \Jane\Component\OpenApi31\Tests\Expected\NullHandling\Model\Child::class, 'json', $ownValidationContext);
            } elseif (is_null($data['anyOfChild'])) {
                $value_2 = $data['anyOfChild'];
            }
            $object->anyOfChild = $value_2;
            unset($data['anyOfChild']);
        }
        elseif (\array_key_exists('anyOfChild', $data)) {
            $object->anyOfChild = null;
            unset($data['anyOfChild']);
        }
        if (\array_key_exists('anything', $data)) {
            $object->anything = $data['anything'];
            unset($data['anything']);
        }
        if (\array_key_exists('enumWithNull', $data)) {
            $object->enumWithNull = $data['enumWithNull'];
            unset($data['enumWithNull']);
        }
        if (\array_key_exists('nullableEnum', $data) && $data['nullableEnum'] !== null) {
            $object->nullableEnum = \Jane\Component\OpenApi31\Tests\Expected\NullHandling\Model\ThingNullableEnum::from($data['nullableEnum']);
            unset($data['nullableEnum']);
        }
        elseif (\array_key_exists('nullableEnum', $data)) {
            $object->nullableEnum = null;
            unset($data['nullableEnum']);
        }
        if (\array_key_exists('nullableMap', $data) && $data['nullableMap'] !== null) {
            $value_3 = $data['nullableMap'];
            if (is_array($data['nullableMap'])) {
                $values = new \Jane\Component\OpenApi31\Tests\Expected\NullHandling\Runtime\JsonObject();
                foreach ($data['nullableMap'] as $key => $value_4) {
                    $values[$key] = $value_4;
                }
                $value_3 = $values;
            } elseif (is_null($data['nullableMap'])) {
                $value_3 = $data['nullableMap'];
            }
            $object->nullableMap = $value_3;
            unset($data['nullableMap']);
        }
        elseif (\array_key_exists('nullableMap', $data)) {
            $object->nullableMap = null;
            unset($data['nullableMap']);
        }
        if (\array_key_exists('bareObject', $data)) {
            $values_1 = new \Jane\Component\OpenApi31\Tests\Expected\NullHandling\Runtime\JsonObject();
            foreach ($data['bareObject'] as $key_1 => $value_5) {
                $values_1[$key_1] = $value_5;
            }
            $object->bareObject = $values_1;
            unset($data['bareObject']);
        }
        if (\array_key_exists('nullableChildren', $data)) {
            $values_2 = [];
            foreach ($data['nullableChildren'] as $value_6) {
                $values_2[] = $this->denormalizer->denormalize($value_6, \Jane\Component\OpenApi31\Tests\Expected\NullHandling\Model\NullableChild::class, 'json', $nestedContext);
            }
            $object->nullableChildren = $values_2;
            unset($data['nullableChildren']);
        }
        if (\array_key_exists('lists', $data)) {
            $values_3 = [];
            foreach ($data['lists'] as $value_7) {
                if (null === $value_7) {
                    $values_3[] = null;
                    continue;
                }
                $values_4 = [];
                foreach ($value_7 as $value_8) {
                    $values_4[] = $value_8;
                }
                $values_3[] = $values_4;
            }
            $object->lists = $values_3;
            unset($data['lists']);
        }
        foreach ($data as $key_2 => $value_9) {
            if (preg_match('/.*/', (string) $key_2)) {
                $object[$key_2] = $value_9;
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
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Jane\Component\OpenApi31\Tests\Expected\NullHandling\Model\Thing::class, 'reqNullable');
        }
        $value = $data->reqNullable;
        if (is_string($data->reqNullable)) {
            $value = $data->reqNullable;
        } elseif (is_null($data->reqNullable)) {
            $value = $data->reqNullable;
        }
        $dataArray['reqNullable'] = $value;
        if (!array_key_exists('when', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Jane\Component\OpenApi31\Tests\Expected\NullHandling\Model\Thing::class, 'when');
        }
        $dataArray['when'] = $data->when->format('000000' === $data->when->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        if (array_key_exists('oneOfChild', get_object_vars($data)) && null !== ($data->oneOfChild ?? null)) {
            $value_1 = $data->oneOfChild;
            if (is_object($data->oneOfChild)) {
                $normalized = $this->normalizer->normalize($data->oneOfChild, 'json', $ownValidationContext);
                $value_1 = \is_iterable($normalized) ? new \Jane\Component\OpenApi31\Tests\Expected\NullHandling\Runtime\JsonObject($normalized) : $normalized;
            } elseif (is_null($data->oneOfChild)) {
                $value_1 = $data->oneOfChild;
            }
            $dataArray['oneOfChild'] = $value_1;
        }
        if (array_key_exists('anyOfChild', get_object_vars($data)) && null !== ($data->anyOfChild ?? null)) {
            $value_2 = $data->anyOfChild;
            if (is_object($data->anyOfChild)) {
                $normalized_1 = $this->normalizer->normalize($data->anyOfChild, 'json', $ownValidationContext);
                $value_2 = \is_iterable($normalized_1) ? new \Jane\Component\OpenApi31\Tests\Expected\NullHandling\Runtime\JsonObject($normalized_1) : $normalized_1;
            } elseif (is_null($data->anyOfChild)) {
                $value_2 = $data->anyOfChild;
            }
            $dataArray['anyOfChild'] = $value_2;
        }
        if (array_key_exists('anything', get_object_vars($data)) && null !== ($data->anything ?? null)) {
            $dataArray['anything'] = $data->anything;
        }
        if (array_key_exists('enumWithNull', get_object_vars($data)) && null !== ($data->enumWithNull ?? null)) {
            $dataArray['enumWithNull'] = $data->enumWithNull;
        }
        if (array_key_exists('nullableEnum', get_object_vars($data)) && null !== ($data->nullableEnum ?? null)) {
            $dataArray['nullableEnum'] = $data->nullableEnum->value;
        }
        if (array_key_exists('nullableMap', get_object_vars($data)) && null !== ($data->nullableMap ?? null)) {
            $value_3 = $data->nullableMap;
            if (is_iterable($data->nullableMap)) {
                $values = new \Jane\Component\OpenApi31\Tests\Expected\NullHandling\Runtime\JsonObject();
                foreach ($data->nullableMap as $key => $value_4) {
                    $values[$key] = $value_4;
                }
                $value_3 = $values;
            } elseif (is_null($data->nullableMap)) {
                $value_3 = $data->nullableMap;
            }
            $dataArray['nullableMap'] = $value_3;
        }
        if (array_key_exists('bareObject', get_object_vars($data)) && null !== ($data->bareObject ?? null)) {
            $values_1 = new \Jane\Component\OpenApi31\Tests\Expected\NullHandling\Runtime\JsonObject();
            foreach ($data->bareObject as $key_1 => $value_5) {
                $values_1[$key_1] = $value_5;
            }
            $dataArray['bareObject'] = $values_1;
        }
        if (array_key_exists('nullableChildren', get_object_vars($data)) && null !== ($data->nullableChildren ?? null)) {
            $values_2 = [];
            foreach ($data->nullableChildren as $value_6) {
                $normalized_2 = $value_6 === null ? null : $this->normalizer->normalize($value_6, 'json', $nestedContext);
                $values_2[] = \is_iterable($normalized_2) ? new \Jane\Component\OpenApi31\Tests\Expected\NullHandling\Runtime\JsonObject($normalized_2) : $normalized_2;
            }
            $dataArray['nullableChildren'] = $values_2;
        }
        if (array_key_exists('lists', get_object_vars($data)) && null !== ($data->lists ?? null)) {
            $values_3 = [];
            foreach ($data->lists as $value_7) {
                $values_4 = null;
                if (null !== $value_7) {
                    $values_4 = [];
                    foreach ($value_7 as $value_8) {
                        $values_4[] = $value_8;
                    }
                }
                $values_3[] = $values_4;
            }
            $dataArray['lists'] = $values_3;
        }
        foreach ($data->additionalPropertyEntries() as $key_2 => $value_9) {
            if (preg_match('/.*/', (string) $key_2)) {
                $dataArray[$key_2] = $value_9;
            }
        }
        if (!($context['skip_validation'] ?? false)) {
            $this->validate($dataArray, $this->getValidationConstraint(\Jane\Component\OpenApi31\Tests\Expected\NullHandling\Validator\ThingConstraint::class, static fn() => new \Jane\Component\OpenApi31\Tests\Expected\NullHandling\Validator\ThingConstraint()));
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Jane\Component\OpenApi31\Tests\Expected\NullHandling\Model\Thing::class => false];
    }
}