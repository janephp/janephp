<?php

namespace CreditSafe\API\Normalizer;

use Jane\Component\JsonSchemaRuntime\Reference;
use CreditSafe\API\Runtime\Normalizer\CheckArray;
use CreditSafe\API\Runtime\Normalizer\ValidatorTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;
class AccessCountriesResponseCountryAccessItemCreditsafeConnectOnlineReportsItemNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \CreditSafe\API\Model\AccessCountriesResponseCountryAccessItemCreditsafeConnectOnlineReportsItem::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \CreditSafe\API\Model\AccessCountriesResponseCountryAccessItemCreditsafeConnectOnlineReportsItem::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \CreditSafe\API\Model\AccessCountriesResponseCountryAccessItemCreditsafeConnectOnlineReportsItem();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \CreditSafe\API\Model\AccessCountriesResponseCountryAccessItemCreditsafeConnectOnlineReportsItem::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('countryName', $data)) {
            $object->countryName = $data['countryName'];
            unset($data['countryName']);
        }
        if (\array_key_exists('templateName', $data)) {
            $object->templateName = $data['templateName'];
            unset($data['templateName']);
        }
        if (\array_key_exists('countryIso2', $data)) {
            $object->countryIso2 = $data['countryIso2'];
            unset($data['countryIso2']);
        }
        if (\array_key_exists('startDate', $data)) {
            $object->startDate = $data['startDate'];
            unset($data['startDate']);
        }
        if (\array_key_exists('expireDate', $data)) {
            $object->expireDate = $data['expireDate'];
            unset($data['expireDate']);
        }
        if (\array_key_exists('paid', $data)) {
            $object->paid = $data['paid'];
            unset($data['paid']);
        }
        if (\array_key_exists('used', $data)) {
            $object->used = $data['used'];
            unset($data['used']);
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
        if (array_key_exists('countryName', get_object_vars($data)) && null !== ($data->countryName ?? null)) {
            $dataArray['countryName'] = $data->countryName;
        }
        if (array_key_exists('templateName', get_object_vars($data)) && null !== ($data->templateName ?? null)) {
            $dataArray['templateName'] = $data->templateName;
        }
        if (array_key_exists('countryIso2', get_object_vars($data)) && null !== ($data->countryIso2 ?? null)) {
            $dataArray['countryIso2'] = $data->countryIso2;
        }
        if (array_key_exists('startDate', get_object_vars($data)) && null !== ($data->startDate ?? null)) {
            $dataArray['startDate'] = $data->startDate;
        }
        if (array_key_exists('expireDate', get_object_vars($data)) && null !== ($data->expireDate ?? null)) {
            $dataArray['expireDate'] = $data->expireDate;
        }
        if (array_key_exists('paid', get_object_vars($data)) && null !== ($data->paid ?? null)) {
            $dataArray['paid'] = $data->paid;
        }
        if (array_key_exists('used', get_object_vars($data)) && null !== ($data->used ?? null)) {
            $dataArray['used'] = $data->used;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\CreditSafe\API\Model\AccessCountriesResponseCountryAccessItemCreditsafeConnectOnlineReportsItem::class => false];
    }
}