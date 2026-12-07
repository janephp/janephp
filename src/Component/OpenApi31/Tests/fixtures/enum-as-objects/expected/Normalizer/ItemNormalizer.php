<?php

namespace Jane\Component\OpenApi31\Tests\EnumAsObjects\Normalizer;

use Jane\Component\JsonSchemaRuntime\Reference;
use Jane\Component\OpenApi31\Tests\EnumAsObjects\Runtime\Normalizer\CheckArray;
use Jane\Component\OpenApi31\Tests\EnumAsObjects\Runtime\Normalizer\ValidatorTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;
class ItemNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Jane\Component\OpenApi31\Tests\EnumAsObjects\Model\Item::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Jane\Component\OpenApi31\Tests\EnumAsObjects\Model\Item::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Jane\Component\OpenApi31\Tests\EnumAsObjects\Model\Item();
        if (null === $data || false === \is_array($data)) {
            if (!($context['skip_validation'] ?? false)) {
                $this->validate($data, $this->getValidationConstraint(\Jane\Component\OpenApi31\Tests\EnumAsObjects\Validator\ItemConstraint::class, static fn() => new \Jane\Component\OpenApi31\Tests\EnumAsObjects\Validator\ItemConstraint()));
            }
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Jane\Component\OpenApi31\Tests\EnumAsObjects\Model\Item::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (!($context['skip_validation'] ?? false)) {
            $this->validate($data, $this->getValidationConstraint(\Jane\Component\OpenApi31\Tests\EnumAsObjects\Validator\ItemConstraint::class, static fn() => new \Jane\Component\OpenApi31\Tests\EnumAsObjects\Validator\ItemConstraint()));
        }
        if (\array_key_exists('status', $data)) {
            $object->status = \Jane\Component\OpenApi31\Tests\EnumAsObjects\Model\ItemStatus::from($data['status']);
            unset($data['status']);
        }
        if (\array_key_exists('priority', $data)) {
            $object->priority = \Jane\Component\OpenApi31\Tests\EnumAsObjects\Model\Priority::from($data['priority']);
            unset($data['priority']);
        }
        if (\array_key_exists('constType', $data)) {
            $object->constType = \Jane\Component\OpenApi31\Tests\EnumAsObjects\Model\ItemConstType::from($data['constType']);
            unset($data['constType']);
        }
        if (\array_key_exists('constStatus', $data)) {
            $object->constStatus = \Jane\Component\OpenApi31\Tests\EnumAsObjects\Model\ItemConstStatus::from($data['constStatus']);
            unset($data['constStatus']);
        }
        if (\array_key_exists('constRef', $data)) {
            $object->constRef = \Jane\Component\OpenApi31\Tests\EnumAsObjects\Model\ItemConstType::from($data['constRef']);
            unset($data['constRef']);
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
        if (!array_key_exists('status', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Jane\Component\OpenApi31\Tests\EnumAsObjects\Model\Item::class, 'status');
        }
        $dataArray['status'] = $data->status->value;
        if (!array_key_exists('priority', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Jane\Component\OpenApi31\Tests\EnumAsObjects\Model\Item::class, 'priority');
        }
        $dataArray['priority'] = $data->priority->value;
        if (!array_key_exists('constType', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Jane\Component\OpenApi31\Tests\EnumAsObjects\Model\Item::class, 'constType');
        }
        $dataArray['constType'] = $data->constType->value;
        if (!array_key_exists('constStatus', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Jane\Component\OpenApi31\Tests\EnumAsObjects\Model\Item::class, 'constStatus');
        }
        $dataArray['constStatus'] = $data->constStatus->value;
        if (!array_key_exists('constRef', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Jane\Component\OpenApi31\Tests\EnumAsObjects\Model\Item::class, 'constRef');
        }
        $dataArray['constRef'] = $data->constRef->value;
        foreach ($data->additionalPropertyEntries() as $key => $value) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value;
            }
        }
        if (!($context['skip_validation'] ?? false)) {
            $this->validate($dataArray, $this->getValidationConstraint(\Jane\Component\OpenApi31\Tests\EnumAsObjects\Validator\ItemConstraint::class, static fn() => new \Jane\Component\OpenApi31\Tests\EnumAsObjects\Validator\ItemConstraint()));
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Jane\Component\OpenApi31\Tests\EnumAsObjects\Model\Item::class => false];
    }
}