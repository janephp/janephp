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
class FilePostBodyNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Jane\Component\OpenApi3\Tests\Expected\MultipartNestedObject\Model\FilePostBody::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Jane\Component\OpenApi3\Tests\Expected\MultipartNestedObject\Model\FilePostBody::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Jane\Component\OpenApi3\Tests\Expected\MultipartNestedObject\Model\FilePostBody();
        if (null === $data || false === \is_array($data)) {
            if (!($context['skip_validation'] ?? false)) {
                $this->validate($data, $this->getValidationConstraint(\Jane\Component\OpenApi3\Tests\Expected\MultipartNestedObject\Validator\FilePostBodyConstraint::class, static fn() => new \Jane\Component\OpenApi3\Tests\Expected\MultipartNestedObject\Validator\FilePostBodyConstraint()));
            }
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Jane\Component\OpenApi3\Tests\Expected\MultipartNestedObject\Model\FilePostBody::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (!($context['skip_validation'] ?? false)) {
            $this->validate($data, $this->getValidationConstraint(\Jane\Component\OpenApi3\Tests\Expected\MultipartNestedObject\Validator\FilePostBodyConstraint::class, static fn() => new \Jane\Component\OpenApi3\Tests\Expected\MultipartNestedObject\Validator\FilePostBodyConstraint()));
        }
        $ownValidationContext = ['skip_validation' => $context['caller_skip_validation'] ?? $context['skip_validation'] ?? false] + $context;
        if (\array_key_exists('fichier', $data)) {
            $object->fichier = $data['fichier'];
            unset($data['fichier']);
        }
        if (\array_key_exists('item', $data)) {
            $object->item = $this->denormalizer->denormalize($data['item'], \Jane\Component\OpenApi3\Tests\Expected\MultipartNestedObject\Model\FilePostBodyItem::class, 'json', $ownValidationContext);
            unset($data['item']);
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
        if (array_key_exists('fichier', get_object_vars($data)) && null !== ($data->fichier ?? null)) {
            $dataArray['fichier'] = $data->fichier;
        }
        if (array_key_exists('item', get_object_vars($data)) && null !== ($data->item ?? null)) {
            $normalized = $this->normalizer->normalize($data->item, 'json', $ownValidationContext);
            $dataArray['item'] = \is_iterable($normalized) ? new \Jane\Component\OpenApi3\Tests\Expected\MultipartNestedObject\Runtime\JsonObject($normalized) : $normalized;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value;
            }
        }
        if (!($context['skip_validation'] ?? false)) {
            $this->validate($dataArray, $this->getValidationConstraint(\Jane\Component\OpenApi3\Tests\Expected\MultipartNestedObject\Validator\FilePostBodyConstraint::class, static fn() => new \Jane\Component\OpenApi3\Tests\Expected\MultipartNestedObject\Validator\FilePostBodyConstraint()));
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Jane\Component\OpenApi3\Tests\Expected\MultipartNestedObject\Model\FilePostBody::class => false];
    }
}