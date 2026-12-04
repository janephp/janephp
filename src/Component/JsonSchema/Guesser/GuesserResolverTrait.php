<?php

namespace Jane\Component\JsonSchema\Guesser;

use Jane\Component\JsonSchemaRuntime\Reference;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;

trait GuesserResolverTrait
{
    protected DenormalizerInterface $denormalizer;

    /**
     * Resolve a reference with a denormalizer.
     */
    public function resolve(Reference $reference, string $class): object
    {
        $result = $reference;

        while ($result instanceof Reference) {
            $result = $result->resolve(function ($data) use ($result, $class) {
                return $this->denormalizer->denormalize($data, $class, 'json', [
                    'document-origin' => (string) $result->getMergedUri()->withFragment(''),
                ]);
            });
        }

        return $result;
    }

    /**
     * Follow a reference, and the references it targets, to the raw data of the last one.
     *
     * @return array{0: Reference, 1: mixed} the last reference of the chain and the data it targets
     */
    public function resolveRawData(Reference $reference): array
    {
        $visited = [];

        while (true) {
            $data = $reference->resolve();
            $visited[(string) $reference->getMergedUri()] = true;

            if (!\is_array($data) || !\is_string($data['$ref'] ?? null)) {
                return [$reference, $data];
            }

            $next = new Reference($data['$ref'], (string) $reference->getMergedUri()->withFragment(''));

            if (isset($visited[(string) $next->getMergedUri()])) {
                return [$reference, $data];
            }

            $reference = $next;
        }
    }
}
