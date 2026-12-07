<?php

namespace Jane\Component\OpenApi31\Tests\Expected\NullableDate\Normalizer;

use Jane\Component\JsonSchemaRuntime\Reference;
use Jane\Component\OpenApi31\Tests\Expected\NullableDate\Runtime\Normalizer\CheckArray;
use Jane\Component\OpenApi31\Tests\Expected\NullableDate\Runtime\Normalizer\ValidatorTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;
class EventNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Jane\Component\OpenApi31\Tests\Expected\NullableDate\Model\Event::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Jane\Component\OpenApi31\Tests\Expected\NullableDate\Model\Event::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Jane\Component\OpenApi31\Tests\Expected\NullableDate\Model\Event();
        if (null === $data || false === \is_array($data)) {
            if (!($context['skip_validation'] ?? false)) {
                $this->validate($data, $this->getValidationConstraint(\Jane\Component\OpenApi31\Tests\Expected\NullableDate\Validator\EventConstraint::class, static fn() => new \Jane\Component\OpenApi31\Tests\Expected\NullableDate\Validator\EventConstraint()));
            }
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Jane\Component\OpenApi31\Tests\Expected\NullableDate\Model\Event::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (!($context['skip_validation'] ?? false)) {
            $this->validate($data, $this->getValidationConstraint(\Jane\Component\OpenApi31\Tests\Expected\NullableDate\Validator\EventConstraint::class, static fn() => new \Jane\Component\OpenApi31\Tests\Expected\NullableDate\Validator\EventConstraint()));
        }
        if (\array_key_exists('eventDate', $data) && $data['eventDate'] !== null) {
            $date = \DateTime::createFromFormat('Y-m-d', $data['eventDate']);
            if (false === $date) {
                throw new \Jane\Component\OpenApi31\Tests\Expected\NullableDate\Runtime\Normalizer\InvalidDateException($data['eventDate'], 'Y-m-d');
            }
            $object->eventDate = $date->setTime(0, 0, 0);
            unset($data['eventDate']);
        }
        elseif (\array_key_exists('eventDate', $data)) {
            $object->eventDate = null;
            unset($data['eventDate']);
        }
        if (\array_key_exists('createdAt', $data) && $data['createdAt'] !== null) {
            $date_1 = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['createdAt']);
            if (false === $date_1) {
                if (is_string($data['createdAt']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['createdAt'])) {
                    try {
                        $date_1 = new \DateTime($data['createdAt']);
                    } catch (\Exception) {
                        throw new \Jane\Component\OpenApi31\Tests\Expected\NullableDate\Runtime\Normalizer\InvalidDateException($data['createdAt'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Jane\Component\OpenApi31\Tests\Expected\NullableDate\Runtime\Normalizer\InvalidDateException($data['createdAt'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->createdAt = $date_1;
            unset($data['createdAt']);
        }
        elseif (\array_key_exists('createdAt', $data)) {
            $object->createdAt = null;
            unset($data['createdAt']);
        }
        if (\array_key_exists('updatedAt', $data)) {
            $date_2 = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['updatedAt']);
            if (false === $date_2) {
                if (is_string($data['updatedAt']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['updatedAt'])) {
                    try {
                        $date_2 = new \DateTime($data['updatedAt']);
                    } catch (\Exception) {
                        throw new \Jane\Component\OpenApi31\Tests\Expected\NullableDate\Runtime\Normalizer\InvalidDateException($data['updatedAt'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Jane\Component\OpenApi31\Tests\Expected\NullableDate\Runtime\Normalizer\InvalidDateException($data['updatedAt'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->updatedAt = $date_2;
            unset($data['updatedAt']);
        }
        if (\array_key_exists('plainDate', $data) && $data['plainDate'] !== null) {
            $value = $data['plainDate'];
            if (is_string($data['plainDate'])) {
                $value = $data['plainDate'];
            } elseif (is_null($data['plainDate'])) {
                $value = $data['plainDate'];
            }
            $object->plainDate = $value;
            unset($data['plainDate']);
        }
        elseif (\array_key_exists('plainDate', $data)) {
            $object->plainDate = null;
            unset($data['plainDate']);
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
        if (array_key_exists('eventDate', get_object_vars($data)) && null !== ($data->eventDate ?? null)) {
            $dataArray['eventDate'] = $data->eventDate?->format('Y-m-d');
        }
        if (!array_key_exists('createdAt', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Jane\Component\OpenApi31\Tests\Expected\NullableDate\Model\Event::class, 'createdAt');
        }
        $dataArray['createdAt'] = $data->createdAt?->format('000000' === $data->createdAt?->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        if (array_key_exists('updatedAt', get_object_vars($data)) && null !== ($data->updatedAt ?? null)) {
            $dataArray['updatedAt'] = $data->updatedAt->format('000000' === $data->updatedAt->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (array_key_exists('plainDate', get_object_vars($data)) && null !== ($data->plainDate ?? null)) {
            $value = $data->plainDate;
            if (is_string($data->plainDate)) {
                $value = $data->plainDate;
            } elseif (is_null($data->plainDate)) {
                $value = $data->plainDate;
            }
            $dataArray['plainDate'] = $value;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value_1) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_1;
            }
        }
        if (!($context['skip_validation'] ?? false)) {
            $this->validate($dataArray, $this->getValidationConstraint(\Jane\Component\OpenApi31\Tests\Expected\NullableDate\Validator\EventConstraint::class, static fn() => new \Jane\Component\OpenApi31\Tests\Expected\NullableDate\Validator\EventConstraint()));
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Jane\Component\OpenApi31\Tests\Expected\NullableDate\Model\Event::class => false];
    }
}