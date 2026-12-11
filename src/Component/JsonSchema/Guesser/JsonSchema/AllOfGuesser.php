<?php

namespace Jane\Component\JsonSchema\Guesser\JsonSchema;

use Jane\Component\JsonSchema\Generator\Naming;
use Jane\Component\JsonSchema\Guesser\ChainGuesserAwareInterface;
use Jane\Component\JsonSchema\Guesser\ChainGuesserAwareTrait;
use Jane\Component\JsonSchema\Guesser\ClassGuesserInterface;
use Jane\Component\JsonSchema\Guesser\DefaultAdditionalPropertiesTrait;
use Jane\Component\JsonSchema\Guesser\Guess\ClassGuess;
use Jane\Component\JsonSchema\Guesser\Guess\ObjectType;
use Jane\Component\JsonSchema\Guesser\Guess\Type;
use Jane\Component\JsonSchema\Guesser\GuesserInterface;
use Jane\Component\JsonSchema\Guesser\GuesserResolverTrait;
use Jane\Component\JsonSchema\Guesser\PropertiesGuesserInterface;
use Jane\Component\JsonSchema\Guesser\TypeGuesserInterface;
use Jane\Component\JsonSchema\JsonSchema\Model\JsonSchema;
use Jane\Component\JsonSchema\Registry\Registry;
use Jane\Component\JsonSchemaRuntime\Reference;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;

class AllOfGuesser implements GuesserInterface, TypeGuesserInterface, ChainGuesserAwareInterface, PropertiesGuesserInterface, ClassGuesserInterface
{
    use ChainGuesserAwareTrait;
    use DefaultAdditionalPropertiesTrait;
    use GuesserResolverTrait;

    /**
     * The reference of a schema nested in another schema: a property, an item, an additional property or a branch.
     */
    private const NESTED_SCHEMA_REFERENCE = '#/(?:(?:properties|patternProperties)/[^/]+|items|additionalItems|additionalProperties|unevaluatedProperties|(?:items|prefixItems|allOf|anyOf|oneOf)/\d+)$#';

    public function __construct(
        DenormalizerInterface $denormalizer,
        protected Naming $naming,
        ?bool $defaultAdditionalProperties = null,
    ) {
        $this->denormalizer = $denormalizer;
        $this->defaultAdditionalProperties = $defaultAdditionalProperties;
    }

    public function guessClass($object, string $name, string $reference, Registry $registry): void
    {
        if ($this->isReferenceAlias($object, $reference)) {
            // The referenced schema gets its class, the wrapper is typed with it (see guessType()).
            $this->chainGuesser->guessClass($object->allOf[0], $name, $reference . '/allOf/0', $registry);

            return;
        }

        $hasSubObject = false;

        foreach (($object->allOf ?? null ?? []) as $allOf) {
            if ($allOf instanceof Reference) {
                $allOf = $this->resolve($allOf, $this->getSchemaClass());
            }
            if ($this->isObjectSchema($allOf)) {
                $hasSubObject = true;
                break;
            }
        }

        if ($hasSubObject) {
            if (!$registry->hasClass($reference)) {
                $extensions = $this->resolveAdditionalProperties($object, $reference);

                $classGuess = $this->createClassGuess($object, $reference, $name, $extensions);
                $classGuess->setRequired($this->guessRequired($object));

                if (($schema = $registry->getSchema($reference)) === null) {
                    throw new \RuntimeException("Schema for reference $reference could not be found");
                }
                $schema->addClass($reference, $classGuess);
            }

            foreach (($object->allOf ?? null ?? []) as $allOfIndex => $allOf) {
                if (is_a($allOf, $this->getSchemaClass())) {
                    if ($allOf->properties ?? null) {
                        foreach (($allOf->properties ?? null ?? []) as $key => $property) {
                            $this->chainGuesser->guessClass($property, $name . ucfirst($key), $reference . '/allOf/' . $allOfIndex . '/properties/' . $key, $registry);
                        }
                    }
                }
            }
        }
    }

