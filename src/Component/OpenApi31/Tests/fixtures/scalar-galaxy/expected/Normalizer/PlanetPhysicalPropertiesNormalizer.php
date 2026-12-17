<?php

namespace Jane\Component\OpenApi31\Tests\Expected\ScalarGalaxy\Normalizer;

use Jane\Component\JsonSchemaRuntime\Reference;
use Jane\Component\OpenApi31\Tests\Expected\ScalarGalaxy\Runtime\Normalizer\CheckArray;
use Jane\Component\OpenApi31\Tests\Expected\ScalarGalaxy\Runtime\Normalizer\ValidatorTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;
class PlanetPhysicalPropertiesNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Jane\Component\OpenApi31\Tests\Expected\ScalarGalaxy\Model\PlanetPhysicalProperties::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Jane\Component\OpenApi31\Tests\Expected\ScalarGalaxy\Model\PlanetPhysicalProperties::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Jane\Component\OpenApi31\Tests\Expected\ScalarGalaxy\Model\PlanetPhysicalProperties();
        if (null === $data || false === \is_array($data)) {
            if (!($context['skip_validation'] ?? false)) {
                $this->validate($data, $this->getValidationConstraint(\Jane\Component\OpenApi31\Tests\Expected\ScalarGalaxy\Validator\PlanetPhysicalPropertiesConstraint::class, static fn() => new \Jane\Component\OpenApi31\Tests\Expected\ScalarGalaxy\Validator\PlanetPhysicalPropertiesConstraint()));
            }
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Jane\Component\OpenApi31\Tests\Expected\ScalarGalaxy\Model\PlanetPhysicalProperties::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (!($context['skip_validation'] ?? false)) {
            $this->validate($data, $this->getValidationConstraint(\Jane\Component\OpenApi31\Tests\Expected\ScalarGalaxy\Validator\PlanetPhysicalPropertiesConstraint::class, static fn() => new \Jane\Component\OpenApi31\Tests\Expected\ScalarGalaxy\Validator\PlanetPhysicalPropertiesConstraint()));
        }
        if (\array_key_exists('mass', $data) && \is_int($data['mass'])) {
            $data['mass'] = (float) $data['mass'];
        }
        if (\array_key_exists('radius', $data) && \is_int($data['radius'])) {
            $data['radius'] = (float) $data['radius'];
        }
        if (\array_key_exists('gravity', $data) && \is_int($data['gravity'])) {
            $data['gravity'] = (float) $data['gravity'];
        }
        $ownValidationContext = ['skip_validation' => $context['caller_skip_validation'] ?? $context['skip_validation'] ?? false] + $context;
        if (\array_key_exists('mass', $data)) {
            $object->mass = $data['mass'];
            unset($data['mass']);
        }
        if (\array_key_exists('radius', $data)) {
            $object->radius = $data['radius'];
            unset($data['radius']);
        }
        if (\array_key_exists('gravity', $data)) {
            $object->gravity = $data['gravity'];
            unset($data['gravity']);
        }
        if (\array_key_exists('temperature', $data)) {
            $object->temperature = $this->denormalizer->denormalize($data['temperature'], \Jane\Component\OpenApi31\Tests\Expected\ScalarGalaxy\Model\PlanetPhysicalPropertiesTemperature::class, 'json', $ownValidationContext);
            unset($data['temperature']);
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
        $ownValidationContext = ['skip_validation' => $context['caller_skip_validation'] ?? $context['skip_validation'] ?? false] + $context;
        if (array_key_exists('mass', get_object_vars($data)) && null !== ($data->mass ?? null)) {
            $dataArray['mass'] = $data->mass;
        }
        if (array_key_exists('radius', get_object_vars($data)) && null !== ($data->radius ?? null)) {
            $dataArray['radius'] = $data->radius;
        }
        if (array_key_exists('gravity', get_object_vars($data)) && null !== ($data->gravity ?? null)) {
            $dataArray['gravity'] = $data->gravity;
        }
        if (array_key_exists('temperature', get_object_vars($data)) && null !== ($data->temperature ?? null)) {
            $normalized = $this->normalizer->normalize($data->temperature, 'json', $ownValidationContext);
            $dataArray['temperature'] = \is_iterable($normalized) ? new \Jane\Component\OpenApi31\Tests\Expected\ScalarGalaxy\Runtime\JsonObject($normalized) : $normalized;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value;
            }
        }
        if (!($context['skip_validation'] ?? false)) {
            $this->validate($dataArray, $this->getValidationConstraint(\Jane\Component\OpenApi31\Tests\Expected\ScalarGalaxy\Validator\PlanetPhysicalPropertiesConstraint::class, static fn() => new \Jane\Component\OpenApi31\Tests\Expected\ScalarGalaxy\Validator\PlanetPhysicalPropertiesConstraint()));
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Jane\Component\OpenApi31\Tests\Expected\ScalarGalaxy\Model\PlanetPhysicalProperties::class => false];
    }
}