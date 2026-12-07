<?php

namespace Jane\Component\OpenApi3\Tests\Expected\AllOfSchemaWithOneOfProperty\Normalizer;

use Jane\Component\JsonSchemaRuntime\Reference;
use Jane\Component\OpenApi3\Tests\Expected\AllOfSchemaWithOneOfProperty\Runtime\Normalizer\CheckArray;
use Jane\Component\OpenApi3\Tests\Expected\AllOfSchemaWithOneOfProperty\Runtime\Normalizer\ValidatorTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;
class SalesInvoiceFilterNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Jane\Component\OpenApi3\Tests\Expected\AllOfSchemaWithOneOfProperty\Model\SalesInvoiceFilter::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Jane\Component\OpenApi3\Tests\Expected\AllOfSchemaWithOneOfProperty\Model\SalesInvoiceFilter::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Jane\Component\OpenApi3\Tests\Expected\AllOfSchemaWithOneOfProperty\Model\SalesInvoiceFilter();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Jane\Component\OpenApi3\Tests\Expected\AllOfSchemaWithOneOfProperty\Model\SalesInvoiceFilter::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('includePositions', $data) && \is_int($data['includePositions'])) {
            $data['includePositions'] = (bool) $data['includePositions'];
        }
        if (\array_key_exists('invoiceIds', $data) && $data['invoiceIds'] !== null) {
            $values = [];
            foreach ($data['invoiceIds'] as $value) {
                $values[] = $value;
            }
            $object->invoiceIds = $values;
        }
        elseif (\array_key_exists('invoiceIds', $data)) {
            $object->invoiceIds = null;
        }
        if (\array_key_exists('links', $data) && $data['links'] !== null) {
            $values_1 = [];
            foreach ($data['links'] as $value_1) {
                $value_2 = $value_1;
                if ((is_array($value_1) and \array_key_exists('invoiceId', $value_1)) && [] !== \array_intersect_key($value_1, ['invoiceId' => true])) {
                    $value_2 = $this->denormalizer->denormalize($value_1, \Jane\Component\OpenApi3\Tests\Expected\AllOfSchemaWithOneOfProperty\Model\LinkInvoiceLink::class, 'json', $context);
                } elseif ((is_array($value_1) and \array_key_exists('discriminator', $value_1)) && [] === \array_intersect_key($value_1, ['invoiceId' => true])) {
                    $value_2 = $this->denormalizer->denormalize($value_1, \Jane\Component\OpenApi3\Tests\Expected\AllOfSchemaWithOneOfProperty\Model\LinkLinkBase::class, 'json', $context);
                }
                $values_1[] = $value_2;
            }
            $object->links = $values_1;
        }
        elseif (\array_key_exists('links', $data)) {
            $object->links = null;
        }
        if (\array_key_exists('includePositions', $data) && $data['includePositions'] !== null) {
            $object->includePositions = $data['includePositions'];
        }
        elseif (\array_key_exists('includePositions', $data)) {
            $object->includePositions = null;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('invoiceIds', get_object_vars($data)) && null !== ($data->invoiceIds ?? null)) {
            $values = [];
            foreach ($data->invoiceIds as $value) {
                $values[] = $value;
            }
            $dataArray['invoiceIds'] = $values;
        }
        if (array_key_exists('links', get_object_vars($data)) && null !== ($data->links ?? null)) {
            $values_1 = [];
            foreach ($data->links as $value_1) {
                $value_2 = $value_1;
                if (is_object($value_1)) {
                    $normalized = $this->normalizer->normalize($value_1, 'json', $context);
                    $value_2 = \is_iterable($normalized) ? new \Jane\Component\OpenApi3\Tests\Expected\AllOfSchemaWithOneOfProperty\Runtime\JsonObject($normalized) : $normalized;
                } elseif (is_object($value_1)) {
                    $normalized_1 = $this->normalizer->normalize($value_1, 'json', $context);
                    $value_2 = \is_iterable($normalized_1) ? new \Jane\Component\OpenApi3\Tests\Expected\AllOfSchemaWithOneOfProperty\Runtime\JsonObject($normalized_1) : $normalized_1;
                }
                $values_1[] = $value_2;
            }
            $dataArray['links'] = $values_1;
        }
        if (array_key_exists('includePositions', get_object_vars($data)) && null !== ($data->includePositions ?? null)) {
            $dataArray['includePositions'] = $data->includePositions;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Jane\Component\OpenApi3\Tests\Expected\AllOfSchemaWithOneOfProperty\Model\SalesInvoiceFilter::class => false];
    }
}