<?php

namespace Jane\Component\JsonSchema\Tests\Expected\DefaultTypeMismatch\Normalizer;

use Jane\Component\JsonSchemaRuntime\Reference;
use Jane\Component\JsonSchema\Tests\Expected\DefaultTypeMismatch\Runtime\Normalizer\CheckArray;
use Jane\Component\JsonSchema\Tests\Expected\DefaultTypeMismatch\Runtime\Normalizer\ValidatorTrait;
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
        return $type === \Jane\Component\JsonSchema\Tests\Expected\DefaultTypeMismatch\Model\Test::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return $data instanceof \Jane\Component\JsonSchema\Tests\Expected\DefaultTypeMismatch\Model\Test;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Jane\Component\JsonSchema\Tests\Expected\DefaultTypeMismatch\Model\Test();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Jane\Component\JsonSchema\Tests\Expected\DefaultTypeMismatch\Model\Test::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('numberWithInteger', $data) && \is_int($data['numberWithInteger'])) {
            $data['numberWithInteger'] = (float) $data['numberWithInteger'];
        }
        if (\array_key_exists('booleanWithString', $data) && \is_int($data['booleanWithString'])) {
            $data['booleanWithString'] = (bool) $data['booleanWithString'];
        }
        if (\array_key_exists('booleanWithStringFalse', $data) && \is_int($data['booleanWithStringFalse'])) {
            $data['booleanWithStringFalse'] = (bool) $data['booleanWithStringFalse'];
        }
        if (\array_key_exists('dateTime', $data)) {
            $date = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['dateTime']);
            if (false === $date) {
                if (is_string($data['dateTime']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['dateTime'])) {
                    try {
                        $date = new \DateTime($data['dateTime']);
                    } catch (\Exception) {
                        throw new \Jane\Component\JsonSchema\Tests\Expected\DefaultTypeMismatch\Runtime\Normalizer\InvalidDateException($data['dateTime'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Jane\Component\JsonSchema\Tests\Expected\DefaultTypeMismatch\Runtime\Normalizer\InvalidDateException($data['dateTime'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->dateTime = $date;
        }
        if (\array_key_exists('date', $data)) {
            $date_1 = \DateTime::createFromFormat('Y-m-d', $data['date']);
            if (false === $date_1) {
                throw new \Jane\Component\JsonSchema\Tests\Expected\DefaultTypeMismatch\Runtime\Normalizer\InvalidDateException($data['date'], 'Y-m-d');
            }
            $object->date = $date_1->setTime(0, 0, 0);
        }
        if (\array_key_exists('status', $data)) {
            $object->status = \Jane\Component\JsonSchema\Tests\Expected\DefaultTypeMismatch\Model\Status::from($data['status']);
        }
        if (\array_key_exists('statusWithDefault', $data)) {
            $object->statusWithDefault = \Jane\Component\JsonSchema\Tests\Expected\DefaultTypeMismatch\Model\TestStatusWithDefault::from($data['statusWithDefault']);
        }
        if (\array_key_exists('statusWithUnknownDefault', $data)) {
            $object->statusWithUnknownDefault = \Jane\Component\JsonSchema\Tests\Expected\DefaultTypeMismatch\Model\TestStatusWithUnknownDefault::from($data['statusWithUnknownDefault']);
        }
        if (\array_key_exists('priority', $data)) {
            $object->priority = \Jane\Component\JsonSchema\Tests\Expected\DefaultTypeMismatch\Model\TestPriority::from($data['priority']);
        }
        if (\array_key_exists('integerWithString', $data)) {
            $object->integerWithString = $data['integerWithString'];
        }
        if (\array_key_exists('integerWithNumericString', $data)) {
            $object->integerWithNumericString = $data['integerWithNumericString'];
        }
        if (\array_key_exists('booleanWithString', $data)) {
            $object->booleanWithString = $data['booleanWithString'];
        }
        if (\array_key_exists('booleanWithStringFalse', $data)) {
            $object->booleanWithStringFalse = $data['booleanWithStringFalse'];
        }
        if (\array_key_exists('numberWithInteger', $data)) {
            $object->numberWithInteger = $data['numberWithInteger'];
        }
        if (\array_key_exists('stringWithBoolean', $data)) {
            $object->stringWithBoolean = $data['stringWithBoolean'];
        }
        if (\array_key_exists('requiredWithDefault', $data)) {
            $object->requiredWithDefault = $data['requiredWithDefault'];
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('dateTime', get_object_vars($data)) && null !== ($data->dateTime ?? null)) {
            $dataArray['dateTime'] = $data->dateTime->format('000000' === $data->dateTime->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (array_key_exists('date', get_object_vars($data)) && null !== ($data->date ?? null)) {
            $dataArray['date'] = $data->date->format('Y-m-d');
        }
        if (array_key_exists('status', get_object_vars($data)) && null !== ($data->status ?? null) && $data->status !== \Jane\Component\JsonSchema\Tests\Expected\DefaultTypeMismatch\Model\Status::Active) {
            $dataArray['status'] = $data->status->value;
        }
        if (array_key_exists('statusWithDefault', get_object_vars($data)) && null !== ($data->statusWithDefault ?? null) && $data->statusWithDefault !== \Jane\Component\JsonSchema\Tests\Expected\DefaultTypeMismatch\Model\TestStatusWithDefault::Inactive) {
            $dataArray['statusWithDefault'] = $data->statusWithDefault->value;
        }
        if (array_key_exists('statusWithUnknownDefault', get_object_vars($data)) && null !== ($data->statusWithUnknownDefault ?? null)) {
            $dataArray['statusWithUnknownDefault'] = $data->statusWithUnknownDefault->value;
        }
        if (array_key_exists('priority', get_object_vars($data)) && null !== ($data->priority ?? null) && $data->priority !== \Jane\Component\JsonSchema\Tests\Expected\DefaultTypeMismatch\Model\TestPriority::Value2) {
            $dataArray['priority'] = $data->priority->value;
        }
        if (array_key_exists('integerWithString', get_object_vars($data)) && null !== ($data->integerWithString ?? null)) {
            $dataArray['integerWithString'] = $data->integerWithString;
        }
        if (array_key_exists('integerWithNumericString', get_object_vars($data)) && null !== ($data->integerWithNumericString ?? null) && $data->integerWithNumericString !== 42) {
            $dataArray['integerWithNumericString'] = $data->integerWithNumericString;
        }
        if (array_key_exists('booleanWithString', get_object_vars($data)) && null !== ($data->booleanWithString ?? null)) {
            $dataArray['booleanWithString'] = $data->booleanWithString;
        }
        if (array_key_exists('booleanWithStringFalse', get_object_vars($data)) && null !== ($data->booleanWithStringFalse ?? null) && $data->booleanWithStringFalse !== false) {
            $dataArray['booleanWithStringFalse'] = $data->booleanWithStringFalse;
        }
        if (array_key_exists('numberWithInteger', get_object_vars($data)) && null !== ($data->numberWithInteger ?? null) && $data->numberWithInteger !== 1.0) {
            $dataArray['numberWithInteger'] = $data->numberWithInteger;
        }
        if (array_key_exists('stringWithBoolean', get_object_vars($data)) && null !== ($data->stringWithBoolean ?? null)) {
            $dataArray['stringWithBoolean'] = $data->stringWithBoolean;
        }
        if (!array_key_exists('requiredWithDefault', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Jane\Component\JsonSchema\Tests\Expected\DefaultTypeMismatch\Model\Test::class, 'requiredWithDefault');
        }
        $dataArray['requiredWithDefault'] = $data->requiredWithDefault;
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Jane\Component\JsonSchema\Tests\Expected\DefaultTypeMismatch\Model\Test::class => false];
    }
}