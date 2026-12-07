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
class BookingPaymentSourceOneOf0Normalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Model\BookingPaymentSourceOneOf0::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Model\BookingPaymentSourceOneOf0::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Model\BookingPaymentSourceOneOf0();
        if (null === $data || false === \is_array($data)) {
            if (!($context['skip_validation'] ?? false)) {
                $this->validate($data, $this->getValidationConstraint(\Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Validator\BookingPaymentSourceOneOf0Constraint::class, static fn() => new \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Validator\BookingPaymentSourceOneOf0Constraint()));
            }
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Model\BookingPaymentSourceOneOf0::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (!($context['skip_validation'] ?? false)) {
            $this->validate($data, $this->getValidationConstraint(\Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Validator\BookingPaymentSourceOneOf0Constraint::class, static fn() => new \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Validator\BookingPaymentSourceOneOf0Constraint()));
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
        if (\array_key_exists('cvc', $data)) {
            $object->cvc = $data['cvc'];
            unset($data['cvc']);
        }
        if (\array_key_exists('exp_month', $data)) {
            $object->expMonth = $data['exp_month'];
            unset($data['exp_month']);
        }
        if (\array_key_exists('exp_year', $data)) {
            $object->expYear = $data['exp_year'];
            unset($data['exp_year']);
        }
        if (\array_key_exists('address_line1', $data)) {
            $object->addressLine1 = $data['address_line1'];
            unset($data['address_line1']);
        }
        if (\array_key_exists('address_line2', $data)) {
            $object->addressLine2 = $data['address_line2'];
            unset($data['address_line2']);
        }
        if (\array_key_exists('address_city', $data)) {
            $object->addressCity = $data['address_city'];
            unset($data['address_city']);
        }
        if (\array_key_exists('address_country', $data)) {
            $object->addressCountry = $data['address_country'];
            unset($data['address_country']);
        }
        if (\array_key_exists('address_post_code', $data)) {
            $object->addressPostCode = $data['address_post_code'];
            unset($data['address_post_code']);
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
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Model\BookingPaymentSourceOneOf0::class, 'name');
        }
        $dataArray['name'] = $data->name;
        if (!array_key_exists('number', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Model\BookingPaymentSourceOneOf0::class, 'number');
        }
        $dataArray['number'] = $data->number;
        if (!array_key_exists('cvc', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Model\BookingPaymentSourceOneOf0::class, 'cvc');
        }
        $dataArray['cvc'] = $data->cvc;
        if (!array_key_exists('expMonth', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Model\BookingPaymentSourceOneOf0::class, 'expMonth');
        }
        $dataArray['exp_month'] = $data->expMonth;
        if (!array_key_exists('expYear', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Model\BookingPaymentSourceOneOf0::class, 'expYear');
        }
        $dataArray['exp_year'] = $data->expYear;
        if (array_key_exists('addressLine1', get_object_vars($data)) && null !== ($data->addressLine1 ?? null)) {
            $dataArray['address_line1'] = $data->addressLine1;
        }
        if (array_key_exists('addressLine2', get_object_vars($data)) && null !== ($data->addressLine2 ?? null)) {
            $dataArray['address_line2'] = $data->addressLine2;
        }
        if (array_key_exists('addressCity', get_object_vars($data)) && null !== ($data->addressCity ?? null)) {
            $dataArray['address_city'] = $data->addressCity;
        }
        if (!array_key_exists('addressCountry', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Model\BookingPaymentSourceOneOf0::class, 'addressCountry');
        }
        $dataArray['address_country'] = $data->addressCountry;
        if (array_key_exists('addressPostCode', get_object_vars($data)) && null !== ($data->addressPostCode ?? null)) {
            $dataArray['address_post_code'] = $data->addressPostCode;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value;
            }
        }
        if (!($context['skip_validation'] ?? false)) {
            $this->validate($dataArray, $this->getValidationConstraint(\Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Validator\BookingPaymentSourceOneOf0Constraint::class, static fn() => new \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Validator\BookingPaymentSourceOneOf0Constraint()));
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Model\BookingPaymentSourceOneOf0::class => false];
    }
}