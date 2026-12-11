<?php

namespace Jane\Component\OpenApiCommon\Guesser;

use Jane\Component\JsonSchema\Guesser\Guess\ClassGuess;
use Jane\Component\JsonSchema\Guesser\JsonSchema\AllOfGuesser;
use Jane\Component\JsonSchemaRuntime\Reference;
use Jane\Component\OpenApiCommon\Registry\Registry;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;

class GuessClass
{
    public function __construct(
        private readonly string $schemaClass,
        protected DenormalizerInterface $denormalizer,
    ) {
    }

    public function guessClass(&$schema, string $reference, Registry $registry, ?bool &$array = null): ?ClassGuess
    {
        $array = false;

        if ($schema instanceof Reference) {
            [$reference, $schema] = $this->resolve($schema, $this->schemaClass);
        }

        if ($schema instanceof $this->schemaClass) {
            $type = ($schema->type ?? null);

            if (\is_array($type) ? \in_array('array', $type, true) : 'array' === $type) {
                $array = true;
                $reference .= '/items';
                $items = ($schema->items ?? null);
                $items = $this->getAliasedReference($items, $reference, $registry) ?? $items;

                if ($items instanceof Reference) {
                    [$reference] = $this->resolve($items, $this->schemaClass);
                }
            }
        }

        return $registry->getClass($reference);
    }

    /**
     * The model of a collection that guessClass() does not see: a list of lists of models (any
     * depth from 2), or a map of models (an object schema without properties whose
     * `additionalProperties` has a model).
     *
     * This method never modifies $schema.
     *
     * @return array{ClassGuess, int, bool}|null The model, the depth of the lists (1 for a map) and whether it is a map
     */
    public function guessCollectionClass($schema, string $reference, Registry $registry): ?array
    {
        if ($schema instanceof Reference) {
            [$reference, $schema] = $this->resolve($schema, $this->schemaClass);
        }

        if (!$schema instanceof $this->schemaClass) {
            return null;
        }

        if ($this->hasType($schema, 'array')) {
            $depth = 0;

            while ($schema instanceof $this->schemaClass && $this->hasType($schema, 'array')) {
                ++$depth;
                $reference .= '/items';
                $schema = $schema->items ?? null;
                $schema = $this->getAliasedReference($schema, $reference, $registry) ?? $schema;

                if ($schema instanceof Reference) {
                    [$reference, $schema] = $this->resolve($schema, $this->schemaClass);
                }
            }

            // A list of models is guessClass()'s.
            $classGuess = $depth > 1 ? $registry->getClass($reference) : null;

            return null === $classGuess ? null : [$classGuess, $depth, false];
        }

        if (!$this->hasType($schema, 'object') || [] !== (array) (($schema->properties ?? null) ?? [])) {
            return null;
        }

        $values = $schema->additionalProperties ?? null;
        $reference .= '/additionalProperties';
        $values = $this->getAliasedReference($values, $reference, $registry) ?? $values;

        if ($values instanceof Reference) {
            [$reference] = $this->resolve($values, $this->schemaClass);
        } elseif (!$values instanceof $this->schemaClass) {
            return null;
        }

        $classGuess = $registry->getClass($reference);

        return null === $classGuess ? null : [$classGuess, 1, true];
    }

    /**
     * The reference a nested schema stands for when it only wraps it in allOf (`{allOf: [$ref], nullable: true}`):
     * the AllOfGuesser registers no class for such a schema, it types it with the referenced model. A schema that
     * got its own class keeps it.
     */
    private function getAliasedReference(mixed $schema, string $reference, Registry $registry): ?Reference
    {
        if (!$schema instanceof $this->schemaClass || null !== $registry->getClass($reference)) {
            return null;
        }

        return AllOfGuesser::getWrappedReference($schema);
    }

    private function hasType(object $schema, string $type): bool
    {
        $types = $schema->type ?? null;

        return \is_array($types) ? \in_array($type, $types, true) : $type === $types;
    }

    /**
     * Returns the collection shape a schema allows at its top level: 'array',
     * 'object', or null when the schema only allows plain scalars.
     *
     * The top-level `type` is checked first (as a string or as a type list,
     * issue #1166); when it allows no collection, each anyOf/oneOf branch is
     * resolved and inspected. References are resolved, so both inline and
     * referenced schemas work.
     */
    public function allowsCollection($schema): ?string
    {
        if ($schema instanceof Reference) {
            [, $schema] = $this->resolve($schema, $this->schemaClass);
        }

        if (!$schema instanceof $this->schemaClass) {
            return null;
        }

        $types = ($schema->type ?? null);

        if (\is_array($types)) {
            if (\in_array('array', $types, true)) {
                return 'array';
            }

            if (\in_array('object', $types, true)) {
                return 'object';
            }
        } elseif ('array' === $types) {
            return 'array';
        } elseif ('object' === $types) {
            return 'object';
        }

        foreach (['anyOf', 'oneOf'] as $keyword) {
            if (!property_exists($schema, $keyword)) {
                continue;
            }

            $branches = $schema->{$keyword} ?? null;

            if (!\is_array($branches)) {
                continue;
            }

            foreach ($branches as $branch) {
                $collection = $this->allowsCollection($branch);

                if (null !== $collection) {
                    return $collection;
                }
            }
        }

        return null;
    }

    /**
     * Collects the ClassGuess registered for each branch of a root-level anyOf/oneOf schema.
     *
     * Unlike allOf, anyOf/oneOf schemas have no ClassGuess registered at their own reference,
     * so guessClass() cannot resolve them. Branch classes are registered either at the branch
     * merged URI (for $ref branches) or at '<reference>/<keyword>/<index>' (for inline branches).
     *
     * This method never modifies $schema: pass the original (possibly unresolved) schema.
     *
     * @return ClassGuess[]
     */
    public function guessCompositeClasses($schema, string $reference, Registry $registry): array
    {
        if ($schema instanceof Reference) {
            [$reference, $schema] = $this->resolve($schema, $this->schemaClass);
        }

        if (!$schema instanceof $this->schemaClass) {
            return [];
        }

        $classGuesses = [];

        foreach (['anyOf', 'oneOf'] as $keyword) {
            if (!property_exists($schema, $keyword)) {
                continue;
            }

            $branches = $schema->{$keyword} ?? null;

            if (!\is_array($branches)) {
                continue;
            }

            foreach ($branches as $key => $branch) {
                if ($branch instanceof Reference) {
                    $branchReference = (string) $branch->getMergedUri();

                    if ($branchReference === (string) $branch->getMergedUri()->withFragment('')) {
                        $branchReference .= '#';
                    }

                    $classGuess = $registry->getClass($branchReference);
                } elseif ($branch instanceof $this->schemaClass) {
                    $classGuess = $registry->getClass($reference . '/' . $keyword . '/' . $key);
                } else {
                    continue;
                }

                if (null !== $classGuess) {
                    $classGuesses[] = $classGuess;
                }
            }
        }

        return $classGuesses;
    }

    public function resolve(Reference $reference, string $class): array
    {
        $result = $reference;

        do {
            // the last hop of a chain of references holds the class
            $refString = (string) $result->getMergedUri();
            $result = $result->resolve(function ($data) use ($result, $class) {
                return $this->denormalizer->denormalize($data, $class, 'json', [
                    'document-origin' => (string) $result->getMergedUri()->withFragment(''),
                ]);
            });
        } while ($result instanceof Reference);

        return [$refString, $result];
    }
}
