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
class CustomerInfoNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \PicturePark\API\Model\CustomerInfo::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \PicturePark\API\Model\CustomerInfo::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \PicturePark\API\Model\CustomerInfo();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \PicturePark\API\Model\CustomerInfo::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('enableQueryDetails', $data) && \is_int($data['enableQueryDetails'])) {
            $data['enableQueryDetails'] = (bool) $data['enableQueryDetails'];
        }
        if (\array_key_exists('customerId', $data)) {
            $object->customerId = $data['customerId'];
        }
        if (\array_key_exists('name', $data)) {
            $object->name = $data['name'];
        }
        if (\array_key_exists('customerAlias', $data)) {
            $object->customerAlias = $data['customerAlias'];
        }
        if (\array_key_exists('identityServerUrl', $data)) {
            $object->identityServerUrl = $data['identityServerUrl'];
        }
        if (\array_key_exists('apiUrl', $data)) {
            $object->apiUrl = $data['apiUrl'];
        }
        if (\array_key_exists('enableQueryDetails', $data)) {
            $object->enableQueryDetails = $data['enableQueryDetails'];
        }
        if (\array_key_exists('languageConfiguration', $data)) {
            $value = $data['languageConfiguration'];
            if (is_array($data['languageConfiguration'])) {
                $value = $this->denormalizer->denormalize($data['languageConfiguration'], \PicturePark\API\Model\LanguageConfiguration::class, 'json', $context);
            }
            $object->languageConfiguration = $value;
        }
        if (\array_key_exists('languages', $data)) {
            $values = [];
            foreach ($data['languages'] as $value_1) {
                $values[] = $this->denormalizer->denormalize($value_1, \PicturePark\API\Model\Language::class, 'json', $context);
            }
            $object->languages = $values;
        }
        if (\array_key_exists('outputFormats', $data)) {
            $values_1 = [];
            foreach ($data['outputFormats'] as $value_2) {
                $values_1[] = $this->denormalizer->denormalize($value_2, \PicturePark\API\Model\OutputFormatInfo::class, 'json', $context);
            }
            $object->outputFormats = $values_1;
        }
        if (\array_key_exists('boostValues', $data)) {
            $values_2 = [];
            foreach ($data['boostValues'] as $value_3) {
                $values_2[] = $value_3;
            }
            $object->boostValues = $values_2;
        }
        if (\array_key_exists('apps', $data) && $data['apps'] !== null) {
            $values_3 = [];
            foreach ($data['apps'] as $value_4) {
                $values_3[] = $this->denormalizer->denormalize($value_4, \PicturePark\API\Model\CustomerApp::class, 'json', $context);
            }
            $object->apps = $values_3;
        }
        elseif (\array_key_exists('apps', $data)) {
            $object->apps = null;
        }
        if (\array_key_exists('modificationDate', $data)) {
            $date = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['modificationDate']);
            if (false === $date) {
                if (is_string($data['modificationDate']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['modificationDate'])) {
                    try {
                        $date = new \DateTime($data['modificationDate']);
                    } catch (\Exception) {
                        throw new \PicturePark\API\Runtime\Normalizer\InvalidDateException($data['modificationDate'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \PicturePark\API\Runtime\Normalizer\InvalidDateException($data['modificationDate'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->modificationDate = $date;
        }
        if (\array_key_exists('baseUrl', $data)) {
            $object->baseUrl = $data['baseUrl'];
        }
        if (\array_key_exists('logosUrl', $data)) {
            $object->logosUrl = $data['logosUrl'];
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (!array_key_exists('customerId', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\PicturePark\API\Model\CustomerInfo::class, 'customerId');
        }
        $dataArray['customerId'] = $data->customerId;
        if (!array_key_exists('name', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\PicturePark\API\Model\CustomerInfo::class, 'name');
        }
        $dataArray['name'] = $data->name;
        if (!array_key_exists('customerAlias', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\PicturePark\API\Model\CustomerInfo::class, 'customerAlias');
        }
        $dataArray['customerAlias'] = $data->customerAlias;
        if (!array_key_exists('identityServerUrl', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\PicturePark\API\Model\CustomerInfo::class, 'identityServerUrl');
        }
        $dataArray['identityServerUrl'] = $data->identityServerUrl;
        if (!array_key_exists('apiUrl', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\PicturePark\API\Model\CustomerInfo::class, 'apiUrl');
        }
        $dataArray['apiUrl'] = $data->apiUrl;
        if (!array_key_exists('enableQueryDetails', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\PicturePark\API\Model\CustomerInfo::class, 'enableQueryDetails');
        }
        $dataArray['enableQueryDetails'] = $data->enableQueryDetails;
        if (!array_key_exists('languageConfiguration', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\PicturePark\API\Model\CustomerInfo::class, 'languageConfiguration');
        }
        $value = $data->languageConfiguration;
        if (is_object($data->languageConfiguration)) {
            $normalized = $this->normalizer->normalize($data->languageConfiguration, 'json', $context);
            $value = \is_iterable($normalized) ? new \PicturePark\API\Runtime\JsonObject($normalized) : $normalized;
        }
        $dataArray['languageConfiguration'] = $value;
        if (!array_key_exists('languages', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\PicturePark\API\Model\CustomerInfo::class, 'languages');
        }
        $values = null;
        if (null !== $data->languages) {
            $values = [];
            foreach ($data->languages as $value_1) {
                $normalized_1 = $value_1 === null ? null : $this->normalizer->normalize($value_1, 'json', $context);
                $values[] = \is_iterable($normalized_1) ? new \PicturePark\API\Runtime\JsonObject($normalized_1) : $normalized_1;
            }
        }
        $dataArray['languages'] = $values;
        if (!array_key_exists('outputFormats', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\PicturePark\API\Model\CustomerInfo::class, 'outputFormats');
        }
        $values_1 = null;
        if (null !== $data->outputFormats) {
            $values_1 = [];
            foreach ($data->outputFormats as $value_2) {
                $normalized_2 = $value_2 === null ? null : $this->normalizer->normalize($value_2, 'json', $context);
                $values_1[] = \is_iterable($normalized_2) ? new \PicturePark\API\Runtime\JsonObject($normalized_2) : $normalized_2;
            }
        }
        $dataArray['outputFormats'] = $values_1;
        if (!array_key_exists('boostValues', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\PicturePark\API\Model\CustomerInfo::class, 'boostValues');
        }
        $values_2 = null;
        if (null !== $data->boostValues) {
            $values_2 = [];
            foreach ($data->boostValues as $value_3) {
                $values_2[] = $value_3;
            }
        }
        $dataArray['boostValues'] = $values_2;
        if (array_key_exists('apps', get_object_vars($data)) && null !== ($data->apps ?? null)) {
            $values_3 = [];
            foreach ($data->apps as $value_4) {
                $normalized_3 = $value_4 === null ? null : $this->normalizer->normalize($value_4, 'json', $context);
                $values_3[] = \is_iterable($normalized_3) ? new \PicturePark\API\Runtime\JsonObject($normalized_3) : $normalized_3;
            }
            $dataArray['apps'] = $values_3;
        }
        if (!array_key_exists('modificationDate', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\PicturePark\API\Model\CustomerInfo::class, 'modificationDate');
        }
        $dataArray['modificationDate'] = $data->modificationDate->format('000000' === $data->modificationDate->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        if (!array_key_exists('baseUrl', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\PicturePark\API\Model\CustomerInfo::class, 'baseUrl');
        }
        $dataArray['baseUrl'] = $data->baseUrl;
        if (!array_key_exists('logosUrl', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\PicturePark\API\Model\CustomerInfo::class, 'logosUrl');
        }
        $dataArray['logosUrl'] = $data->logosUrl;
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\PicturePark\API\Model\CustomerInfo::class => false];
    }
}