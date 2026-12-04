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
class ConsoleMessageNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \PicturePark\API\Model\ConsoleMessage::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \PicturePark\API\Model\ConsoleMessage::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \PicturePark\API\Model\ConsoleMessage();
        if (null === $data || false === \is_array($data)) {
            return $object;
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('deduplicate', $data) && \is_int($data['deduplicate'])) {
            $data['deduplicate'] = (bool) $data['deduplicate'];
        }
        if (\array_key_exists('id', $data) && $data['id'] !== null) {
            $object->id = $data['id'];
            unset($data['id']);
        }
        elseif (\array_key_exists('id', $data)) {
            $object->id = null;
            unset($data['id']);
        }
        if (\array_key_exists('retries', $data)) {
            $object->retries = $data['retries'];
            unset($data['retries']);
        }
        if (\array_key_exists('priority', $data)) {
            $object->priority = $data['priority'];
            unset($data['priority']);
        }
        if (\array_key_exists('deduplicate', $data)) {
            $object->deduplicate = $data['deduplicate'];
            unset($data['deduplicate']);
        }
        if (\array_key_exists('kind', $data)) {
            $object->kind = $data['kind'];
            unset($data['kind']);
        }
        if (\array_key_exists('command', $data) && $data['command'] !== null) {
            $object->command = $data['command'];
            unset($data['command']);
        }
        elseif (\array_key_exists('command', $data)) {
            $object->command = null;
            unset($data['command']);
        }
        if (\array_key_exists('arguments', $data) && $data['arguments'] !== null) {
            $values = [];
            foreach ($data['arguments'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \PicturePark\API\Model\TupleOfStringAndString::class, 'json', $context);
            }
            $object->arguments = $values;
            unset($data['arguments']);
        }
        elseif (\array_key_exists('arguments', $data)) {
            $object->arguments = null;
            unset($data['arguments']);
        }
        if (\array_key_exists('targetQueue', $data) && $data['targetQueue'] !== null) {
            $object->targetQueue = $data['targetQueue'];
            unset($data['targetQueue']);
        }
        elseif (\array_key_exists('targetQueue', $data)) {
            $object->targetQueue = null;
            unset($data['targetQueue']);
        }
        foreach ($data as $key => $value_1) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value_1;
            }
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('id', get_object_vars($data)) && null !== ($data->id ?? null)) {
            $dataArray['id'] = $data->id;
        }
        if (!array_key_exists('retries', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\PicturePark\API\Model\ConsoleMessage::class, 'retries');
        }
        $dataArray['retries'] = $data->retries;
        if (!array_key_exists('priority', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\PicturePark\API\Model\ConsoleMessage::class, 'priority');
        }
        $dataArray['priority'] = $data->priority;
        if (!array_key_exists('deduplicate', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\PicturePark\API\Model\ConsoleMessage::class, 'deduplicate');
        }
        $dataArray['deduplicate'] = $data->deduplicate;
        if (!array_key_exists('kind', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\PicturePark\API\Model\ConsoleMessage::class, 'kind');
        }
        $dataArray['kind'] = $data->kind;
        if (array_key_exists('command', get_object_vars($data)) && null !== ($data->command ?? null)) {
            $dataArray['command'] = $data->command;
        }
        if (array_key_exists('arguments', get_object_vars($data)) && null !== ($data->arguments ?? null)) {
            $values = [];
            foreach ($data->arguments as $value) {
                $normalized = $value === null ? null : $this->normalizer->normalize($value, 'json', $context);
                $values[] = \is_iterable($normalized) ? new \PicturePark\API\Runtime\JsonObject($normalized) : $normalized;
            }
            $dataArray['arguments'] = $values;
        }
        if (array_key_exists('targetQueue', get_object_vars($data)) && null !== ($data->targetQueue ?? null)) {
            $dataArray['targetQueue'] = $data->targetQueue;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value_1) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_1;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\PicturePark\API\Model\ConsoleMessage::class => false];
    }
}