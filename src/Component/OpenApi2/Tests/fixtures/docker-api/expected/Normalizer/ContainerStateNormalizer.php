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
class ContainerStateNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Docker\Api\Model\ContainerState::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Docker\Api\Model\ContainerState::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Docker\Api\Model\ContainerState();
        if (null === $data || false === \is_array($data)) {
            if (!($context['skip_validation'] ?? false)) {
                $this->validate($data, $this->getValidationConstraint(\Docker\Api\Validator\ContainerStateConstraint::class, static fn() => new \Docker\Api\Validator\ContainerStateConstraint()));
            }
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Docker\Api\Model\ContainerState::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (!($context['skip_validation'] ?? false)) {
            $this->validate($data, $this->getValidationConstraint(\Docker\Api\Validator\ContainerStateConstraint::class, static fn() => new \Docker\Api\Validator\ContainerStateConstraint()));
        }
        if (\array_key_exists('Running', $data) && \is_int($data['Running'])) {
            $data['Running'] = (bool) $data['Running'];
        }
        if (\array_key_exists('Paused', $data) && \is_int($data['Paused'])) {
            $data['Paused'] = (bool) $data['Paused'];
        }
        if (\array_key_exists('Restarting', $data) && \is_int($data['Restarting'])) {
            $data['Restarting'] = (bool) $data['Restarting'];
        }
        if (\array_key_exists('OOMKilled', $data) && \is_int($data['OOMKilled'])) {
            $data['OOMKilled'] = (bool) $data['OOMKilled'];
        }
        if (\array_key_exists('Dead', $data) && \is_int($data['Dead'])) {
            $data['Dead'] = (bool) $data['Dead'];
        }
        $nestedContext = ['skip_validation' => true] + $context + ['caller_skip_validation' => $context['skip_validation'] ?? false];
        if (\array_key_exists('Status', $data)) {
            $object->status = $data['Status'];
        }
        if (\array_key_exists('Running', $data)) {
            $object->running = $data['Running'];
        }
        if (\array_key_exists('Paused', $data)) {
            $object->paused = $data['Paused'];
        }
        if (\array_key_exists('Restarting', $data)) {
            $object->restarting = $data['Restarting'];
        }
        if (\array_key_exists('OOMKilled', $data)) {
            $object->oOMKilled = $data['OOMKilled'];
        }
        if (\array_key_exists('Dead', $data)) {
            $object->dead = $data['Dead'];
        }
        if (\array_key_exists('Pid', $data)) {
            $object->pid = $data['Pid'];
        }
        if (\array_key_exists('ExitCode', $data)) {
            $object->exitCode = $data['ExitCode'];
        }
        if (\array_key_exists('Error', $data)) {
            $object->error = $data['Error'];
        }
        if (\array_key_exists('StartedAt', $data)) {
            $object->startedAt = $data['StartedAt'];
        }
        if (\array_key_exists('FinishedAt', $data)) {
            $object->finishedAt = $data['FinishedAt'];
        }
        if (\array_key_exists('Health', $data)) {
            $object->health = $this->denormalizer->denormalize($data['Health'], \Docker\Api\Model\Health::class, 'json', $nestedContext);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        $nestedContext = ['skip_validation' => true] + $context + ['caller_skip_validation' => $context['skip_validation'] ?? false];
        if (array_key_exists('status', get_object_vars($data)) && null !== ($data->status ?? null)) {
            $dataArray['Status'] = $data->status;
        }
        if (array_key_exists('running', get_object_vars($data)) && null !== ($data->running ?? null)) {
            $dataArray['Running'] = $data->running;
        }
        if (array_key_exists('paused', get_object_vars($data)) && null !== ($data->paused ?? null)) {
            $dataArray['Paused'] = $data->paused;
        }
        if (array_key_exists('restarting', get_object_vars($data)) && null !== ($data->restarting ?? null)) {
            $dataArray['Restarting'] = $data->restarting;
        }
        if (array_key_exists('oOMKilled', get_object_vars($data)) && null !== ($data->oOMKilled ?? null)) {
            $dataArray['OOMKilled'] = $data->oOMKilled;
        }
        if (array_key_exists('dead', get_object_vars($data)) && null !== ($data->dead ?? null)) {
            $dataArray['Dead'] = $data->dead;
        }
        if (array_key_exists('pid', get_object_vars($data)) && null !== ($data->pid ?? null)) {
            $dataArray['Pid'] = $data->pid;
        }
        if (array_key_exists('exitCode', get_object_vars($data)) && null !== ($data->exitCode ?? null)) {
            $dataArray['ExitCode'] = $data->exitCode;
        }
        if (array_key_exists('error', get_object_vars($data)) && null !== ($data->error ?? null)) {
            $dataArray['Error'] = $data->error;
        }
        if (array_key_exists('startedAt', get_object_vars($data)) && null !== ($data->startedAt ?? null)) {
            $dataArray['StartedAt'] = $data->startedAt;
        }
        if (array_key_exists('finishedAt', get_object_vars($data)) && null !== ($data->finishedAt ?? null)) {
            $dataArray['FinishedAt'] = $data->finishedAt;
        }
        if (array_key_exists('health', get_object_vars($data)) && null !== ($data->health ?? null)) {
            $normalized = $this->normalizer->normalize($data->health, 'json', $nestedContext);
            $dataArray['Health'] = \is_iterable($normalized) ? new \Docker\Api\Runtime\JsonObject($normalized) : $normalized;
        }
        if (!($context['skip_validation'] ?? false)) {
            $this->validate($dataArray, $this->getValidationConstraint(\Docker\Api\Validator\ContainerStateConstraint::class, static fn() => new \Docker\Api\Validator\ContainerStateConstraint()));
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Docker\Api\Model\ContainerState::class => false];
    }
}