<?php

namespace Jane\Component\OpenApi31\Tests\Expected\Issue966\Normalizer;

use Jane\Component\JsonSchemaRuntime\Reference;
use Jane\Component\OpenApi31\Tests\Expected\Issue966\Runtime\Normalizer\CheckArray;
use Jane\Component\OpenApi31\Tests\Expected\Issue966\Runtime\Normalizer\ValidatorTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;
class OrderNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Jane\Component\OpenApi31\Tests\Expected\Issue966\Model\Order::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Jane\Component\OpenApi31\Tests\Expected\Issue966\Model\Order::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Jane\Component\OpenApi31\Tests\Expected\Issue966\Model\Order();
        if (null === $data || false === \is_array($data)) {
            if (!($context['skip_validation'] ?? false)) {
                $this->validate($data, $this->getValidationConstraint(\Jane\Component\OpenApi31\Tests\Expected\Issue966\Validator\OrderConstraint::class, static fn() => new \Jane\Component\OpenApi31\Tests\Expected\Issue966\Validator\OrderConstraint()));
            }
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Jane\Component\OpenApi31\Tests\Expected\Issue966\Model\Order::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (!($context['skip_validation'] ?? false)) {
            $this->validate($data, $this->getValidationConstraint(\Jane\Component\OpenApi31\Tests\Expected\Issue966\Validator\OrderConstraint::class, static fn() => new \Jane\Component\OpenApi31\Tests\Expected\Issue966\Validator\OrderConstraint()));
        }
        $nestedContext = ['skip_validation' => true] + $context + ['caller_skip_validation' => $context['skip_validation'] ?? false];
        if (\array_key_exists('product_data', $data)) {
            $object->productData = $this->denormalizer->denormalize($data['product_data'], \Jane\Component\OpenApi31\Tests\Expected\Issue966\Model\OrderProductData::class, 'json', $nestedContext);
            unset($data['product_data']);
        }
        if (\array_key_exists('product', $data)) {
            $object->product = $this->denormalizer->denormalize($data['product'], \Jane\Component\OpenApi31\Tests\Expected\Issue966\Model\OrderProduct::class, 'json', $nestedContext);
            unset($data['product']);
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
        $nestedContext = ['skip_validation' => true] + $context + ['caller_skip_validation' => $context['skip_validation'] ?? false];
        if (array_key_exists('productData', get_object_vars($data)) && null !== ($data->productData ?? null)) {
            $normalized = $this->normalizer->normalize($data->productData, 'json', $nestedContext);
            $dataArray['product_data'] = \is_iterable($normalized) ? new \Jane\Component\OpenApi31\Tests\Expected\Issue966\Runtime\JsonObject($normalized) : $normalized;
        }
        if (array_key_exists('product', get_object_vars($data)) && null !== ($data->product ?? null)) {
            $normalized_1 = $this->normalizer->normalize($data->product, 'json', $nestedContext);
            $dataArray['product'] = \is_iterable($normalized_1) ? new \Jane\Component\OpenApi31\Tests\Expected\Issue966\Runtime\JsonObject($normalized_1) : $normalized_1;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value;
            }
        }
        if (!($context['skip_validation'] ?? false)) {
            $this->validate($dataArray, $this->getValidationConstraint(\Jane\Component\OpenApi31\Tests\Expected\Issue966\Validator\OrderConstraint::class, static fn() => new \Jane\Component\OpenApi31\Tests\Expected\Issue966\Validator\OrderConstraint()));
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Jane\Component\OpenApi31\Tests\Expected\Issue966\Model\Order::class => false];
    }
}