<?php

namespace Jane\Component\OpenApi3\Tests\Expected\MultipartNestedObject\Normalizer;

use Jane\Component\JsonSchemaRuntime\Reference;
use Jane\Component\OpenApi3\Tests\Expected\MultipartNestedObject\Runtime\Normalizer\CheckArray;
use Jane\Component\OpenApi3\Tests\Expected\MultipartNestedObject\Runtime\Normalizer\ValidatorTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;
class FilePostBodyItemNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Jane\Component\OpenApi3\Tests\Expected\MultipartNestedObject\Model\FilePostBodyItem::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Jane\Component\OpenApi3\Tests\Expected\MultipartNestedObject\Model\FilePostBodyItem::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Jane\Component\OpenApi3\Tests\Expected\MultipartNestedObject\Model\FilePostBodyItem();
        if (null === $data || false === \is_array($data)) {
            if (!($context['skip_validation'] ?? false)) {
                $this->validate($data, $this->getValidationConstraint(\Jane\Component\OpenApi3\Tests\Expected\MultipartNestedObject\Validator\FilePostBodyItemConstraint::class, static fn() => new \Jane\Component\OpenApi3\Tests\Expected\MultipartNestedObject\Validator\FilePostBodyItemConstraint()));
            }
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Jane\Component\OpenApi3\Tests\Expected\MultipartNestedObject\Model\FilePostBodyItem::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (!($context['skip_validation'] ?? false)) {
            $this->validate($data, $this->getValidationConstraint(\Jane\Component\OpenApi3\Tests\Expected\MultipartNestedObject\Validator\FilePostBodyItemConstraint::class, static fn() => new \Jane\Component\OpenApi3\Tests\Expected\MultipartNestedObject\Validator\FilePostBodyItemConstraint()));
        }
        if (\array_key_exists('itemId', $data)) {
            $object->itemId = $data['itemId'];
            unset($data['itemId']);
        }
        if (\array_key_exists('itemType', $data)) {
            $object->itemType = $data['itemType'];
            unset($data['itemType']);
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
        if (array_key_exists('itemId', get_object_vars($data)) && null !== ($data->itemId ?? null)) {
            $dataArray['itemId'] = $data->itemId;
        }
        if (array_key_exists('itemType', get_object_vars($data)) && null !== ($data->itemType ?? null)) {
            $dataArray['itemType'] = $data->itemType;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value;
            }
        }
        if (!($context['skip_validation'] ?? false)) {
            $this->validate($dataArray, $this->getValidationConstraint(\Jane\Component\OpenApi3\Tests\Expected\MultipartNestedObject\Validator\FilePostBodyItemConstraint::class, static fn() => new \Jane\Component\OpenApi3\Tests\Expected\MultipartNestedObject\Validator\FilePostBodyItemConstraint()));
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Jane\Component\OpenApi3\Tests\Expected\MultipartNestedObject\Model\FilePostBodyItem::class => false];
    }
}