<?php

namespace Docker\Api\Normalizer;

use Jane\Component\JsonSchemaRuntime\Reference;
use Docker\Api\Runtime\Normalizer\CheckArray;
use Docker\Api\Runtime\Normalizer\ValidatorTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;
class ManagerStatusNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Docker\Api\Model\ManagerStatus::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Docker\Api\Model\ManagerStatus::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Docker\Api\Model\ManagerStatus();
        if (null === $data || false === \is_array($data)) {
            if (!($context['skip_validation'] ?? false)) {
                $this->validate($data, $this->getValidationConstraint(\Docker\Api\Validator\ManagerStatusConstraint::class, static fn() => new \Docker\Api\Validator\ManagerStatusConstraint()));
            }
            if (null === $data) {
                return null;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Docker\Api\Model\ManagerStatus::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (!($context['skip_validation'] ?? false)) {
            $this->validate($data, $this->getValidationConstraint(\Docker\Api\Validator\ManagerStatusConstraint::class, static fn() => new \Docker\Api\Validator\ManagerStatusConstraint()));
        }
        if (\array_key_exists('Leader', $data) && \is_int($data['Leader'])) {
            $data['Leader'] = (bool) $data['Leader'];
        }
        if (\array_key_exists('Leader', $data)) {
            $object->leader = $data['Leader'];
        }
        if (\array_key_exists('Reachability', $data)) {
            $object->reachability = $data['Reachability'];
        }
        if (\array_key_exists('Addr', $data)) {
            $object->addr = $data['Addr'];
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('leader', get_object_vars($data)) && null !== ($data->leader ?? null) && $data->leader !== false) {
            $dataArray['Leader'] = $data->leader;
        }
        if (array_key_exists('reachability', get_object_vars($data)) && null !== ($data->reachability ?? null)) {
            $dataArray['Reachability'] = $data->reachability;
        }
        if (array_key_exists('addr', get_object_vars($data)) && null !== ($data->addr ?? null)) {
            $dataArray['Addr'] = $data->addr;
        }
        if (!($context['skip_validation'] ?? false)) {
            $this->validate($dataArray, $this->getValidationConstraint(\Docker\Api\Validator\ManagerStatusConstraint::class, static fn() => new \Docker\Api\Validator\ManagerStatusConstraint()));
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Docker\Api\Model\ManagerStatus::class => false];
    }
}