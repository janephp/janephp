<?php

namespace Jane\Component\OpenApi31\Tests\Expected\ScalarGalaxy\Normalizer;

use Jane\Component\JsonSchemaRuntime\Reference;
use Jane\Component\OpenApi31\Tests\Expected\ScalarGalaxy\Runtime\Normalizer\CheckArray;
use Jane\Component\OpenApi31\Tests\Expected\ScalarGalaxy\Runtime\Normalizer\ValidatorTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;
class ImageUploadedMessageNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Jane\Component\OpenApi31\Tests\Expected\ScalarGalaxy\Model\ImageUploadedMessage::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Jane\Component\OpenApi31\Tests\Expected\ScalarGalaxy\Model\ImageUploadedMessage::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Jane\Component\OpenApi31\Tests\Expected\ScalarGalaxy\Model\ImageUploadedMessage();
        if (null === $data || false === \is_array($data)) {
            if (!($context['skip_validation'] ?? false)) {
                $this->validate($data, $this->getValidationConstraint(\Jane\Component\OpenApi31\Tests\Expected\ScalarGalaxy\Validator\ImageUploadedMessageConstraint::class, static fn() => new \Jane\Component\OpenApi31\Tests\Expected\ScalarGalaxy\Validator\ImageUploadedMessageConstraint()));
            }
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Jane\Component\OpenApi31\Tests\Expected\ScalarGalaxy\Model\ImageUploadedMessage::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (!($context['skip_validation'] ?? false)) {
            $this->validate($data, $this->getValidationConstraint(\Jane\Component\OpenApi31\Tests\Expected\ScalarGalaxy\Validator\ImageUploadedMessageConstraint::class, static fn() => new \Jane\Component\OpenApi31\Tests\Expected\ScalarGalaxy\Validator\ImageUploadedMessageConstraint()));
        }
        if (\array_key_exists('message', $data)) {
            $object->message = $data['message'];
            unset($data['message']);
        }
        if (\array_key_exists('imageUrl', $data)) {
            $object->imageUrl = $data['imageUrl'];
            unset($data['imageUrl']);
        }
        if (\array_key_exists('uploadedAt', $data)) {
            $date = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['uploadedAt']);
            if (false === $date) {
                if (is_string($data['uploadedAt']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['uploadedAt'])) {
                    try {
                        $date = new \DateTime($data['uploadedAt']);
                    } catch (\Exception) {
                        throw new \Jane\Component\OpenApi31\Tests\Expected\ScalarGalaxy\Runtime\Normalizer\InvalidDateException($data['uploadedAt'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Jane\Component\OpenApi31\Tests\Expected\ScalarGalaxy\Runtime\Normalizer\InvalidDateException($data['uploadedAt'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->uploadedAt = $date;
            unset($data['uploadedAt']);
        }
        if (\array_key_exists('fileSize', $data)) {
            $object->fileSize = $data['fileSize'];
            unset($data['fileSize']);
        }
        if (\array_key_exists('mimeType', $data)) {
            $object->mimeType = $data['mimeType'];
            unset($data['mimeType']);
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
        if (array_key_exists('message', get_object_vars($data)) && null !== ($data->message ?? null)) {
            $dataArray['message'] = $data->message;
        }
        if (array_key_exists('imageUrl', get_object_vars($data)) && null !== ($data->imageUrl ?? null)) {
            $dataArray['imageUrl'] = $data->imageUrl;
        }
        if (array_key_exists('uploadedAt', get_object_vars($data)) && null !== ($data->uploadedAt ?? null)) {
            $dataArray['uploadedAt'] = $data->uploadedAt->format('000000' === $data->uploadedAt->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (array_key_exists('fileSize', get_object_vars($data)) && null !== ($data->fileSize ?? null)) {
            $dataArray['fileSize'] = $data->fileSize;
        }
        if (array_key_exists('mimeType', get_object_vars($data)) && null !== ($data->mimeType ?? null)) {
            $dataArray['mimeType'] = $data->mimeType;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value;
            }
        }
        if (!($context['skip_validation'] ?? false)) {
            $this->validate($dataArray, $this->getValidationConstraint(\Jane\Component\OpenApi31\Tests\Expected\ScalarGalaxy\Validator\ImageUploadedMessageConstraint::class, static fn() => new \Jane\Component\OpenApi31\Tests\Expected\ScalarGalaxy\Validator\ImageUploadedMessageConstraint()));
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Jane\Component\OpenApi31\Tests\Expected\ScalarGalaxy\Model\ImageUploadedMessage::class => false];
    }
}