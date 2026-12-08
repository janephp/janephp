<?php

namespace Jane\Component\OpenApi3\Tests\Expected\Issue770\Normalizer;

use Jane\Component\JsonSchemaRuntime\Reference;
use Jane\Component\OpenApi3\Tests\Expected\Issue770\Runtime\Normalizer\CheckArray;
use Jane\Component\OpenApi3\Tests\Expected\Issue770\Runtime\Normalizer\ValidatorTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;
class RogueclientRogueInfoNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Jane\Component\OpenApi3\Tests\Expected\Issue770\Model\RogueclientRogueInfo::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Jane\Component\OpenApi3\Tests\Expected\Issue770\Model\RogueclientRogueInfo::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Jane\Component\OpenApi3\Tests\Expected\Issue770\Model\RogueclientRogueInfo();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Jane\Component\OpenApi3\Tests\Expected\Issue770\Model\RogueclientRogueInfo::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('detectedByAP', $data)) {
            $values = [];
            foreach ($data['detectedByAP'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \Jane\Component\OpenApi3\Tests\Expected\Issue770\Model\ApInfoApInfo::class, 'json', $context);
            }
            $object->detectedByAP = $values;
        }
        if (\array_key_exists('channel', $data)) {
            $object->channel = $data['channel'];
        }
        if (\array_key_exists('rogueMac', $data)) {
            $object->rogueMac = $data['rogueMac'];
        }
        if (\array_key_exists('encryption', $data)) {
            $object->encryption = $data['encryption'];
        }
        if (\array_key_exists('radio', $data)) {
            $object->radio = $data['radio'];
        }
        if (\array_key_exists('lastDetected', $data)) {
            $object->lastDetected = $data['lastDetected'];
        }
        if (\array_key_exists('ssid', $data)) {
            $object->ssid = $data['ssid'];
        }
        if (\array_key_exists('type', $data)) {
            $object->type = $data['type'];
        }
        if (\array_key_exists('rogueAPMac', $data)) {
            $object->rogueAPMac = $data['rogueAPMac'];
        }
        if (\array_key_exists('classification', $data)) {
            $object->classification = $data['classification'];
        }
        if (\array_key_exists('matchResult', $data)) {
            $object->matchResult = $data['matchResult'];
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('detectedByAP', get_object_vars($data)) && null !== ($data->detectedByAP ?? null)) {
            $values = [];
            foreach ($data->detectedByAP as $value) {
                $normalized = $value === null ? null : $this->normalizer->normalize($value, 'json', $context);
                $values[] = \is_iterable($normalized) ? new \Jane\Component\OpenApi3\Tests\Expected\Issue770\Runtime\JsonObject($normalized) : $normalized;
            }
            $dataArray['detectedByAP'] = $values;
        }
        if (array_key_exists('channel', get_object_vars($data)) && null !== ($data->channel ?? null)) {
            $dataArray['channel'] = $data->channel;
        }
        if (array_key_exists('rogueMac', get_object_vars($data)) && null !== ($data->rogueMac ?? null)) {
            $dataArray['rogueMac'] = $data->rogueMac;
        }
        if (array_key_exists('encryption', get_object_vars($data)) && null !== ($data->encryption ?? null)) {
            $dataArray['encryption'] = $data->encryption;
        }
        if (array_key_exists('radio', get_object_vars($data)) && null !== ($data->radio ?? null)) {
            $dataArray['radio'] = $data->radio;
        }
        if (array_key_exists('lastDetected', get_object_vars($data)) && null !== ($data->lastDetected ?? null)) {
            $dataArray['lastDetected'] = $data->lastDetected;
        }
        if (array_key_exists('ssid', get_object_vars($data)) && null !== ($data->ssid ?? null)) {
            $dataArray['ssid'] = $data->ssid;
        }
        if (array_key_exists('type', get_object_vars($data)) && null !== ($data->type ?? null)) {
            $dataArray['type'] = $data->type;
        }
        if (array_key_exists('rogueAPMac', get_object_vars($data)) && null !== ($data->rogueAPMac ?? null)) {
            $dataArray['rogueAPMac'] = $data->rogueAPMac;
        }
        if (array_key_exists('classification', get_object_vars($data)) && null !== ($data->classification ?? null)) {
            $dataArray['classification'] = $data->classification;
        }
        if (array_key_exists('matchResult', get_object_vars($data)) && null !== ($data->matchResult ?? null)) {
            $dataArray['matchResult'] = $data->matchResult;
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Jane\Component\OpenApi3\Tests\Expected\Issue770\Model\RogueclientRogueInfo::class => false];
    }
}