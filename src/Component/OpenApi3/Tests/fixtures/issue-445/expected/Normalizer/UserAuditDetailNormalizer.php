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
class UserAuditDetailNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \PicturePark\API\Model\UserAuditDetail::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \PicturePark\API\Model\UserAuditDetail::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \PicturePark\API\Model\UserAuditDetail();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \PicturePark\API\Model\UserAuditDetail::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('creationDate', $data)) {
            $date = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['creationDate']);
            if (false === $date) {
                if (is_string($data['creationDate']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['creationDate'])) {
                    try {
                        $date = new \DateTime($data['creationDate']);
                    } catch (\Exception) {
                        throw new \PicturePark\API\Runtime\Normalizer\InvalidDateException($data['creationDate'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \PicturePark\API\Runtime\Normalizer\InvalidDateException($data['creationDate'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->creationDate = $date;
        }
        if (\array_key_exists('modificationDate', $data)) {
            $date_1 = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['modificationDate']);
            if (false === $date_1) {
                if (is_string($data['modificationDate']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['modificationDate'])) {
                    try {
                        $date_1 = new \DateTime($data['modificationDate']);
                    } catch (\Exception) {
                        throw new \PicturePark\API\Runtime\Normalizer\InvalidDateException($data['modificationDate'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \PicturePark\API\Runtime\Normalizer\InvalidDateException($data['modificationDate'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->modificationDate = $date_1;
        }
        if (\array_key_exists('createdByUser', $data) && $data['createdByUser'] !== null) {
            $value = $data['createdByUser'];
            if (is_array($data['createdByUser']) and \array_key_exists('emailAddress', $data['createdByUser']) and \array_key_exists('isDeleted', $data['createdByUser'])) {
                $value = $this->denormalizer->denormalize($data['createdByUser'], \PicturePark\API\Model\User::class, 'json', $context);
            }
            $object->createdByUser = $value;
        }
        elseif (\array_key_exists('createdByUser', $data)) {
            $object->createdByUser = null;
        }
        if (\array_key_exists('modifiedByUser', $data) && $data['modifiedByUser'] !== null) {
            $value_1 = $data['modifiedByUser'];
            if (is_array($data['modifiedByUser']) and \array_key_exists('emailAddress', $data['modifiedByUser']) and \array_key_exists('isDeleted', $data['modifiedByUser'])) {
                $value_1 = $this->denormalizer->denormalize($data['modifiedByUser'], \PicturePark\API\Model\User::class, 'json', $context);
            }
            $object->modifiedByUser = $value_1;
        }
        elseif (\array_key_exists('modifiedByUser', $data)) {
            $object->modifiedByUser = null;
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (!array_key_exists('creationDate', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\PicturePark\API\Model\UserAuditDetail::class, 'creationDate');
        }
        $dataArray['creationDate'] = $data->creationDate->format('000000' === $data->creationDate->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        if (!array_key_exists('modificationDate', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\PicturePark\API\Model\UserAuditDetail::class, 'modificationDate');
        }
        $dataArray['modificationDate'] = $data->modificationDate->format('000000' === $data->modificationDate->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        if (array_key_exists('createdByUser', get_object_vars($data)) && null !== ($data->createdByUser ?? null)) {
            $value = $data->createdByUser;
            if (is_object($data->createdByUser)) {
                $normalized = $this->normalizer->normalize($data->createdByUser, 'json', $context);
                $value = \is_iterable($normalized) ? new \PicturePark\API\Runtime\JsonObject($normalized) : $normalized;
            }
            $dataArray['createdByUser'] = $value;
        }
        if (array_key_exists('modifiedByUser', get_object_vars($data)) && null !== ($data->modifiedByUser ?? null)) {
            $value_1 = $data->modifiedByUser;
            if (is_object($data->modifiedByUser)) {
                $normalized_1 = $this->normalizer->normalize($data->modifiedByUser, 'json', $context);
                $value_1 = \is_iterable($normalized_1) ? new \PicturePark\API\Runtime\JsonObject($normalized_1) : $normalized_1;
            }
            $dataArray['modifiedByUser'] = $value_1;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\PicturePark\API\Model\UserAuditDetail::class => false];
    }
}