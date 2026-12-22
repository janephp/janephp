<?php

namespace Jane\Component\OpenApi3\Tests\Expected\DiscriminatorUnion\Normalizer;

use Jane\Component\JsonSchemaRuntime\Reference;
use Jane\Component\OpenApi3\Tests\Expected\DiscriminatorUnion\Runtime\Normalizer\CheckArray;
use Jane\Component\OpenApi3\Tests\Expected\DiscriminatorUnion\Runtime\Normalizer\ValidatorTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;
class OwnerNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Jane\Component\OpenApi3\Tests\Expected\DiscriminatorUnion\Model\Owner::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Jane\Component\OpenApi3\Tests\Expected\DiscriminatorUnion\Model\Owner::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Jane\Component\OpenApi3\Tests\Expected\DiscriminatorUnion\Model\Owner();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Jane\Component\OpenApi3\Tests\Expected\DiscriminatorUnion\Model\Owner::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('bareNameMapping', $data)) {
            $value = $data['bareNameMapping'];
            if (is_array($data['bareNameMapping']) and (isset($data['bareNameMapping']['petType']) and $data['bareNameMapping']['petType'] == 'cat')) {
                $value = $this->denormalizer->denormalize($data['bareNameMapping'], \Jane\Component\OpenApi3\Tests\Expected\DiscriminatorUnion\Model\Cat::class, 'json', $context);
            } elseif (is_array($data['bareNameMapping']) and (isset($data['bareNameMapping']['petType']) and $data['bareNameMapping']['petType'] == 'dog')) {
                $value = $this->denormalizer->denormalize($data['bareNameMapping'], \Jane\Component\OpenApi3\Tests\Expected\DiscriminatorUnion\Model\Dog::class, 'json', $context);
            }
            $object->bareNameMapping = $value;
            unset($data['bareNameMapping']);
        }
        if (\array_key_exists('severalValuesMapping', $data)) {
            $value_1 = $data['severalValuesMapping'];
            if (is_array($data['severalValuesMapping']) and (isset($data['severalValuesMapping']['petType']) and \in_array($data['severalValuesMapping']['petType'], ['cat', 'kitten']))) {
                $value_1 = $this->denormalizer->denormalize($data['severalValuesMapping'], \Jane\Component\OpenApi3\Tests\Expected\DiscriminatorUnion\Model\Cat::class, 'json', $context);
            } elseif (is_array($data['severalValuesMapping']) and (isset($data['severalValuesMapping']['petType']) and $data['severalValuesMapping']['petType'] == 'dog')) {
                $value_1 = $this->denormalizer->denormalize($data['severalValuesMapping'], \Jane\Component\OpenApi3\Tests\Expected\DiscriminatorUnion\Model\Dog::class, 'json', $context);
            }
            $object->severalValuesMapping = $value_1;
            unset($data['severalValuesMapping']);
        }
        if (\array_key_exists('integerValuesMapping', $data)) {
            $value_2 = $data['integerValuesMapping'];
            if (is_array($data['integerValuesMapping']) and (isset($data['integerValuesMapping']['typeId']) and \in_array($data['integerValuesMapping']['typeId'], ['1', '2']))) {
                $value_2 = $this->denormalizer->denormalize($data['integerValuesMapping'], \Jane\Component\OpenApi3\Tests\Expected\DiscriminatorUnion\Model\Cat::class, 'json', $context);
            } elseif (is_array($data['integerValuesMapping']) and (isset($data['integerValuesMapping']['typeId']) and $data['integerValuesMapping']['typeId'] == '3')) {
                $value_2 = $this->denormalizer->denormalize($data['integerValuesMapping'], \Jane\Component\OpenApi3\Tests\Expected\DiscriminatorUnion\Model\Dog::class, 'json', $context);
            }
            $object->integerValuesMapping = $value_2;
            unset($data['integerValuesMapping']);
        }
        if (\array_key_exists('noMapping', $data)) {
            $value_3 = $data['noMapping'];
            if (is_array($data['noMapping']) and (isset($data['noMapping']['petType']) and $data['noMapping']['petType'] == 'Cat')) {
                $value_3 = $this->denormalizer->denormalize($data['noMapping'], \Jane\Component\OpenApi3\Tests\Expected\DiscriminatorUnion\Model\Cat::class, 'json', $context);
            } elseif (is_array($data['noMapping']) and (isset($data['noMapping']['petType']) and $data['noMapping']['petType'] == 'Dog')) {
                $value_3 = $this->denormalizer->denormalize($data['noMapping'], \Jane\Component\OpenApi3\Tests\Expected\DiscriminatorUnion\Model\Dog::class, 'json', $context);
            }
            $object->noMapping = $value_3;
            unset($data['noMapping']);
        }
        if (\array_key_exists('inlineBranch', $data)) {
            $value_4 = $data['inlineBranch'];
            if (is_array($data['inlineBranch']) and (isset($data['inlineBranch']['petType']) and $data['inlineBranch']['petType'] == 'cat')) {
                $value_4 = $this->denormalizer->denormalize($data['inlineBranch'], \Jane\Component\OpenApi3\Tests\Expected\DiscriminatorUnion\Model\Cat::class, 'json', $context);
            } elseif (is_array($data['inlineBranch']) and (isset($data['inlineBranch']['petType']) and $data['inlineBranch']['petType'] == 'bird')) {
                $value_4 = $this->denormalizer->denormalize($data['inlineBranch'], \Jane\Component\OpenApi3\Tests\Expected\DiscriminatorUnion\Model\OwnerInlineBranchOneOf1::class, 'json', $context);
            }
            $object->inlineBranch = $value_4;
            unset($data['inlineBranch']);
        }
        if (\array_key_exists('nullablePet', $data) && $data['nullablePet'] !== null) {
            $object->nullablePet = $this->denormalizer->denormalize($data['nullablePet'], \Jane\Component\OpenApi3\Tests\Expected\DiscriminatorUnion\Model\Cat::class, 'json', $context);
            unset($data['nullablePet']);
        }
        elseif (\array_key_exists('nullablePet', $data)) {
            $object->nullablePet = null;
            unset($data['nullablePet']);
        }
        if (\array_key_exists('singleReference', $data)) {
            $object->singleReference = $this->denormalizer->denormalize($data['singleReference'], \Jane\Component\OpenApi3\Tests\Expected\DiscriminatorUnion\Model\Dog::class, 'json', $context);
            unset($data['singleReference']);
        }
        if (\array_key_exists('pet', $data)) {
            $object->pet = $this->denormalizer->denormalize($data['pet'], \Jane\Component\OpenApi3\Tests\Expected\DiscriminatorUnion\Model\Pet::class, 'json', $context);
            unset($data['pet']);
        }
        foreach ($data as $key => $value_5) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value_5;
            }
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('bareNameMapping', get_object_vars($data)) && null !== ($data->bareNameMapping ?? null)) {
            $value = $data->bareNameMapping;
            if (is_object($data->bareNameMapping)) {
                $normalized = $this->normalizer->normalize($data->bareNameMapping, 'json', $context);
                $value = \is_iterable($normalized) ? new \Jane\Component\OpenApi3\Tests\Expected\DiscriminatorUnion\Runtime\JsonObject($normalized) : $normalized;
            } elseif (is_object($data->bareNameMapping)) {
                $normalized_1 = $this->normalizer->normalize($data->bareNameMapping, 'json', $context);
                $value = \is_iterable($normalized_1) ? new \Jane\Component\OpenApi3\Tests\Expected\DiscriminatorUnion\Runtime\JsonObject($normalized_1) : $normalized_1;
            }
            $dataArray['bareNameMapping'] = $value;
        }
        if (array_key_exists('severalValuesMapping', get_object_vars($data)) && null !== ($data->severalValuesMapping ?? null)) {
            $value_1 = $data->severalValuesMapping;
            if (is_object($data->severalValuesMapping)) {
                $normalized_2 = $this->normalizer->normalize($data->severalValuesMapping, 'json', $context);
                $value_1 = \is_iterable($normalized_2) ? new \Jane\Component\OpenApi3\Tests\Expected\DiscriminatorUnion\Runtime\JsonObject($normalized_2) : $normalized_2;
            } elseif (is_object($data->severalValuesMapping)) {
                $normalized_3 = $this->normalizer->normalize($data->severalValuesMapping, 'json', $context);
                $value_1 = \is_iterable($normalized_3) ? new \Jane\Component\OpenApi3\Tests\Expected\DiscriminatorUnion\Runtime\JsonObject($normalized_3) : $normalized_3;
            }
            $dataArray['severalValuesMapping'] = $value_1;
        }
        if (array_key_exists('integerValuesMapping', get_object_vars($data)) && null !== ($data->integerValuesMapping ?? null)) {
            $value_2 = $data->integerValuesMapping;
            if (is_object($data->integerValuesMapping)) {
                $normalized_4 = $this->normalizer->normalize($data->integerValuesMapping, 'json', $context);
                $value_2 = \is_iterable($normalized_4) ? new \Jane\Component\OpenApi3\Tests\Expected\DiscriminatorUnion\Runtime\JsonObject($normalized_4) : $normalized_4;
            } elseif (is_object($data->integerValuesMapping)) {
                $normalized_5 = $this->normalizer->normalize($data->integerValuesMapping, 'json', $context);
                $value_2 = \is_iterable($normalized_5) ? new \Jane\Component\OpenApi3\Tests\Expected\DiscriminatorUnion\Runtime\JsonObject($normalized_5) : $normalized_5;
            }
            $dataArray['integerValuesMapping'] = $value_2;
        }
        if (array_key_exists('noMapping', get_object_vars($data)) && null !== ($data->noMapping ?? null)) {
            $value_3 = $data->noMapping;
            if (is_object($data->noMapping)) {
                $normalized_6 = $this->normalizer->normalize($data->noMapping, 'json', $context);
                $value_3 = \is_iterable($normalized_6) ? new \Jane\Component\OpenApi3\Tests\Expected\DiscriminatorUnion\Runtime\JsonObject($normalized_6) : $normalized_6;
            } elseif (is_object($data->noMapping)) {
                $normalized_7 = $this->normalizer->normalize($data->noMapping, 'json', $context);
                $value_3 = \is_iterable($normalized_7) ? new \Jane\Component\OpenApi3\Tests\Expected\DiscriminatorUnion\Runtime\JsonObject($normalized_7) : $normalized_7;
            }
            $dataArray['noMapping'] = $value_3;
        }
        if (array_key_exists('inlineBranch', get_object_vars($data)) && null !== ($data->inlineBranch ?? null)) {
            $value_4 = $data->inlineBranch;
            if (is_object($data->inlineBranch)) {
                $normalized_8 = $this->normalizer->normalize($data->inlineBranch, 'json', $context);
                $value_4 = \is_iterable($normalized_8) ? new \Jane\Component\OpenApi3\Tests\Expected\DiscriminatorUnion\Runtime\JsonObject($normalized_8) : $normalized_8;
            } elseif (is_object($data->inlineBranch)) {
                $normalized_9 = $this->normalizer->normalize($data->inlineBranch, 'json', $context);
                $value_4 = \is_iterable($normalized_9) ? new \Jane\Component\OpenApi3\Tests\Expected\DiscriminatorUnion\Runtime\JsonObject($normalized_9) : $normalized_9;
            }
            $dataArray['inlineBranch'] = $value_4;
        }
        if (array_key_exists('nullablePet', get_object_vars($data)) && null !== ($data->nullablePet ?? null)) {
            $normalized_10 = $this->normalizer->normalize($data->nullablePet, 'json', $context);
            $dataArray['nullablePet'] = \is_iterable($normalized_10) ? new \Jane\Component\OpenApi3\Tests\Expected\DiscriminatorUnion\Runtime\JsonObject($normalized_10) : $normalized_10;
        }
        if (array_key_exists('singleReference', get_object_vars($data)) && null !== ($data->singleReference ?? null)) {
            $normalized_11 = $this->normalizer->normalize($data->singleReference, 'json', $context);
            $dataArray['singleReference'] = \is_iterable($normalized_11) ? new \Jane\Component\OpenApi3\Tests\Expected\DiscriminatorUnion\Runtime\JsonObject($normalized_11) : $normalized_11;
        }
        if (array_key_exists('pet', get_object_vars($data)) && null !== ($data->pet ?? null)) {
            $normalized_12 = $this->normalizer->normalize($data->pet, 'json', $context);
            $dataArray['pet'] = \is_iterable($normalized_12) ? new \Jane\Component\OpenApi3\Tests\Expected\DiscriminatorUnion\Runtime\JsonObject($normalized_12) : $normalized_12;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value_5) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_5;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Jane\Component\OpenApi3\Tests\Expected\DiscriminatorUnion\Model\Owner::class => false];
    }
}