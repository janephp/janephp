<?php

namespace Jane\Component\OpenApi2\Tests\Expected\NullHandling\Normalizer;

use Jane\Component\JsonSchemaRuntime\Reference;
use Jane\Component\OpenApi2\Tests\Expected\NullHandling\Runtime\Normalizer\CheckArray;
use Jane\Component\OpenApi2\Tests\Expected\NullHandling\Runtime\Normalizer\ValidatorTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;
class ThingNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Jane\Component\OpenApi2\Tests\Expected\NullHandling\Model\Thing::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Jane\Component\OpenApi2\Tests\Expected\NullHandling\Model\Thing::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Jane\Component\OpenApi2\Tests\Expected\NullHandling\Model\Thing();
        if (null === $data || false === \is_array($data)) {
            if (!($context['skip_validation'] ?? false)) {
                $this->validate($data, $this->getValidationConstraint(\Jane\Component\OpenApi2\Tests\Expected\NullHandling\Validator\ThingConstraint::class, static fn() => new \Jane\Component\OpenApi2\Tests\Expected\NullHandling\Validator\ThingConstraint()));
            }
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Jane\Component\OpenApi2\Tests\Expected\NullHandling\Model\Thing::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (!($context['skip_validation'] ?? false)) {
            $this->validate($data, $this->getValidationConstraint(\Jane\Component\OpenApi2\Tests\Expected\NullHandling\Validator\ThingConstraint::class, static fn() => new \Jane\Component\OpenApi2\Tests\Expected\NullHandling\Validator\ThingConstraint()));
        }
        if (\array_key_exists('nickname', $data) && $data['nickname'] !== null) {
            $object->nickname = $data['nickname'];
        }
        elseif (\array_key_exists('nickname', $data)) {
            $object->nickname = null;
        }
        if (\array_key_exists('name', $data)) {
            $object->name = $data['name'];
        }
        if (\array_key_exists('anything', $data)) {
            $object->anything = $data['anything'];
        }
        if (\array_key_exists('lists', $data)) {
            $values = [];
            foreach ($data['lists'] as $value) {
                if (null === $value) {
                    $values[] = null;
                    continue;
                }
                $values_1 = [];
                foreach ($value as $value_1) {
                    $values_1[] = $value_1;
                }
                $values[] = $values_1;
            }
            $object->lists = $values;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (!array_key_exists('nickname', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Jane\Component\OpenApi2\Tests\Expected\NullHandling\Model\Thing::class, 'nickname');
        }
        $dataArray['nickname'] = $data->nickname;
        if (!array_key_exists('name', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Jane\Component\OpenApi2\Tests\Expected\NullHandling\Model\Thing::class, 'name');
        }
        $dataArray['name'] = $data->name;
        if (array_key_exists('anything', get_object_vars($data)) && null !== ($data->anything ?? null)) {
            $dataArray['anything'] = $data->anything;
        }
        if (array_key_exists('lists', get_object_vars($data)) && null !== ($data->lists ?? null)) {
            $values = [];
            foreach ($data->lists as $value) {
                $values_1 = null;
                if (null !== $value) {
                    $values_1 = [];
                    foreach ($value as $value_1) {
                        $values_1[] = $value_1;
                    }
                }
                $values[] = $values_1;
            }
            $dataArray['lists'] = $values;
        }
        if (!($context['skip_validation'] ?? false)) {
            $this->validate($dataArray, $this->getValidationConstraint(\Jane\Component\OpenApi2\Tests\Expected\NullHandling\Validator\ThingConstraint::class, static fn() => new \Jane\Component\OpenApi2\Tests\Expected\NullHandling\Validator\ThingConstraint()));
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Jane\Component\OpenApi2\Tests\Expected\NullHandling\Model\Thing::class => false];
    }
}