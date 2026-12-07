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
class QueryDebugInformationNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \PicturePark\API\Model\QueryDebugInformation::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \PicturePark\API\Model\QueryDebugInformation::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \PicturePark\API\Model\QueryDebugInformation();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \PicturePark\API\Model\QueryDebugInformation::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('general', $data) && $data['general'] !== null) {
            $object->general = $data['general'];
        }
        elseif (\array_key_exists('general', $data)) {
            $object->general = null;
        }
        if (\array_key_exists('auditTrail', $data) && $data['auditTrail'] !== null) {
            $object->auditTrail = $data['auditTrail'];
        }
        elseif (\array_key_exists('auditTrail', $data)) {
            $object->auditTrail = null;
        }
        if (\array_key_exists('request', $data) && $data['request'] !== null) {
            $object->request = $data['request'];
        }
        elseif (\array_key_exists('request', $data)) {
            $object->request = null;
        }
        if (\array_key_exists('response', $data) && $data['response'] !== null) {
            $object->response = $data['response'];
        }
        elseif (\array_key_exists('response', $data)) {
            $object->response = null;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('general', get_object_vars($data)) && null !== ($data->general ?? null)) {
            $dataArray['general'] = $data->general;
        }
        if (array_key_exists('auditTrail', get_object_vars($data)) && null !== ($data->auditTrail ?? null)) {
            $dataArray['auditTrail'] = $data->auditTrail;
        }
        if (array_key_exists('request', get_object_vars($data)) && null !== ($data->request ?? null)) {
            $dataArray['request'] = $data->request;
        }
        if (array_key_exists('response', get_object_vars($data)) && null !== ($data->response ?? null)) {
            $dataArray['response'] = $data->response;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\PicturePark\API\Model\QueryDebugInformation::class => false];
    }
}