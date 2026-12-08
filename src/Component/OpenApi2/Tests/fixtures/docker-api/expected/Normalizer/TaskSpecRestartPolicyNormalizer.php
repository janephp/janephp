<?php

namespace Docker\Api\Normalizer;

use Jane\Component\JsonSchemaRuntime\Reference;
use Docker\Api\Runtime\Normalizer\CheckArray;
use Docker\Api\Runtime\Normalizer\ValidatorTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;
class TaskSpecRestartPolicyNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Docker\Api\Model\TaskSpecRestartPolicy::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Docker\Api\Model\TaskSpecRestartPolicy::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Docker\Api\Model\TaskSpecRestartPolicy();
        if (null === $data || false === \is_array($data)) {
            if (!($context['skip_validation'] ?? false)) {
                $this->validate($data, $this->getValidationConstraint(\Docker\Api\Validator\TaskSpecRestartPolicyConstraint::class, static fn() => new \Docker\Api\Validator\TaskSpecRestartPolicyConstraint()));
            }
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Docker\Api\Model\TaskSpecRestartPolicy::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (!($context['skip_validation'] ?? false)) {
            $this->validate($data, $this->getValidationConstraint(\Docker\Api\Validator\TaskSpecRestartPolicyConstraint::class, static fn() => new \Docker\Api\Validator\TaskSpecRestartPolicyConstraint()));
        }
        if (\array_key_exists('Condition', $data)) {
            $object->condition = $data['Condition'];
        }
        if (\array_key_exists('Delay', $data)) {
            $object->delay = $data['Delay'];
        }
        if (\array_key_exists('MaxAttempts', $data)) {
            $object->maxAttempts = $data['MaxAttempts'];
        }
        if (\array_key_exists('Window', $data)) {
            $object->window = $data['Window'];
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('condition', get_object_vars($data)) && null !== ($data->condition ?? null)) {
            $dataArray['Condition'] = $data->condition;
        }
        if (array_key_exists('delay', get_object_vars($data)) && null !== ($data->delay ?? null)) {
            $dataArray['Delay'] = $data->delay;
        }
        if (array_key_exists('maxAttempts', get_object_vars($data)) && null !== ($data->maxAttempts ?? null) && $data->maxAttempts !== 0) {
            $dataArray['MaxAttempts'] = $data->maxAttempts;
        }
        if (array_key_exists('window', get_object_vars($data)) && null !== ($data->window ?? null) && $data->window !== 0) {
            $dataArray['Window'] = $data->window;
        }
        if (!($context['skip_validation'] ?? false)) {
            $this->validate($dataArray, $this->getValidationConstraint(\Docker\Api\Validator\TaskSpecRestartPolicyConstraint::class, static fn() => new \Docker\Api\Validator\TaskSpecRestartPolicyConstraint()));
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Docker\Api\Model\TaskSpecRestartPolicy::class => false];
    }
}