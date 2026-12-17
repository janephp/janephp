<?php

namespace Jane\Component\OpenApi31\Tests\Issue1006\Normalizer;

use Jane\Component\JsonSchemaRuntime\Reference;
use Jane\Component\OpenApi31\Tests\Issue1006\Runtime\Normalizer\CheckArray;
use Jane\Component\OpenApi31\Tests\Issue1006\Runtime\Normalizer\ValidatorTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;
class WidgetNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Jane\Component\OpenApi31\Tests\Issue1006\Model\Widget::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Jane\Component\OpenApi31\Tests\Issue1006\Model\Widget::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Jane\Component\OpenApi31\Tests\Issue1006\Model\Widget();
        if (null === $data || false === \is_array($data)) {
            if (!($context['skip_validation'] ?? false)) {
                $this->validate($data, $this->getValidationConstraint(\Jane\Component\OpenApi31\Tests\Issue1006\Validator\WidgetConstraint::class, static fn() => new \Jane\Component\OpenApi31\Tests\Issue1006\Validator\WidgetConstraint()));
            }
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Jane\Component\OpenApi31\Tests\Issue1006\Model\Widget::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (!($context['skip_validation'] ?? false)) {
            $this->validate($data, $this->getValidationConstraint(\Jane\Component\OpenApi31\Tests\Issue1006\Validator\WidgetConstraint::class, static fn() => new \Jane\Component\OpenApi31\Tests\Issue1006\Validator\WidgetConstraint()));
        }
        $nestedContext = ['skip_validation' => true] + $context + ['caller_skip_validation' => $context['skip_validation'] ?? false];
        $ownValidationContext = ['skip_validation' => $context['caller_skip_validation'] ?? $context['skip_validation'] ?? false] + $context;
        if (\array_key_exists('name', $data)) {
            $object->name = $data['name'];
        }
        if (\array_key_exists('settings', $data)) {
            $object->settings = $this->denormalizer->denormalize($data['settings'], \Jane\Component\OpenApi31\Tests\Issue1006\Model\WidgetSettings::class, 'json', $ownValidationContext);
        }
        if (\array_key_exists('plain', $data)) {
            $object->plain = $this->denormalizer->denormalize($data['plain'], \Jane\Component\OpenApi31\Tests\Issue1006\Model\WidgetSettings::class, 'json', $nestedContext);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $nestedContext = ['skip_validation' => true] + $context + ['caller_skip_validation' => $context['skip_validation'] ?? false];
        $ownValidationContext = ['skip_validation' => $context['caller_skip_validation'] ?? $context['skip_validation'] ?? false] + $context;
        if (array_key_exists('name', get_object_vars($data)) && null !== ($data->name ?? null)) {
            $dataArray['name'] = $data->name;
        }
        if (array_key_exists('settings', get_object_vars($data)) && null !== ($data->settings ?? null)) {
            $normalized = $this->normalizer->normalize($data->settings, 'json', $ownValidationContext);
            $dataArray['settings'] = \is_iterable($normalized) ? new \Jane\Component\OpenApi31\Tests\Issue1006\Runtime\JsonObject($normalized) : $normalized;
        }
        if (array_key_exists('plain', get_object_vars($data)) && null !== ($data->plain ?? null)) {
            $normalized_1 = $this->normalizer->normalize($data->plain, 'json', $nestedContext);
            $dataArray['plain'] = \is_iterable($normalized_1) ? new \Jane\Component\OpenApi31\Tests\Issue1006\Runtime\JsonObject($normalized_1) : $normalized_1;
        }
        if (!($context['skip_validation'] ?? false)) {
            $this->validate($dataArray, $this->getValidationConstraint(\Jane\Component\OpenApi31\Tests\Issue1006\Validator\WidgetConstraint::class, static fn() => new \Jane\Component\OpenApi31\Tests\Issue1006\Validator\WidgetConstraint()));
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Jane\Component\OpenApi31\Tests\Issue1006\Model\Widget::class => false];
    }
}