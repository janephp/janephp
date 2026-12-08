<?php

namespace Jane\OpenApi2\Tests\Expected\WhitelistedPathsArrayNotation\Normalizer;

use Jane\Component\JsonSchemaRuntime\Reference;
use Jane\OpenApi2\Tests\Expected\WhitelistedPathsArrayNotation\Runtime\Normalizer\CheckArray;
use Jane\OpenApi2\Tests\Expected\WhitelistedPathsArrayNotation\Runtime\Normalizer\ValidatorTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\DenormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareInterface;
use Symfony\Component\Serializer\Normalizer\NormalizerAwareTrait;
use Symfony\Component\Serializer\Normalizer\NormalizerInterface;
class ProjectsNormalizer implements DenormalizerInterface, NormalizerInterface, DenormalizerAwareInterface, NormalizerAwareInterface
{
    use DenormalizerAwareTrait;
    use NormalizerAwareTrait;
    use CheckArray;
    use ValidatorTrait;
    public function supportsDenormalization(mixed $data, string $type, ?string $format = null, array $context = []): bool
    {
        return $type === \Jane\OpenApi2\Tests\Expected\WhitelistedPathsArrayNotation\Model\Projects::class;
    }
    public function supportsNormalization(mixed $data, ?string $format = null, array $context = []): bool
    {
        return is_object($data) && get_class($data) === \Jane\OpenApi2\Tests\Expected\WhitelistedPathsArrayNotation\Model\Projects::class;
    }
    public function denormalize(mixed $data, string $type, ?string $format = null, array $context = []): mixed
    {
        $object = new \Jane\OpenApi2\Tests\Expected\WhitelistedPathsArrayNotation\Model\Projects();
        if (null === $data || false === \is_array($data)) {
            if (null === $data) {
                return $object;
            }
            throw \Symfony\Component\Serializer\Exception\NotNormalizableValueException::createForUnexpectedDataType(\sprintf('The data should be an object to be denormalized into "%s", "%s" given.', \Jane\OpenApi2\Tests\Expected\WhitelistedPathsArrayNotation\Model\Projects::class, \get_debug_type($data)), $data, ['array'], $context['deserialization_path'] ?? null);
        }
        if (isset($data['$ref']) && \is_string($data['$ref']) && isset($context['document-origin']) && !isset($data['type']) && !isset($data['properties']) && !isset($data['allOf'])) {
            return new Reference($data['$ref'], $context['document-origin']);
        }
        if (isset($data['$recursiveRef']) && \is_string($data['$recursiveRef']) && isset($context['document-origin'])) {
            return new Reference($data['$recursiveRef'], $context['document-origin']);
        }
        if (\array_key_exists('projects', $data)) {
            $values = [];
            foreach ($data['projects'] as $value) {
                $values[] = $this->denormalizer->denormalize($value, \Jane\OpenApi2\Tests\Expected\WhitelistedPathsArrayNotation\Model\Project::class, 'json', $context);
            }
            $object->projects = $values;
        }
        if (\array_key_exists('per_page', $data)) {
            $object->perPage = $data['per_page'];
        }
        if (\array_key_exists('total_pages', $data)) {
            $object->totalPages = $data['total_pages'];
        }
        if (\array_key_exists('total_entries', $data)) {
            $object->totalEntries = $data['total_entries'];
        }
        if (\array_key_exists('next_page', $data)) {
            $object->nextPage = $data['next_page'];
        }
        if (\array_key_exists('previous_page', $data)) {
            $object->previousPage = $data['previous_page'];
        }
        if (\array_key_exists('page', $data)) {
            $object->page = $data['page'];
        }
        if (\array_key_exists('links', $data)) {
            $object->links = $this->denormalizer->denormalize($data['links'], \Jane\OpenApi2\Tests\Expected\WhitelistedPathsArrayNotation\Model\PaginationLinks::class, 'json', $context);
        }
        return $object;
    }
    public function normalize(mixed $data, ?string $format = null, array $context = []): array|string|int|float|bool|\ArrayObject|null
    {
        $dataArray = [];
        if (!array_key_exists('projects', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Jane\OpenApi2\Tests\Expected\WhitelistedPathsArrayNotation\Model\Projects::class, 'projects');
        }
        $values = null;
        if (null !== $data->projects) {
            $values = [];
            foreach ($data->projects as $value) {
                $normalized = $value === null ? null : $this->normalizer->normalize($value, 'json', $context);
                $values[] = \is_iterable($normalized) ? new \Jane\OpenApi2\Tests\Expected\WhitelistedPathsArrayNotation\Runtime\JsonObject($normalized) : $normalized;
            }
        }
        $dataArray['projects'] = $values;
        if (!array_key_exists('perPage', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Jane\OpenApi2\Tests\Expected\WhitelistedPathsArrayNotation\Model\Projects::class, 'perPage');
        }
        $dataArray['per_page'] = $data->perPage;
        if (!array_key_exists('totalPages', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Jane\OpenApi2\Tests\Expected\WhitelistedPathsArrayNotation\Model\Projects::class, 'totalPages');
        }
        $dataArray['total_pages'] = $data->totalPages;
        if (!array_key_exists('totalEntries', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Jane\OpenApi2\Tests\Expected\WhitelistedPathsArrayNotation\Model\Projects::class, 'totalEntries');
        }
        $dataArray['total_entries'] = $data->totalEntries;
        if (!array_key_exists('nextPage', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Jane\OpenApi2\Tests\Expected\WhitelistedPathsArrayNotation\Model\Projects::class, 'nextPage');
        }
        $dataArray['next_page'] = $data->nextPage;
        if (!array_key_exists('previousPage', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Jane\OpenApi2\Tests\Expected\WhitelistedPathsArrayNotation\Model\Projects::class, 'previousPage');
        }
        $dataArray['previous_page'] = $data->previousPage;
        if (!array_key_exists('page', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Jane\OpenApi2\Tests\Expected\WhitelistedPathsArrayNotation\Model\Projects::class, 'page');
        }
        $dataArray['page'] = $data->page;
        if (!array_key_exists('links', get_object_vars($data))) {
            throw new \Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException(\Jane\OpenApi2\Tests\Expected\WhitelistedPathsArrayNotation\Model\Projects::class, 'links');
        }
        $normalized_1 = $data->links === null ? null : $this->normalizer->normalize($data->links, 'json', $context);
        $dataArray['links'] = \is_iterable($normalized_1) ? new \Jane\OpenApi2\Tests\Expected\WhitelistedPathsArrayNotation\Runtime\JsonObject($normalized_1) : $normalized_1;
        return $dataArray;
    }
    public function getSupportedTypes(?string $format = null): array
    {
        return [\Jane\OpenApi2\Tests\Expected\WhitelistedPathsArrayNotation\Model\Projects::class => false];
    }
}