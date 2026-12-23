<?php

namespace Jane\Component\OpenApi31\Tests\Expected\NullableAllofInOneof\Normalizer;

use Jane\Component\JsonSchemaRuntime\Reference;
use Jane\Component\OpenApi31\Tests\Expected\NullableAllofInOneof\Runtime\Normalizer\CheckArray;
use Jane\Component\OpenApi31\Tests\Expected\NullableAllofInOneof\Runtime\Normalizer\ValidatorTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;
class ContainerNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Jane\Component\OpenApi31\Tests\Expected\NullableAllofInOneof\Model\Container::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Jane\Component\OpenApi31\Tests\Expected\NullableAllofInOneof\Model\Container::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Jane\Component\OpenApi31\Tests\Expected\NullableAllofInOneof\Model\Container();
        if (null === $data || false === \is_array($data)) {
            if (!($context['skip_validation'] ?? false)) {
                $this->validate($data, $this->getValidationConstraint(\Jane\Component\OpenApi31\Tests\Expected\NullableAllofInOneof\Validator\ContainerConstraint::class, static fn() => new \Jane\Component\OpenApi31\Tests\Expected\NullableAllofInOneof\Validator\ContainerConstraint()));
            }
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Jane\Component\OpenApi31\Tests\Expected\NullableAllofInOneof\Model\Container::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (!($context['skip_validation'] ?? false)) {
            $this->validate($data, $this->getValidationConstraint(\Jane\Component\OpenApi31\Tests\Expected\NullableAllofInOneof\Validator\ContainerConstraint::class, static fn() => new \Jane\Component\OpenApi31\Tests\Expected\NullableAllofInOneof\Validator\ContainerConstraint()));
        }
        $ownValidationContext = ['skip_validation' => $context['caller_skip_validation'] ?? $context['skip_validation'] ?? false] + $context;
        if (\array_key_exists('iconOneOf', $data) && $data['iconOneOf'] !== null) {
            $value = $data['iconOneOf'];
            if (is_array($data['iconOneOf'])) {
                $value = $this->denormalizer->denormalize($data['iconOneOf'], \Jane\Component\OpenApi31\Tests\Expected\NullableAllofInOneof\Model\Image::class, 'json', $ownValidationContext);
            } elseif (is_null($data['iconOneOf'])) {
                $value = $data['iconOneOf'];
            }
            $object->iconOneOf = $value;
            unset($data['iconOneOf']);
        }
        elseif (\array_key_exists('iconOneOf', $data)) {
            $object->iconOneOf = null;
            unset($data['iconOneOf']);
        }
        if (\array_key_exists('iconAnyOf', $data) && $data['iconAnyOf'] !== null) {
            $value_1 = $data['iconAnyOf'];
            if (is_array($data['iconAnyOf'])) {
                $value_1 = $this->denormalizer->denormalize($data['iconAnyOf'], \Jane\Component\OpenApi31\Tests\Expected\NullableAllofInOneof\Model\Image::class, 'json', $ownValidationContext);
            } elseif (is_null($data['iconAnyOf'])) {
                $value_1 = $data['iconAnyOf'];
            }
            $object->iconAnyOf = $value_1;
            unset($data['iconAnyOf']);
        }
        elseif (\array_key_exists('iconAnyOf', $data)) {
            $object->iconAnyOf = null;
            unset($data['iconAnyOf']);
        }
        foreach ($data as $key => $value_2) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value_2;
            }
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $ownValidationContext = ['skip_validation' => $context['caller_skip_validation'] ?? $context['skip_validation'] ?? false] + $context;
        if (array_key_exists('iconOneOf', get_object_vars($data)) && null !== ($data->iconOneOf ?? null)) {
            $value = $data->iconOneOf;
            if (is_object($data->iconOneOf)) {
                $normalized = $this->normalizer->normalize($data->iconOneOf, 'json', $ownValidationContext);
                $value = \is_iterable($normalized) ? new \Jane\Component\OpenApi31\Tests\Expected\NullableAllofInOneof\Runtime\JsonObject($normalized) : $normalized;
            } elseif (is_null($data->iconOneOf)) {
                $value = $data->iconOneOf;
            }
            $dataArray['iconOneOf'] = $value;
        }
        if (array_key_exists('iconAnyOf', get_object_vars($data)) && null !== ($data->iconAnyOf ?? null)) {
            $value_1 = $data->iconAnyOf;
            if (is_object($data->iconAnyOf)) {
                $normalized_1 = $this->normalizer->normalize($data->iconAnyOf, 'json', $ownValidationContext);
                $value_1 = \is_iterable($normalized_1) ? new \Jane\Component\OpenApi31\Tests\Expected\NullableAllofInOneof\Runtime\JsonObject($normalized_1) : $normalized_1;
            } elseif (is_null($data->iconAnyOf)) {
                $value_1 = $data->iconAnyOf;
            }
            $dataArray['iconAnyOf'] = $value_1;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value_2) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_2;
            }
        }
        if (!($context['skip_validation'] ?? false)) {
            $this->validate($dataArray, $this->getValidationConstraint(\Jane\Component\OpenApi31\Tests\Expected\NullableAllofInOneof\Validator\ContainerConstraint::class, static fn() => new \Jane\Component\OpenApi31\Tests\Expected\NullableAllofInOneof\Validator\ContainerConstraint()));
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Jane\Component\OpenApi31\Tests\Expected\NullableAllofInOneof\Model\Container::class => false];
    }
}