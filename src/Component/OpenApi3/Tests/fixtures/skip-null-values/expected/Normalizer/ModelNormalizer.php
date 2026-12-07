<?php

namespace Jane\Component\OpenApi3\Tests\Expected\SkipNullValues\Normalizer;

use Jane\Component\JsonSchemaRuntime\Reference;
use Jane\Component\OpenApi3\Tests\Expected\SkipNullValues\Runtime\Normalizer\CheckArray;
use Jane\Component\OpenApi3\Tests\Expected\SkipNullValues\Runtime\Normalizer\ValidatorTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;
class ModelNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Jane\Component\OpenApi3\Tests\Expected\SkipNullValues\Model\Model::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Jane\Component\OpenApi3\Tests\Expected\SkipNullValues\Model\Model::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Jane\Component\OpenApi3\Tests\Expected\SkipNullValues\Model\Model();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Jane\Component\OpenApi3\Tests\Expected\SkipNullValues\Model\Model::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('foo', $data) && $data['foo'] !== null) {
            $object->foo = $data['foo'];
            unset($data['foo']);
        }
        elseif (\array_key_exists('foo', $data)) {
            $object->foo = null;
            unset($data['foo']);
        }
        if (\array_key_exists('bar', $data)) {
            $object->bar = $data['bar'];
            unset($data['bar']);
        }
        if (\array_key_exists('date', $data) && $data['date'] !== null) {
            $date = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['date']);
            if (false === $date) {
                if (is_string($data['date']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['date'])) {
                    try {
                        $date = new \DateTime($data['date']);
                    } catch (\Exception) {
                        throw new \Jane\Component\OpenApi3\Tests\Expected\SkipNullValues\Runtime\Normalizer\InvalidDateException($data['date'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \Jane\Component\OpenApi3\Tests\Expected\SkipNullValues\Runtime\Normalizer\InvalidDateException($data['date'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->date = $date;
            unset($data['date']);
        }
        elseif (\array_key_exists('date', $data)) {
            $object->date = null;
            unset($data['date']);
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
        if (array_key_exists('foo', get_object_vars($data)) && null !== ($data->foo ?? null)) {
            $dataArray['foo'] = $data->foo;
        }
        else {
            $dataArray['foo'] = null;
        }
        if (array_key_exists('bar', get_object_vars($data)) && null !== ($data->bar ?? null)) {
            $dataArray['bar'] = $data->bar;
        }
        if (array_key_exists('date', get_object_vars($data)) && null !== ($data->date ?? null)) {
            $dataArray['date'] = $data->date?->format('000000' === $data->date?->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        else {
            $dataArray['date'] = null;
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
        return [\Jane\Component\OpenApi3\Tests\Expected\SkipNullValues\Model\Model::class => false];
    }
}