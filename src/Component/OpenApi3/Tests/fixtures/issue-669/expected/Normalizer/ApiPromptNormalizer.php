<?php

namespace Jane\Generated\DigitalOcean\Normalizer;

use Jane\Component\JsonSchemaRuntime\Reference;
use Jane\Generated\DigitalOcean\Runtime\Normalizer\CheckArray;
use Jane\Generated\DigitalOcean\Runtime\Normalizer\ValidatorTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;
class ApiPromptNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Jane\Generated\DigitalOcean\Model\ApiPrompt::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Jane\Generated\DigitalOcean\Model\ApiPrompt::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Jane\Generated\DigitalOcean\Model\ApiPrompt();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Jane\Generated\DigitalOcean\Model\ApiPrompt::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('evaluation_trace_spans', $data)) {
            $values = [];
            foreach ($data['evaluation_trace_spans'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \Jane\Generated\DigitalOcean\Model\ApiEvaluationTraceSpan::class, 'json', $context);
            }
            $object->evaluationTraceSpans = $values;
            unset($data['evaluation_trace_spans']);
        }
        if (\array_key_exists('ground_truth', $data)) {
            $object->groundTruth = $data['ground_truth'];
            unset($data['ground_truth']);
        }
        if (\array_key_exists('input', $data)) {
            $object->input = $data['input'];
            unset($data['input']);
        }
        if (\array_key_exists('input_tokens', $data)) {
            $object->inputTokens = $data['input_tokens'];
            unset($data['input_tokens']);
        }
        if (\array_key_exists('output', $data)) {
            $object->output = $data['output'];
            unset($data['output']);
        }
        if (\array_key_exists('output_tokens', $data)) {
            $object->outputTokens = $data['output_tokens'];
            unset($data['output_tokens']);
        }
        if (\array_key_exists('prompt_chunks', $data)) {
            $values_1 = [];
            foreach ($data['prompt_chunks'] as $value_1) {
                $values_1[] = $this->denormalizer->denormalize($value_1, \Jane\Generated\DigitalOcean\Model\ApiPromptChunk::class, 'json', $context);
            }
            $object->promptChunks = $values_1;
            unset($data['prompt_chunks']);
        }
        if (\array_key_exists('prompt_id', $data)) {
            $object->promptId = $data['prompt_id'];
            unset($data['prompt_id']);
        }
        if (\array_key_exists('prompt_level_metric_results', $data)) {
            $values_2 = [];
            foreach ($data['prompt_level_metric_results'] as $value_2) {
                $values_2[] = $this->denormalizer->denormalize($value_2, \Jane\Generated\DigitalOcean\Model\ApiEvaluationMetricResult::class, 'json', $context);
            }
            $object->promptLevelMetricResults = $values_2;
            unset($data['prompt_level_metric_results']);
        }
        if (\array_key_exists('trace_id', $data)) {
            $object->traceId = $data['trace_id'];
            unset($data['trace_id']);
        }
        foreach ($data as $key => $value_3) {
            if (preg_match('/.*/', (string) $key)) {
                $object[$key] = $value_3;
            }
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (array_key_exists('evaluationTraceSpans', get_object_vars($data)) && null !== ($data->evaluationTraceSpans ?? null)) {
            $values = [];
            foreach ($data->evaluationTraceSpans as $value) {
                $normalized = $value === null ? null : $this->normalizer->normalize($value, 'json', $context);
                $values[] = \is_iterable($normalized) ? new \Jane\Generated\DigitalOcean\Runtime\JsonObject($normalized) : $normalized;
            }
            $dataArray['evaluation_trace_spans'] = $values;
        }
        if (array_key_exists('groundTruth', get_object_vars($data)) && null !== ($data->groundTruth ?? null)) {
            $dataArray['ground_truth'] = $data->groundTruth;
        }
        if (array_key_exists('input', get_object_vars($data)) && null !== ($data->input ?? null)) {
            $dataArray['input'] = $data->input;
        }
        if (array_key_exists('inputTokens', get_object_vars($data)) && null !== ($data->inputTokens ?? null)) {
            $dataArray['input_tokens'] = $data->inputTokens;
        }
        if (array_key_exists('output', get_object_vars($data)) && null !== ($data->output ?? null)) {
            $dataArray['output'] = $data->output;
        }
        if (array_key_exists('outputTokens', get_object_vars($data)) && null !== ($data->outputTokens ?? null)) {
            $dataArray['output_tokens'] = $data->outputTokens;
        }
        if (array_key_exists('promptChunks', get_object_vars($data)) && null !== ($data->promptChunks ?? null)) {
            $values_1 = [];
            foreach ($data->promptChunks as $value_1) {
                $normalized_1 = $value_1 === null ? null : $this->normalizer->normalize($value_1, 'json', $context);
                $values_1[] = \is_iterable($normalized_1) ? new \Jane\Generated\DigitalOcean\Runtime\JsonObject($normalized_1) : $normalized_1;
            }
            $dataArray['prompt_chunks'] = $values_1;
        }
        if (array_key_exists('promptId', get_object_vars($data)) && null !== ($data->promptId ?? null)) {
            $dataArray['prompt_id'] = $data->promptId;
        }
        if (array_key_exists('promptLevelMetricResults', get_object_vars($data)) && null !== ($data->promptLevelMetricResults ?? null)) {
            $values_2 = [];
            foreach ($data->promptLevelMetricResults as $value_2) {
                $normalized_2 = $value_2 === null ? null : $this->normalizer->normalize($value_2, 'json', $context);
                $values_2[] = \is_iterable($normalized_2) ? new \Jane\Generated\DigitalOcean\Runtime\JsonObject($normalized_2) : $normalized_2;
            }
            $dataArray['prompt_level_metric_results'] = $values_2;
        }
        if (array_key_exists('traceId', get_object_vars($data)) && null !== ($data->traceId ?? null)) {
            $dataArray['trace_id'] = $data->traceId;
        }
        foreach ($data->additionalPropertyEntries() as $key => $value_3) {
            if (preg_match('/.*/', (string) $key)) {
                $dataArray[$key] = $value_3;
            }
        }
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Jane\Generated\DigitalOcean\Model\ApiPrompt::class => false];
    }
}