    /**
     * Whether the schema only wraps a single reference in allOf, declaring nothing of its own besides annotations
     * (`description`, `nullable`, `readOnly`, `default`, ...): it then stands for the referenced schema instead of a
     * copy of its class. Only a schema nested in another one, such as a property: a definition, a request body or a
     * response keeps its own class, as other schemas and operations name them.
     */
    private function isReferenceAlias($object, string $reference): bool
    {
        return 1 === preg_match(self::NESTED_SCHEMA_REFERENCE, $reference) && null !== self::getWrappedReference($object);
    }

    /**
     * The single reference a schema wraps in allOf when it declares nothing of its own besides annotations, null
     * otherwise. Nested in another schema, such a schema is an alias of the referenced one (see isReferenceAlias()).
     *
     * @internal
     */
    public static function getWrappedReference(mixed $object): ?Reference
    {
        if (!\is_object($object)) {
            return null;
        }

        $allOf = $object->allOf ?? null;

        if (!\is_array($allOf) || 1 !== \count($allOf) || !(($wrapped = reset($allOf)) instanceof Reference)) {
            return null;
        }

        foreach (['properties', 'additionalProperties', 'patternProperties', 'unevaluatedProperties', 'dependentSchemas', 'then', 'else', 'oneOf', 'anyOf'] as $keyword) {
            $value = $object->{$keyword} ?? null;

            // A boolean additionalProperties adds nothing to the referenced schema (OpenAPI 3.0 sets it by default).
            if (null !== $value && [] !== $value && !\is_bool($value)) {
                return null;
            }
        }

        return $wrapped;
    }

    private function isObjectSchema($schema): bool
    {
        $type = ($schema->type ?? null);

        if (\is_array($type)) {
            return \in_array('object', $type, true);
        }

        return 'object' === $type || (null === $type && null !== ($schema->properties ?? null));
    }

    protected function resolveAdditionalProperties($object, string $reference): array
    {
        $extensions = [];
        $additionalProperties = $this->getEffectiveAdditionalProperties($object);

        if (null !== ($unevaluatedProperties = $this->getOpeningUnevaluatedProperties($object))) {
            $extensions['.*'] = [
                'object' => \is_object($unevaluatedProperties) ? $unevaluatedProperties : null,
                'reference' => $reference . '/unevaluatedProperties',
            ];
        } elseif ($additionalProperties) {
            $extensionObject = null;

            if (\is_object($additionalProperties)) {
                $extensionObject = $additionalProperties;
            }

            $extensions['.*'] = [
                'object' => $extensionObject,
                'reference' => $reference . '/additionalProperties',
            ];
        } elseif (property_exists($object, 'patternProperties') && ($object->patternProperties ?? null) !== null) {
            foreach (($object->patternProperties ?? null ?? []) as $pattern => $patternProperty) {
                $extensions[$pattern] = [
                    'object' => $patternProperty,
                    'reference' => $reference . '/patternProperties/' . $pattern,
                ];
            }
        }

        return $extensions;
    }

    public function guessType($object, string $name, string $reference, Registry $registry): Type
    {
        $type = null;
        $allOfType = null;
        $ownType = $object->type ?? null;

        // Mainly a merged class
        if ($registry->hasClass($reference)) {
            if (($class = $registry->getClass($reference)) === null) {
                throw new \RuntimeException("Class for reference $reference could not be found");
            }
            if (($schema = $registry->getSchema($reference)) === null) {
                throw new \RuntimeException("Schema for reference $reference could not be found");
            }

            return new ObjectType($object, $class->getName(), $schema->getNamespace(), [], $class->getSubNamespace());
        }

        if ($this->isReferenceAlias($object, $reference)) {
            return $this->chainGuesser->guessType($object->allOf[0], $name, $reference . '/allOf/0', $registry);
        }

        foreach (($object->allOf ?? null ?? []) as $allOfIndex => $allOf) {
            $allOfSchema = $allOf;
            $allOfReference = $reference . '/allOf/' . $allOfIndex;

            if ($allOfSchema instanceof Reference) {
                $allOfReference = (string) $allOf->getMergedUri();

                if ((string) $allOf->getMergedUri() === (string) $allOf->getMergedUri()->withFragment('')) {
                    $allOfReference .= '#';
                }

                $allOfSchema = $this->resolve($allOfSchema, $this->getSchemaClass());
            }

            // A member declaring properties without a type describes an object.
            $memberType = $allOfSchema->type ?? ($this->isObjectSchema($allOfSchema) ? 'object' : null);

            if (null !== $memberType) {
                // The schema's own type wins over a conflicting member type.
                if (null !== $ownType && $ownType !== $memberType) {
                    continue;
                }

                if (null !== $type && $allOfType !== $memberType) {
                    throw new \RuntimeException('an allOf instruction with 2 or more types is strictly impossible, check your schema');
                }

                $allOfType = $memberType;
                $type = $this->chainGuesser->guessType($allOf, $name, $allOfReference, $registry);
            }
        }

        if (null === $type && null !== $ownType) {
            // allOf members without a type only add constraints: the schema's own type applies.
            return $this->chainGuesser->guessType($this->withoutAllOf($object), $name, $reference, $registry);
        }

        if (null === $type) {
            return new Type($object, 'mixed');
        }

        return $type;
    }

