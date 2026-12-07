<?php

namespace Jane\Component\OpenApi31\Tests\Expected\CorpusMagoFindings\Normalizer;

use Jane\Component\JsonSchemaRuntime\Reference;
use Jane\Component\OpenApi31\Tests\Expected\CorpusMagoFindings\Runtime\Normalizer\CheckArray;
use Jane\Component\OpenApi31\Tests\Expected\CorpusMagoFindings\Runtime\Normalizer\ValidatorTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;
class ReactionsNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Jane\Component\OpenApi31\Tests\Expected\CorpusMagoFindings\Model\Reactions::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Jane\Component\OpenApi31\Tests\Expected\CorpusMagoFindings\Model\Reactions::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Jane\Component\OpenApi31\Tests\Expected\CorpusMagoFindings\Model\Reactions();
        if (null === $data || false === \is_array($data)) {
            if (!($context['skip_validation'] ?? false)) {
                $this->validate($data, $this->getValidationConstraint(\Jane\Component\OpenApi31\Tests\Expected\CorpusMagoFindings\Validator\ReactionsConstraint::class, static fn() => new \Jane\Component\OpenApi31\Tests\Expected\CorpusMagoFindings\Validator\ReactionsConstraint()));
            }
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Jane\Component\OpenApi31\Tests\Expected\CorpusMagoFindings\Model\Reactions::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (!($context['skip_validation'] ?? false)) {
            $this->validate($data, $this->getValidationConstraint(\Jane\Component\OpenApi31\Tests\Expected\CorpusMagoFindings\Validator\ReactionsConstraint::class, static fn() => new \Jane\Component\OpenApi31\Tests\Expected\CorpusMagoFindings\Validator\ReactionsConstraint()));
        }
        if (\array_key_exists('+1', $data)) {
            $object->n1 = $data['+1'];
            unset($data['+1']);
        }
        if (\array_key_exists('-1', $data)) {
            $object->n12 = $data['-1'];
            unset($data['-1']);
        }
        if (\array_key_exists('labels', $data) && $data['labels'] !== null) {
            $value = $data['labels'];
            if (is_array($data['labels'])) {
                $values = new \Jane\Component\OpenApi31\Tests\Expected\CorpusMagoFindings\Runtime\JsonObject();
                foreach ($data['labels'] as $key => $value_1) {
                    $values[$key] = $value_1;
                }
                $value = $values;
            } elseif (is_null($data['labels'])) {
                $value = $data['labels'];
            }
            $object->labels = $value;
            unset($data['labels']);
        }
        elseif (\array_key_exists('labels', $data)) {
            $object->labels = null;
            unset($data['labels']);
        }
        foreach ($data as $key_1 => $value_2) {
            if (preg_match('/.*/', (string) $key_1)) {
                $object[$key_1] = $value_2;
            }
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (!array_key_exists('n1', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Jane\Component\OpenApi31\Tests\Expected\CorpusMagoFindings\Model\Reactions::class, 'n1');
        }
        $dataArray['+1'] = $data->n1;
        if (!array_key_exists('n12', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Jane\Component\OpenApi31\Tests\Expected\CorpusMagoFindings\Model\Reactions::class, 'n12');
        }
        $dataArray['-1'] = $data->n12;
        if (array_key_exists('labels', get_object_vars($data)) && null !== ($data->labels ?? null)) {
            $value = $data->labels;
            if (is_iterable($data->labels)) {
                $values = new \Jane\Component\OpenApi31\Tests\Expected\CorpusMagoFindings\Runtime\JsonObject();
                foreach ($data->labels as $key => $value_1) {
                    $values[$key] = $value_1;
                }
                $value = $values;
            } elseif (is_null($data->labels)) {
                $value = $data->labels;
            }
            $dataArray['labels'] = $value;
        }
        foreach ($data->additionalPropertyEntries() as $key_1 => $value_2) {
            if (preg_match('/.*/', (string) $key_1)) {
                $dataArray[$key_1] = $value_2;
            }
        }
        if (!($context['skip_validation'] ?? false)) {
            $this->validate($dataArray, $this->getValidationConstraint(\Jane\Component\OpenApi31\Tests\Expected\CorpusMagoFindings\Validator\ReactionsConstraint::class, static fn() => new \Jane\Component\OpenApi31\Tests\Expected\CorpusMagoFindings\Validator\ReactionsConstraint()));
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Jane\Component\OpenApi31\Tests\Expected\CorpusMagoFindings\Model\Reactions::class => false];
    }
}