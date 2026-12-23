<?php

namespace Jane\Component\JsonSchema\Tests\Expected\NullHandling\Normalizer;

use Jane\Component\JsonSchemaRuntime\Reference;
use Jane\Component\JsonSchema\Tests\Expected\NullHandling\Runtime\Normalizer\CheckArray;
use Jane\Component\JsonSchema\Tests\Expected\NullHandling\Runtime\Normalizer\ValidatorTrait;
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
        return $type === \Jane\Component\JsonSchema\Tests\Expected\NullHandling\Model\Test::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return $data instanceof \Jane\Component\JsonSchema\Tests\Expected\NullHandling\Model\Test;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Jane\Component\JsonSchema\Tests\Expected\NullHandling\Model\Test();
        if (null === $data || false === \is_array($data)) {
            if (!($context['skip_validation'] ?? false)) {
                $this->validate($data, $this->getValidationConstraint(\Jane\Component\JsonSchema\Tests\Expected\NullHandling\Validator\TestConstraint::class, static fn() => new \Jane\Component\JsonSchema\Tests\Expected\NullHandling\Validator\TestConstraint()));
            }
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Jane\Component\JsonSchema\Tests\Expected\NullHandling\Model\Test::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (!($context['skip_validation'] ?? false)) {
            $this->validate($data, $this->getValidationConstraint(\Jane\Component\JsonSchema\Tests\Expected\NullHandling\Validator\TestConstraint::class, static fn() => new \Jane\Component\JsonSchema\Tests\Expected\NullHandling\Validator\TestConstraint()));
        }
        $nestedContext = ['skip_validation' => true] + $context + ['caller_skip_validation' => $context['skip_validation'] ?? false];
        $ownValidationContext = ['skip_validation' => $context['caller_skip_validation'] ?? $context['skip_validation'] ?? false] + $context;
        if (\array_key_exists('when', $data)) {
            $date = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['when']);
            if (false === $date) {
                if (is_string($data['when']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['when'])) {
                    try {
                        $date = new \DateTime($data['when']);
                    } catch (\Exception) {
                        throw new \Jane\Component\JsonSchema\Tests\Expected\NullHandling\Runtime\Normalizer\InvalidDateException($data['when'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Jane\Component\JsonSchema\Tests\Expected\NullHandling\Runtime\Normalizer\InvalidDateException($data['when'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->when = $date;
        }
        if (\array_key_exists('child', $data)) {
            $object->child = $this->denormalizer->denormalize($data['child'], \Jane\Component\JsonSchema\Tests\Expected\NullHandling\Model\Child::class, 'json', $nestedContext);
        }
        if (\array_key_exists('oneOfChild', $data) && $data['oneOfChild'] !== null) {
            $value = $data['oneOfChild'];
            if (is_array($data['oneOfChild']) and \array_key_exists('name', $data['oneOfChild'])) {
                $value = $this->denormalizer->denormalize($data['oneOfChild'], \Jane\Component\JsonSchema\Tests\Expected\NullHandling\Model\Child::class, 'json', $ownValidationContext);
            } elseif (is_null($data['oneOfChild'])) {
                $value = $data['oneOfChild'];
            }
            $object->oneOfChild = $value;
        }
        elseif (\array_key_exists('oneOfChild', $data)) {
            $object->oneOfChild = null;
        }
        if (\array_key_exists('anything', $data)) {
            $object->anything = $data['anything'];
        }
        if (\array_key_exists('enumWithNull', $data)) {
            $object->enumWithNull = $data['enumWithNull'];
        }
        if (\array_key_exists('nullableEnum', $data) && $data['nullableEnum'] !== null) {
            $object->nullableEnum = \Jane\Component\JsonSchema\Tests\Expected\NullHandling\Model\TestNullableEnum::from($data['nullableEnum']);
        }
        elseif (\array_key_exists('nullableEnum', $data)) {
            $object->nullableEnum = null;
        }
        if (\array_key_exists('nullableMap', $data) && $data['nullableMap'] !== null) {
            $value_1 = $data['nullableMap'];
            if (is_array($data['nullableMap'])) {
                $values = new \Jane\Component\JsonSchema\Tests\Expected\NullHandling\Runtime\JsonObject();
                foreach ($data['nullableMap'] as $key => $value_2) {
                    $values[$key] = $value_2;
                }
                $value_1 = $values;
            } elseif (is_null($data['nullableMap'])) {
                $value_1 = $data['nullableMap'];
            }
            $object->nullableMap = $value_1;
        }
        elseif (\array_key_exists('nullableMap', $data)) {
            $object->nullableMap = null;
        }
        if (\array_key_exists('bareObject', $data)) {
            $values_1 = new \Jane\Component\JsonSchema\Tests\Expected\NullHandling\Runtime\JsonObject();
            foreach ($data['bareObject'] as $key_1 => $value_3) {
                $values_1[$key_1] = $value_3;
            }
            $object->bareObject = $values_1;
        }
        if (\array_key_exists('lists', $data)) {
            $values_2 = [];
            foreach ($data['lists'] as $value_4) {
                $value_5 = $value_4;
                if (is_array($value_4) && $this->isOnlyNumericKeys($value_4)) {
                    $values_3 = [];
                    foreach ($value_4 as $value_6) {
                        $values_3[] = $value_6;
                    }
                    $value_5 = $values_3;
                } elseif (is_null($value_4)) {
                    $value_5 = $value_4;
                }
                $values_2[] = $value_5;
            }
            $object->lists = $values_2;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $nestedContext = ['skip_validation' => true] + $context + ['caller_skip_validation' => $context['skip_validation'] ?? false];
        $ownValidationContext = ['skip_validation' => $context['caller_skip_validation'] ?? $context['skip_validation'] ?? false] + $context;
        if (!array_key_exists('when', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Jane\Component\JsonSchema\Tests\Expected\NullHandling\Model\Test::class, 'when');
        }
        $dataArray['when'] = $data->when->format('000000' === $data->when->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        if (array_key_exists('child', get_object_vars($data)) && null !== ($data->child ?? null)) {
            $normalized = $this->normalizer->normalize($data->child, 'json', $nestedContext);
            $dataArray['child'] = \is_iterable($normalized) ? new \Jane\Component\JsonSchema\Tests\Expected\NullHandling\Runtime\JsonObject($normalized) : $normalized;
        }
        if (array_key_exists('oneOfChild', get_object_vars($data)) && null !== ($data->oneOfChild ?? null)) {
            $value = $data->oneOfChild;
            if (is_object($data->oneOfChild)) {
                $normalized_1 = $this->normalizer->normalize($data->oneOfChild, 'json', $ownValidationContext);
                $value = \is_iterable($normalized_1) ? new \Jane\Component\JsonSchema\Tests\Expected\NullHandling\Runtime\JsonObject($normalized_1) : $normalized_1;
            } elseif (is_null($data->oneOfChild)) {
                $value = $data->oneOfChild;
            }
            $dataArray['oneOfChild'] = $value;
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
            $value_1 = $data->nullableMap;
            if (is_iterable($data->nullableMap)) {
                $values = new \Jane\Component\JsonSchema\Tests\Expected\NullHandling\Runtime\JsonObject();
                foreach ($data->nullableMap as $key => $value_2) {
                    $values[$key] = $value_2;
                }
                $value_1 = $values;
            } elseif (is_null($data->nullableMap)) {
                $value_1 = $data->nullableMap;
            }
            $dataArray['nullableMap'] = $value_1;
        }
        if (array_key_exists('bareObject', get_object_vars($data)) && null !== ($data->bareObject ?? null)) {
            $values_1 = new \Jane\Component\JsonSchema\Tests\Expected\NullHandling\Runtime\JsonObject();
            foreach ($data->bareObject as $key_1 => $value_3) {
                $values_1[$key_1] = $value_3;
            }
            $dataArray['bareObject'] = $values_1;
        }
        if (array_key_exists('lists', get_object_vars($data)) && null !== ($data->lists ?? null)) {
            $values_2 = [];
            foreach ($data->lists as $value_4) {
                $value_5 = $value_4;
                if (is_array($value_4)) {
                    $values_3 = [];
                    foreach ($value_4 as $value_6) {
                        $values_3[] = $value_6;
                    }
                    $value_5 = $values_3;
                } elseif (is_null($value_4)) {
                    $value_5 = $value_4;
                }
                $values_2[] = $value_5;
            }
            $dataArray['lists'] = $values_2;
        }
        if (!($context['skip_validation'] ?? false)) {
            $this->validate($dataArray, $this->getValidationConstraint(\Jane\Component\JsonSchema\Tests\Expected\NullHandling\Validator\TestConstraint::class, static fn() => new \Jane\Component\JsonSchema\Tests\Expected\NullHandling\Validator\TestConstraint()));
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Jane\Component\JsonSchema\Tests\Expected\NullHandling\Model\Test::class => false];
    }
}