    /**
     * A copy of the schema without its allOf keyword, so the chain guesses it from its own keywords.
     */
    private function withoutAllOf(object $object): object
    {
        $withoutAllOf = clone $object;
        $withoutAllOf->allOf = null;

        return $withoutAllOf;
    }

    public function supportObject($object): bool
    {
        $class = $this->getSchemaClass();

        return ($object instanceof $class) && \is_array($object->allOf ?? null) && \count($object->allOf ?? null) > 0;
    }

    public function guessProperties($object, string $name, string $reference, Registry $registry): array
    {
        $properties = [];
        foreach (($object->allOf ?? null ?? []) as $allOfIndex => $allOfSchema) {
            $allOfReference = $reference . '/allOf/' . $allOfIndex;

            if ($allOfSchema instanceof Reference) {
                $allOfReference = (string) $allOfSchema->getMergedUri();

                if ((string) $allOfSchema->getMergedUri() === (string) $allOfSchema->getMergedUri()->withFragment('')) {
                    $allOfReference .= '#';
                }

                $allOfSchema = $this->resolve($allOfSchema, $this->getSchemaClass());
            }

            $properties = array_merge($properties, $this->chainGuesser->guessProperties($this->withObjectType($allOfSchema), $name, $allOfReference, $registry));
        }

        // A property is required when any schema of the composition requires it, not only the one declaring it.
        $required = $this->guessRequired($object);
        foreach ($properties as $key => $property) {
            if (\in_array((string) $key, $required, true)) {
                $property->setRequired(true);
            }
        }

        return $properties;
    }

    /**
     * A member declaring properties without a type describes an object: give it the type, so the object guesser
     * reads its properties.
     */
    private function withObjectType(mixed $schema): mixed
    {
        if (!\is_object($schema) || null !== ($schema->type ?? null) || null === ($schema->properties ?? null)) {
            return $schema;
        }

        $typed = clone $schema;
        $typed->type = 'object';

        return $typed;
    }

    /**
     * Required keys of the composed object: its own plus those of every allOf member, recursively,
     * as the properties are merged the same way (see guessProperties()).
     *
     * @param object[] $visited
     *
     * @return string[]
     */
    private function guessRequired($object, array &$visited = []): array
    {
        if (\in_array($object, $visited, true)) {
            return [];
        }
        $visited[] = $object;

        $required = \is_array($object->required ?? null) ? $object->required : [];
        foreach (($object->allOf ?? null ?? []) as $allOfSchema) {
            if ($allOfSchema instanceof Reference) {
                $allOfSchema = $this->resolve($allOfSchema, $this->getSchemaClass());
            }

            if (is_a($allOfSchema, $this->getSchemaClass())) {
                $required = array_merge($required, $this->guessRequired($allOfSchema, $visited));
            }
        }

        return array_values(array_unique($required));
    }

    protected function getSchemaClass(): string
    {
        return JsonSchema::class;
    }

    protected function createClassGuess($object, string $reference, string $name, array $extensions): ClassGuess
    {
        return new ClassGuess($object, $reference, $this->naming->getClassName($name), $extensions);
    }
}
