<?php

namespace Jane\Component\JsonSchema\Tests\DefaultAdditionalPropsFalse\Normalizer;

use Jane\Component\JsonSchemaRuntime\Reference;
use Jane\Component\JsonSchema\Tests\DefaultAdditionalPropsFalse\Runtime\Normalizer\CheckArray;
use Jane\Component\JsonSchema\Tests\DefaultAdditionalPropsFalse\Runtime\Normalizer\ValidatorTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;
class ExplicitFalseNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Jane\Component\JsonSchema\Tests\DefaultAdditionalPropsFalse\Model\ExplicitFalse::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return $data instanceof \Jane\Component\JsonSchema\Tests\DefaultAdditionalPropsFalse\Model\ExplicitFalse;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Jane\Component\JsonSchema\Tests\DefaultAdditionalPropsFalse\Model\ExplicitFalse();
        if (null === $data || false === \is_array($data)) {
            if (!($context['skip_validation'] ?? false)) {
                $this->validate($data, $this->getValidationConstraint(\Jane\Component\JsonSchema\Tests\DefaultAdditionalPropsFalse\Validator\ExplicitFalseConstraint::class, static fn() => new \Jane\Component\JsonSchema\Tests\DefaultAdditionalPropsFalse\Validator\ExplicitFalseConstraint()));
            }
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Jane\Component\JsonSchema\Tests\DefaultAdditionalPropsFalse\Model\ExplicitFalse::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (!($context['skip_validation'] ?? false)) {
            $this->validate($data, $this->getValidationConstraint(\Jane\Component\JsonSchema\Tests\DefaultAdditionalPropsFalse\Validator\ExplicitFalseConstraint::class, static fn() => new \Jane\Component\JsonSchema\Tests\DefaultAdditionalPropsFalse\Validator\ExplicitFalseConstraint()));
        }
        if (\array_key_exists('name', $data)) {
            $object->name = $data['name'];
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('name', get_object_vars($data)) && null !== ($data->name ?? null)) {
            $dataArray['name'] = $data->name;
        }
        if (!($context['skip_validation'] ?? false)) {
            $this->validate($dataArray, $this->getValidationConstraint(\Jane\Component\JsonSchema\Tests\DefaultAdditionalPropsFalse\Validator\ExplicitFalseConstraint::class, static fn() => new \Jane\Component\JsonSchema\Tests\DefaultAdditionalPropsFalse\Validator\ExplicitFalseConstraint()));
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Jane\Component\JsonSchema\Tests\DefaultAdditionalPropsFalse\Model\ExplicitFalse::class => false];
    }
}