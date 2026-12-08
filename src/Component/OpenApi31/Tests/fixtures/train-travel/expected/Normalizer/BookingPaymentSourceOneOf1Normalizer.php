<?php

namespace Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Normalizer;

use Jane\Component\JsonSchemaRuntime\Reference;
use Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Runtime\Normalizer\CheckArray;
use Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Runtime\Normalizer\ValidatorTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;
class BookingPaymentSourceOneOf1Normalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Model\BookingPaymentSourceOneOf1::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Model\BookingPaymentSourceOneOf1::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Model\BookingPaymentSourceOneOf1();
        if (null === $data || false === \is_array($data)) {
            if (!($context['skip_validation'] ?? false)) {
                $this->validate($data, $this->getValidationConstraint(\Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Validator\BookingPaymentSourceOneOf1Constraint::class, static fn() => new \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Validator\BookingPaymentSourceOneOf1Constraint()));
            }
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Model\BookingPaymentSourceOneOf1::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (!($context['skip_validation'] ?? false)) {
            $this->validate($data, $this->getValidationConstraint(\Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Validator\BookingPaymentSourceOneOf1Constraint::class, static fn() => new \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Validator\BookingPaymentSourceOneOf1Constraint()));
        }
        if (\array_key_exists('object', $data)) {
            $object->object = $data['object'];
            unset($data['object']);
        }
        if (\array_key_exists('name', $data)) {
            $object->name = $data['name'];
            unset($data['name']);
        }
        if (\array_key_exists('number', $data)) {
            $object->number = $data['number'];
            unset($data['number']);
        }
        if (\array_key_exists('sort_code', $data)) {
            $object->sortCode = $data['sort_code'];
            unset($data['sort_code']);
        }
        if (\array_key_exists('account_type', $data)) {
            $object->accountType = $data['account_type'];
            unset($data['account_type']);
        }
        if (\array_key_exists('bank_name', $data)) {
            $object->bankName = $data['bank_name'];
            unset($data['bank_name']);
        }
        if (\array_key_exists('country', $data)) {
            $object->country = $data['country'];
            unset($data['country']);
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
        if (array_key_exists('object', get_object_vars($data)) && null !== ($data->object ?? null)) {
            $dataArray['object'] = $data->object;
        }
        if (!array_key_exists('name', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Model\BookingPaymentSourceOneOf1::class, 'name');
        }
        $dataArray['name'] = $data->name;
        if (!array_key_exists('number', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Model\BookingPaymentSourceOneOf1::class, 'number');
        }
        $dataArray['number'] = $data->number;
        if (array_key_exists('sortCode', get_object_vars($data)) && null !== ($data->sortCode ?? null)) {
            $dataArray['sort_code'] = $data->sortCode;
        }
        if (!array_key_exists('accountType', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Model\BookingPaymentSourceOneOf1::class, 'accountType');
        }
        $dataArray['account_type'] = $data->accountType;
        if (!array_key_exists('bankName', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Model\BookingPaymentSourceOneOf1::class, 'bankName');
        }
        $dataArray['bank_name'] = $data->bankName;
        if (!array_key_exists('country', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Model\BookingPaymentSourceOneOf1::class, 'country');
        }
        $dataArray['country'] = $data->country;
        foreach ($data->additionalPropertyEntries() as $key => $value) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value;
            }
        }
        if (!($context['skip_validation'] ?? false)) {
            $this->validate($dataArray, $this->getValidationConstraint(\Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Validator\BookingPaymentSourceOneOf1Constraint::class, static fn() => new \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Validator\BookingPaymentSourceOneOf1Constraint()));
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Model\BookingPaymentSourceOneOf1::class => false];
    }
}