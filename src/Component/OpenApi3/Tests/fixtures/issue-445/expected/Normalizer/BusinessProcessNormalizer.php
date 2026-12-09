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
class BusinessProcessNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \PicturePark\API\Model\BusinessProcess::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \PicturePark\API\Model\BusinessProcess::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \PicturePark\API\Model\BusinessProcess();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \PicturePark\API\Model\BusinessProcess::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (array_key_exists('kind', $data) and 'BusinessProcessDetails' === $data['kind']) {
            return $this->denormalizer->denormalize($data, 'PicturePark\API\Model\BusinessProcessDetails', $format, $context);
        }
        if (\array_key_exists('supportsCancellation', $data) && \is_int($data['supportsCancellation'])) {
            $data['supportsCancellation'] = (bool) $data['supportsCancellation'];
        }
        if (\array_key_exists('finished', $data) && \is_int($data['finished'])) {
            $data['finished'] = (bool) $data['finished'];
        }
        if (\array_key_exists('id', $data)) {
            $object->id = $data['id'];
        }
        if (\array_key_exists('processDefinitionId', $data)) {
            $object->processDefinitionId = $data['processDefinitionId'];
        }
        if (\array_key_exists('referenceId', $data) && $data['referenceId'] !== null) {
            $object->referenceId = $data['referenceId'];
        }
        elseif (\array_key_exists('referenceId', $data)) {
            $object->referenceId = null;
        }
        if (\array_key_exists('referenceDocType', $data) && $data['referenceDocType'] !== null) {
            $object->referenceDocType = $data['referenceDocType'];
        }
        elseif (\array_key_exists('referenceDocType', $data)) {
            $object->referenceDocType = null;
        }
        if (\array_key_exists('supportsCancellation', $data)) {
            $object->supportsCancellation = $data['supportsCancellation'];
        }
        if (\array_key_exists('businessProcessScope', $data)) {
            $value = $data['businessProcessScope'];
            if (is_string($data['businessProcessScope'])) {
                $value = $data['businessProcessScope'];
            }
            $object->businessProcessScope = $value;
        }
        if (\array_key_exists('lifeCycle', $data)) {
            $value_1 = $data['lifeCycle'];
            if (is_string($data['lifeCycle'])) {
                $value_1 = $data['lifeCycle'];
            }
            $object->lifeCycle = $value_1;
        }
        if (\array_key_exists('startDate', $data)) {
            $date = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['startDate']);
            if (false === $date) {
                if (is_string($data['startDate']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['startDate'])) {
                    try {
                        $date = new \DateTime($data['startDate']);
                    } catch (\Exception) {
                        throw new \PicturePark\API\Runtime\Normalizer\InvalidDateException($data['startDate'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \PicturePark\API\Runtime\Normalizer\InvalidDateException($data['startDate'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->startDate = $date;
        }
        if (\array_key_exists('endDate', $data)) {
            $date_1 = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['endDate']);
            if (false === $date_1) {
                if (is_string($data['endDate']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['endDate'])) {
                    try {
                        $date_1 = new \DateTime($data['endDate']);
                    } catch (\Exception) {
                        throw new \PicturePark\API\Runtime\Normalizer\InvalidDateException($data['endDate'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \PicturePark\API\Runtime\Normalizer\InvalidDateException($data['endDate'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->endDate = $date_1;
        }
        if (\array_key_exists('finished', $data)) {
            $object->finished = $data['finished'];
        }
        if (\array_key_exists('stateHistory', $data) && $data['stateHistory'] !== null) {
            $values = [];
            foreach ($data['stateHistory'] as $value_2) {
                $values[] = $this->denormalizer->denormalize($value_2, \PicturePark\API\Model\BusinessProcessState::class, 'json', $context);
            }
            $object->stateHistory = $values;
        }
        elseif (\array_key_exists('stateHistory', $data)) {
            $object->stateHistory = null;
        }
        if (\array_key_exists('currentState', $data) && $data['currentState'] !== null) {
            $object->currentState = $data['currentState'];
        }
        elseif (\array_key_exists('currentState', $data)) {
            $object->currentState = null;
        }
        if (\array_key_exists('lastReportedProgress', $data) && $data['lastReportedProgress'] !== null) {
            $date_2 = \DateTime::createFromFormat('Y-m-d\TH:i:sP', $data['lastReportedProgress']);
            if (false === $date_2) {
                if (is_string($data['lastReportedProgress']) and 1 === preg_match('/^\d{4}-\d{2}-\d{2}[Tt]\d{2}:\d{2}:\d{2}(?:\.\d+)?(?:[Zz]|[+-]\d{2}:\d{2})$/', $data['lastReportedProgress'])) {
                    try {
                        $date_2 = new \DateTime($data['lastReportedProgress']);
                    } catch (\Exception) {
                        throw new \PicturePark\API\Runtime\Normalizer\InvalidDateException($data['lastReportedProgress'], 'Y-m-d\TH:i:sP');
                    }
                } else {
                    throw new \PicturePark\API\Runtime\Normalizer\InvalidDateException($data['lastReportedProgress'], 'Y-m-d\TH:i:sP');
                }
            }
            $object->lastReportedProgress = $date_2;
        }
        elseif (\array_key_exists('lastReportedProgress', $data)) {
            $object->lastReportedProgress = null;
        }
        if (\array_key_exists('continuationBusinessProcessId', $data) && $data['continuationBusinessProcessId'] !== null) {
            $object->continuationBusinessProcessId = $data['continuationBusinessProcessId'];
        }
        elseif (\array_key_exists('continuationBusinessProcessId', $data)) {
            $object->continuationBusinessProcessId = null;
        }
        if (\array_key_exists('kind', $data)) {
            $object->kind = $data['kind'];
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (null !== ($data->kind ?? null) and 'BusinessProcessDetails' === $data->kind and $data instanceof \PicturePark\API\Model\BusinessProcessDetails) {
            return $this->normalizer->normalize($data, $format, $context);
        }
        if (!array_key_exists('id', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\PicturePark\API\Model\BusinessProcess::class, 'id');
        }
        $dataArray['id'] = $data->id;
        if (!array_key_exists('processDefinitionId', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\PicturePark\API\Model\BusinessProcess::class, 'processDefinitionId');
        }
        $dataArray['processDefinitionId'] = $data->processDefinitionId;
        if (array_key_exists('referenceId', get_object_vars($data)) && null !== ($data->referenceId ?? null)) {
            $dataArray['referenceId'] = $data->referenceId;
        }
        if (array_key_exists('referenceDocType', get_object_vars($data)) && null !== ($data->referenceDocType ?? null)) {
            $dataArray['referenceDocType'] = $data->referenceDocType;
        }
        if (!array_key_exists('supportsCancellation', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\PicturePark\API\Model\BusinessProcess::class, 'supportsCancellation');
        }
        $dataArray['supportsCancellation'] = $data->supportsCancellation;
        if (!array_key_exists('businessProcessScope', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\PicturePark\API\Model\BusinessProcess::class, 'businessProcessScope');
        }
        $value = $data->businessProcessScope;
        if (is_string($data->businessProcessScope)) {
            $value = $data->businessProcessScope;
        }
        $dataArray['businessProcessScope'] = $value;
        if (!array_key_exists('lifeCycle', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\PicturePark\API\Model\BusinessProcess::class, 'lifeCycle');
        }
        $value_1 = $data->lifeCycle;
        if (is_string($data->lifeCycle)) {
            $value_1 = $data->lifeCycle;
        }
        $dataArray['lifeCycle'] = $value_1;
        if (!array_key_exists('startDate', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\PicturePark\API\Model\BusinessProcess::class, 'startDate');
        }
        $dataArray['startDate'] = $data->startDate->format('000000' === $data->startDate->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        if (!array_key_exists('endDate', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\PicturePark\API\Model\BusinessProcess::class, 'endDate');
        }
        $dataArray['endDate'] = $data->endDate->format('000000' === $data->endDate->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        if (!array_key_exists('finished', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\PicturePark\API\Model\BusinessProcess::class, 'finished');
        }
        $dataArray['finished'] = $data->finished;
        if (array_key_exists('stateHistory', get_object_vars($data)) && null !== ($data->stateHistory ?? null)) {
            $values = [];
            foreach ($data->stateHistory as $value_2) {
                $normalized = $value_2 === null ? null : $this->normalizer->normalize($value_2, 'json', $context);
                $values[] = \is_iterable($normalized) ? new \PicturePark\API\Runtime\JsonObject($normalized) : $normalized;
            }
            $dataArray['stateHistory'] = $values;
        }
        if (array_key_exists('currentState', get_object_vars($data)) && null !== ($data->currentState ?? null)) {
            $dataArray['currentState'] = $data->currentState;
        }
        if (array_key_exists('lastReportedProgress', get_object_vars($data)) && null !== ($data->lastReportedProgress ?? null)) {
            $dataArray['lastReportedProgress'] = $data->lastReportedProgress?->format('000000' === $data->lastReportedProgress?->format('u') ? 'Y-m-d\TH:i:sP' : 'Y-m-d\TH:i:s.uP');
        }
        if (array_key_exists('continuationBusinessProcessId', get_object_vars($data)) && null !== ($data->continuationBusinessProcessId ?? null)) {
            $dataArray['continuationBusinessProcessId'] = $data->continuationBusinessProcessId;
        }
        if (!array_key_exists('kind', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\PicturePark\API\Model\BusinessProcess::class, 'kind');
        }
        $dataArray['kind'] = $data->kind;
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\PicturePark\API\Model\BusinessProcess::class => false];
    }
}