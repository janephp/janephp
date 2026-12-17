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
class BookingsBookingIdPaymentPostResponse200Normalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Model\BookingsBookingIdPaymentPostResponse200::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Model\BookingsBookingIdPaymentPostResponse200::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Model\BookingsBookingIdPaymentPostResponse200();
        if (null === $data || false === \is_array($data)) {
            if (!($context['skip_validation'] ?? false)) {
                $this->validate($data, $this->getValidationConstraint(\Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Validator\BookingsBookingIdPaymentPostResponse200Constraint::class, static fn() => new \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Validator\BookingsBookingIdPaymentPostResponse200Constraint()));
            }
            return $object;
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (!($context['skip_validation'] ?? false)) {
            $this->validate($data, $this->getValidationConstraint(\Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Validator\BookingsBookingIdPaymentPostResponse200Constraint::class, static fn() => new \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Validator\BookingsBookingIdPaymentPostResponse200Constraint()));
        }
        if (\array_key_exists('amount', $data) && \is_int($data['amount'])) {
            $data['amount'] = (float) $data['amount'];
        }
        $ownValidationContext = ['skip_validation' => $context['caller_skip_validation'] ?? $context['skip_validation'] ?? false] + $context;
        if (\array_key_exists('id', $data)) {
            $object->id = $data['id'];
            unset($data['id']);
        }
        if (\array_key_exists('amount', $data)) {
            $object->amount = $data['amount'];
            unset($data['amount']);
        }
        if (\array_key_exists('currency', $data)) {
            $object->currency = $data['currency'];
            unset($data['currency']);
        }
        if (\array_key_exists('source', $data)) {
            $value = $data['source'];
            if ((is_array($data['source']) and \array_key_exists('name', $data['source']) and \array_key_exists('number', $data['source']) and \array_key_exists('cvc', $data['source']) and \array_key_exists('exp_month', $data['source']) and \array_key_exists('exp_year', $data['source']) and \array_key_exists('address_country', $data['source'])) && ($data['source']['object'] ?? null) === 'card') {
                $value = $this->denormalizer->denormalize($data['source'], \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Model\BookingPaymentSourceOneOf0::class, 'json', $ownValidationContext);
            } elseif ((is_array($data['source']) and \array_key_exists('name', $data['source']) and \array_key_exists('number', $data['source']) and (\array_key_exists('account_type', $data['source']) and ($data['source']['account_type'] == 'individual' or $data['source']['account_type'] == 'company')) and \array_key_exists('bank_name', $data['source']) and \array_key_exists('country', $data['source'])) && ($data['source']['object'] ?? null) === 'bank_account') {
                $value = $this->denormalizer->denormalize($data['source'], \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Model\BookingPaymentSourceOneOf1::class, 'json', $ownValidationContext);
            }
            $object->source = $value;
            unset($data['source']);
        }
        if (\array_key_exists('status', $data)) {
            $object->status = $data['status'];
            unset($data['status']);
        }
        if (\array_key_exists('links', $data)) {
            $object->links = $this->denormalizer->denormalize($data['links'], \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Model\LinksBooking::class, 'json', $ownValidationContext);
            unset($data['links']);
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
        $ownValidationContext = ['skip_validation' => $context['caller_skip_validation'] ?? $context['skip_validation'] ?? false] + $context;
        if (array_key_exists('amount', get_object_vars($data)) && null !== ($data->amount ?? null)) {
            $dataArray['amount'] = $data->amount;
        }
        if (array_key_exists('currency', get_object_vars($data)) && null !== ($data->currency ?? null)) {
            $dataArray['currency'] = $data->currency;
        }
        if (array_key_exists('source', get_object_vars($data)) && null !== ($data->source ?? null)) {
            $value = $data->source;
            if (is_object($data->source)) {
                $normalized = $this->normalizer->normalize($data->source, 'json', $ownValidationContext);
                $value = \is_iterable($normalized) ? new \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Runtime\JsonObject($normalized) : $normalized;
            } elseif (is_object($data->source)) {
                $normalized_1 = $this->normalizer->normalize($data->source, 'json', $ownValidationContext);
                $value = \is_iterable($normalized_1) ? new \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Runtime\JsonObject($normalized_1) : $normalized_1;
            }
            $dataArray['source'] = $value;
        }
        if (array_key_exists('links', get_object_vars($data)) && null !== ($data->links ?? null)) {
            $normalized_2 = $this->normalizer->normalize($data->links, 'json', $ownValidationContext);
            $dataArray['links'] = \is_iterable($normalized_2) ? new \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Runtime\JsonObject($normalized_2) : $normalized_2;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value_1) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_1;
            }
        }
        if (!($context['skip_validation'] ?? false)) {
            $this->validate($dataArray, $this->getValidationConstraint(\Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Validator\BookingsBookingIdPaymentPostResponse200Constraint::class, static fn() => new \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Validator\BookingsBookingIdPaymentPostResponse200Constraint()));
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Model\BookingsBookingIdPaymentPostResponse200::class => false];
    }
}