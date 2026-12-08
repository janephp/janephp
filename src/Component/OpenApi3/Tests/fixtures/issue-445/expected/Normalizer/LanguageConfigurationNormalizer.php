<?php

namespace PicturePark\API\Normalizer;

use Jane\Component\JsonSchemaRuntime\Reference;
use PicturePark\API\Runtime\Normalizer\CheckArray;
use PicturePark\API\Runtime\Normalizer\ValidatorTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;
class LanguageConfigurationNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \PicturePark\API\Model\LanguageConfiguration::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \PicturePark\API\Model\LanguageConfiguration::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \PicturePark\API\Model\LanguageConfiguration();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \PicturePark\API\Model\LanguageConfiguration::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('systemLanguages', $data) && $data['systemLanguages'] !== null) {
            $values = [];
            foreach ($data['systemLanguages'] as $value) {
                $values[] = $value;
            }
            $object->systemLanguages = $values;
        }
        elseif (\array_key_exists('systemLanguages', $data)) {
            $object->systemLanguages = null;
        }
        if (\array_key_exists('metadataLanguages', $data) && $data['metadataLanguages'] !== null) {
            $values_1 = [];
            foreach ($data['metadataLanguages'] as $value_1) {
                $values_1[] = $value_1;
            }
            $object->metadataLanguages = $values_1;
        }
        elseif (\array_key_exists('metadataLanguages', $data)) {
            $object->metadataLanguages = null;
        }
        if (\array_key_exists('defaultLanguage', $data) && $data['defaultLanguage'] !== null) {
            $object->defaultLanguage = $data['defaultLanguage'];
        }
        elseif (\array_key_exists('defaultLanguage', $data)) {
            $object->defaultLanguage = null;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('systemLanguages', get_object_vars($data)) && null !== ($data->systemLanguages ?? null)) {
            $values = [];
            foreach ($data->systemLanguages as $value) {
                $values[] = $value;
            }
            $dataArray['systemLanguages'] = $values;
        }
        if (array_key_exists('metadataLanguages', get_object_vars($data)) && null !== ($data->metadataLanguages ?? null)) {
            $values_1 = [];
            foreach ($data->metadataLanguages as $value_1) {
                $values_1[] = $value_1;
            }
            $dataArray['metadataLanguages'] = $values_1;
        }
        if (array_key_exists('defaultLanguage', get_object_vars($data)) && null !== ($data->defaultLanguage ?? null)) {
            $dataArray['defaultLanguage'] = $data->defaultLanguage;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\PicturePark\API\Model\LanguageConfiguration::class => false];
    }
}