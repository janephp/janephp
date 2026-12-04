<?php

namespace Jane\Component\OpenApi2\Guesser;

use Jane\Component\JsonSchemaRuntime\Reference;
use Jane\Component\OpenApi2\JsonSchema\Model\BodyParameter;
use Jane\Component\OpenApi2\JsonSchema\Model\FormDataParameterSubSchema;
use Jane\Component\OpenApi2\JsonSchema\Model\HeaderParameterSubSchema;
use Jane\Component\OpenApi2\JsonSchema\Model\PathParameterSubSchema;
use Jane\Component\OpenApi2\JsonSchema\Model\QueryParameterSubSchema;
use Jane\Component\OpenApiCommon\Guesser\GuessClass as BaseGuessClass;

class GuessClass extends BaseGuessClass
{
    public function resolveParameter(Reference $parameter)
    {
        return $this->resolveParameterWithReference($parameter)[1];
    }

    /**
     * Resolve a parameter reference, following a chain of references to the parameter.
     *
     * A cycle stops on the reference that closes it, which is returned unresolved.
     *
     * @return array{0: string, 1: mixed} the reference of the parameter (the last hop) and the parameter
     */
    public function resolveParameterWithReference(Reference $parameter): array
    {
        $visited = [];
        do {
            $reference = (string) $parameter->getMergedUri();
            $visited[$reference] = true;
            $parameter = $parameter->resolve(fn ($value) => $this->denormalizeParameter($value, $parameter));
        } while ($parameter instanceof Reference && !isset($visited[(string) $parameter->getMergedUri()]));

        return [$reference, $parameter];
    }

    private function denormalizeParameter(mixed $value, Reference $reference): mixed
    {
        if (\is_array($value) && \is_string($value['$ref'] ?? null)) {
            return new Reference($value['$ref'], (string) $reference->getMergedUri()->withFragment(''));
        }

        if (\is_array($value) && \array_key_exists('in', $value)) {
            $classToDenormalize = match ($value['in']) {
                'body' => BodyParameter::class,
                'header' => HeaderParameterSubSchema::class,
                'formData' => FormDataParameterSubSchema::class,
                'query' => QueryParameterSubSchema::class,
                'path' => PathParameterSubSchema::class,
            };

            return $this->denormalizer->denormalize($value, $classToDenormalize, 'json', [
                'document-origin' => (string) $reference->getMergedUri()->withFragment(''),
            ]);
        }

        return $value;
    }
}
