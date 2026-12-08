<?php

namespace Jane\Component\OpenApi31\Tests\Expected\Museum\Normalizer;

use Jane\Component\JsonSchemaRuntime\Reference;
use Jane\Component\OpenApi31\Tests\Expected\Museum\Runtime\Normalizer\CheckArray;
use Jane\Component\OpenApi31\Tests\Expected\Museum\Runtime\Normalizer\ValidatorTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;
class SpecialEventFieldsNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Jane\Component\OpenApi31\Tests\Expected\Museum\Model\SpecialEventFields::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Jane\Component\OpenApi31\Tests\Expected\Museum\Model\SpecialEventFields::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Jane\Component\OpenApi31\Tests\Expected\Museum\Model\SpecialEventFields();
        if (null === $data || false === \is_array($data)) {
            if (!($context['skip_validation'] ?? false)) {
                $this->validate($data, $this->getValidationConstraint(\Jane\Component\OpenApi31\Tests\Expected\Museum\Validator\SpecialEventFieldsConstraint::class, static fn() => new \Jane\Component\OpenApi31\Tests\Expected\Museum\Validator\SpecialEventFieldsConstraint()));
            }
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Jane\Component\OpenApi31\Tests\Expected\Museum\Model\SpecialEventFields::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (!($context['skip_validation'] ?? false)) {
            $this->validate($data, $this->getValidationConstraint(\Jane\Component\OpenApi31\Tests\Expected\Museum\Validator\SpecialEventFieldsConstraint::class, static fn() => new \Jane\Component\OpenApi31\Tests\Expected\Museum\Validator\SpecialEventFieldsConstraint()));
        }
        if (\array_key_exists('price', $data) && \is_int($data['price'])) {
            $data['price'] = (float) $data['price'];
        }
        if (\array_key_exists('name', $data)) {
            $object->name = $data['name'];
            unset($data['name']);
        }
        if (\array_key_exists('location', $data)) {
            $object->location = $data['location'];
            unset($data['location']);
        }
        if (\array_key_exists('eventDescription', $data)) {
            $object->eventDescription = $data['eventDescription'];
            unset($data['eventDescription']);
        }
        if (\array_key_exists('dates', $data)) {
            $values = [];
            foreach ($data['dates'] as $value) {
                $date = \DateTime::createFromFormat('Y-m-d', $value);
                if (false === $date) {
                    throw new \Jane\Component\OpenApi31\Tests\Expected\Museum\Runtime\Normalizer\InvalidDateException($value, 'Y-m-d');
                }
                $values[] = $date->setTime(0, 0, 0);
            }
            $object->dates = $values;
            unset($data['dates']);
        }
        if (\array_key_exists('price', $data)) {
            $object->price = $data['price'];
            unset($data['price']);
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
        if (array_key_exists('name', get_object_vars($data)) && null !== ($data->name ?? null)) {
            $dataArray['name'] = $data->name;
        }
        if (array_key_exists('location', get_object_vars($data)) && null !== ($data->location ?? null)) {
            $dataArray['location'] = $data->location;
        }
        if (array_key_exists('eventDescription', get_object_vars($data)) && null !== ($data->eventDescription ?? null)) {
            $dataArray['eventDescription'] = $data->eventDescription;
        }
        if (array_key_exists('dates', get_object_vars($data)) && null !== ($data->dates ?? null)) {
            $values = [];
            foreach ($data->dates as $value) {
                $values[] = $value->format('Y-m-d');
            }
            $dataArray['dates'] = $values;
        }
        if (array_key_exists('price', get_object_vars($data)) && null !== ($data->price ?? null)) {
            $dataArray['price'] = $data->price;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value_1) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_1;
            }
        }
        if (!($context['skip_validation'] ?? false)) {
            $this->validate($dataArray, $this->getValidationConstraint(\Jane\Component\OpenApi31\Tests\Expected\Museum\Validator\SpecialEventFieldsConstraint::class, static fn() => new \Jane\Component\OpenApi31\Tests\Expected\Museum\Validator\SpecialEventFieldsConstraint()));
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Jane\Component\OpenApi31\Tests\Expected\Museum\Model\SpecialEventFields::class => false];
    }
}