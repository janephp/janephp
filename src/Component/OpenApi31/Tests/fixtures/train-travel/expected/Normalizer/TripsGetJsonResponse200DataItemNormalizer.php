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
class TripsGetJsonResponse200DataItemNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Model\TripsGetJsonResponse200DataItem::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Model\TripsGetJsonResponse200DataItem::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Model\TripsGetJsonResponse200DataItem();
        if (null === $data || false === \is_array($data)) {
            if (!($context['skip_validation'] ?? false)) {
                $this->validate($data, $this->getValidationConstraint(\Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Validator\TripsGetJsonResponse200DataItemConstraint::class, static fn() => new \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Validator\TripsGetJsonResponse200DataItemConstraint()));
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
            $this->validate($data, $this->getValidationConstraint(\Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Validator\TripsGetJsonResponse200DataItemConstraint::class, static fn() => new \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Validator\TripsGetJsonResponse200DataItemConstraint()));
        }
        if (\array_key_exists('price', $data) && \is_int($data['price'])) {
            $data['price'] = (float) $data['price'];
        }
        if (\array_key_exists('bicycles_allowed', $data) && \is_int($data['bicycles_allowed'])) {
            $data['bicycles_allowed'] = (bool) $data['bicycles_allowed'];
        }
        if (\array_key_exists('dogs_allowed', $data) && \is_int($data['dogs_allowed'])) {
            $data['dogs_allowed'] = (bool) $data['dogs_allowed'];
        }
        if (\array_key_exists('id', $data)) {
            $object->id = $data['id'];
            unset($data['id']);
        }
        if (\array_key_exists('origin', $data)) {
            $object->origin = $data['origin'];
            unset($data['origin']);
        }
        if (\array_key_exists('destination', $data)) {
            $object->destination = $data['destination'];
            unset($data['destination']);
        }
        if (\array_key_exists('departure_time', $data)) {
            $date = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['departure_time']);
            if (false === $date) {
                if (is_string($data['departure_time']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['departure_time'])) {
                    try {
                        $date = new \DateTime($data['departure_time']);
                    } catch (\Exception) {
                        throw new \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Runtime\Normalizer\InvalidDateException($data['departure_time'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Runtime\Normalizer\InvalidDateException($data['departure_time'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->departureTime = $date;
            unset($data['departure_time']);
        }
        if (\array_key_exists('arrival_time', $data)) {
            $date_1 = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['arrival_time']);
            if (false === $date_1) {
                if (is_string($data['arrival_time']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['arrival_time'])) {
                    try {
                        $date_1 = new \DateTime($data['arrival_time']);
                    } catch (\Exception) {
                        throw new \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Runtime\Normalizer\InvalidDateException($data['arrival_time'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Runtime\Normalizer\InvalidDateException($data['arrival_time'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->arrivalTime = $date_1;
            unset($data['arrival_time']);
        }
        if (\array_key_exists('operator', $data)) {
            $object->operator = $data['operator'];
            unset($data['operator']);
        }
        if (\array_key_exists('price', $data)) {
            $object->price = $data['price'];
            unset($data['price']);
        }
        if (\array_key_exists('bicycles_allowed', $data)) {
            $object->bicyclesAllowed = $data['bicycles_allowed'];
            unset($data['bicycles_allowed']);
        }
        if (\array_key_exists('dogs_allowed', $data)) {
            $object->dogsAllowed = $data['dogs_allowed'];
            unset($data['dogs_allowed']);
        }
        if (\array_key_exists('self', $data)) {
            $object->self = $data['self'];
            unset($data['self']);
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
        if (array_key_exists('id', get_object_vars($data)) && null !== ($data->id ?? null)) {
            $dataArray['id'] = $data->id;
        }
        if (array_key_exists('origin', get_object_vars($data)) && null !== ($data->origin ?? null)) {
            $dataArray['origin'] = $data->origin;
        }
        if (array_key_exists('destination', get_object_vars($data)) && null !== ($data->destination ?? null)) {
            $dataArray['destination'] = $data->destination;
        }
        if (array_key_exists('departureTime', get_object_vars($data)) && null !== ($data->departureTime ?? null)) {
            $dataArray['departure_time'] = $data->departureTime->format('000000' === $data->departureTime->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (array_key_exists('arrivalTime', get_object_vars($data)) && null !== ($data->arrivalTime ?? null)) {
            $dataArray['arrival_time'] = $data->arrivalTime->format('000000' === $data->arrivalTime->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (array_key_exists('operator', get_object_vars($data)) && null !== ($data->operator ?? null)) {
            $dataArray['operator'] = $data->operator;
        }
        if (array_key_exists('price', get_object_vars($data)) && null !== ($data->price ?? null)) {
            $dataArray['price'] = $data->price;
        }
        if (array_key_exists('bicyclesAllowed', get_object_vars($data)) && null !== ($data->bicyclesAllowed ?? null)) {
            $dataArray['bicycles_allowed'] = $data->bicyclesAllowed;
        }
        if (array_key_exists('dogsAllowed', get_object_vars($data)) && null !== ($data->dogsAllowed ?? null)) {
            $dataArray['dogs_allowed'] = $data->dogsAllowed;
        }
        if (array_key_exists('self', get_object_vars($data)) && null !== ($data->self ?? null)) {
            $dataArray['self'] = $data->self;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value;
            }
        }
        if (!($context['skip_validation'] ?? false)) {
            $this->validate($dataArray, $this->getValidationConstraint(\Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Validator\TripsGetJsonResponse200DataItemConstraint::class, static fn() => new \Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Validator\TripsGetJsonResponse200DataItemConstraint()));
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Jane\Component\OpenApi31\Tests\Expected\TrainTravel\Model\TripsGetJsonResponse200DataItem::class => false];
    }
}