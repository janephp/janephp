<?php

namespace Jane\Component\JsonSchema\Guesser\JsonSchema;

use Jane\Component\JsonSchema\Generator\Naming;
use Jane\Component\JsonSchema\Guesser\ChainGuesserAwareInterface;
use Jane\Component\JsonSchema\Guesser\ChainGuesserAwareTrait;
use Jane\Component\JsonSchema\Guesser\ClassGuesserInterface;
use Jane\Component\JsonSchema\Guesser\DefaultAdditionalPropertiesTrait;
use Jane\Component\JsonSchema\Guesser\Guess\ClassGuess;
use Jane\Component\JsonSchema\Guesser\Guess\ObjectType;
use Jane\Component\JsonSchema\Guesser\Guess\Property;
use Jane\Component\JsonSchema\Guesser\Guess\Type;
use Jane\Component\JsonSchema\Guesser\GuesserInterface;
use Jane\Component\JsonSchema\Guesser\GuesserResolverTrait;
use Jane\Component\JsonSchema\Guesser\PropertiesGuesserInterface;
use Jane\Component\JsonSchema\Guesser\TypeGuesserInterface;
use Jane\Component\JsonSchema\Guesser\Validator\ChainValidatorFactory;
use Jane\Component\JsonSchema\Guesser\Validator\ValidatorInterface;
use Jane\Component\JsonSchema\JsonSchema\Model\JsonSchema;
use Jane\Component\JsonSchema\Registry\Registry;
use Jane\Component\JsonSchemaRuntime\Reference;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;

class ObjectGuesser implements GuesserInterface, PropertiesGuesserInterface, TypeGuesserInterface, ChainGuesserAwareInterface, ClassGuesserInterface
{
    use ChainGuesserAwareTrait;
    use DefaultAdditionalPropertiesTrait;
    use GuesserResolverTrait;

    protected ?ValidatorInterface $chainValidator = null;

    private ?ChainValidatorFactory $chainValidatorFactory = null;

    public function __construct(
        DenormalizerInterface $denormalizer,
        protected Naming $naming,
        ?bool $defaultAdditionalProperties = null,
        ?ChainValidatorFactory $chainValidatorFactory = null,
    ) {
        $this->denormalizer = $denormalizer;
        $this->defaultAdditionalProperties = $defaultAdditionalProperties;
        $this->chainValidatorFactory = $chainValidatorFactory;
    }

    public function supportObject($object): bool
    {
        return ($object instanceof JsonSchema) && (\is_array($object->type ?? null) ? \in_array('object', $object->type ?? null) : 'object' === ($object->type ?? null)) && null !== ($object->properties ?? null);
    }

    /**
     * @param JsonSchema $object
     */
    public function guessClass($object, string $name, string $reference, Registry $registry): void
    {
        if (!$registry->hasClass($reference)) {
            $this->initChainValidator($registry);
            $extensions = $this->resolveAdditionalProperties($object, $reference);

            $classGuess = $this->createClassGuess($object, $reference, $name, $extensions);
            if (null !== ($object->required ?? null)) {
                $classGuess->setRequired($object->required ?? null);
            }

            $schema = $registry->getSchema($reference);
            if (null !== $schema) {
                $schema->addClass($reference, $classGuess);
            }
        }

        foreach (($object->properties ?? null ?? []) as $key => $property) {
            $this->chainGuesser->guessClass($property, $name . ucfirst($key), $reference . '/properties/' . $key, $registry);
        }

        foreach ($this->getConditionalSchemas($object, $reference) as $conditionalReference => $conditionalSchema) {
            foreach (($conditionalSchema->properties ?? null ?? []) as $key => $property) {
                if (!\array_key_exists($key, (array) ($object->properties ?? []))) {
                    $this->chainGuesser->guessClass($property, $name . ucfirst($key), $conditionalReference . '/properties/' . $key, $registry);
                }
            }
        }

        if (\is_object($unevaluatedProperties = $this->getOpeningUnevaluatedProperties($object))) {
            $this->chainGuesser->guessClass($unevaluatedProperties, $name . 'Item', $reference . '/unevaluatedProperties', $registry);
        }
    }

    /**
     * The schemas that apply to the object under a condition, `then`, `else` and each `dependentSchemas` entry, by
     * reference: the properties they declare are kept in the model, as optional properties.
     *
     * @return array<string, object>
     */
    private function getConditionalSchemas($object, string $reference): array
    {
        $schemas = [];

        foreach (['then', 'else'] as $keyword) {
            $schema = $object->{$keyword} ?? null;

            if (\is_object($schema) && !$schema instanceof Reference) {
                $schemas[$reference . '/' . $keyword] = $schema;
            }
        }

        foreach ($object->dependentSchemas ?? [] as $key => $schema) {
            if (\is_object($schema) && !$schema instanceof Reference) {
                $schemas[$reference . '/dependentSchemas/' . $key] = $schema;
            }
        }

        return array_filter($schemas, static fn (object $schema): bool => null !== ($schema->properties ?? null));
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

    public function guessProperties($object, string $name, string $reference, Registry $registry): array
    {
        $this->initChainValidator($registry);
        $properties = $this->guessPropertiesOf($object, $name, $reference, true);

        // The properties of a schema applying under a condition are kept as optional, not validated: whether they
        // apply depends on the data, and `then` and `else` may declare the same property differently.
        foreach ($this->getConditionalSchemas($object, $reference) as $conditionalReference => $conditionalSchema) {
            foreach ($this->guessPropertiesOf($conditionalSchema, $name, $conditionalReference, false) as $key => $property) {
                $property->setRequired(false);
                $properties[$key] ??= $property;
            }
        }

        return $properties;
    }

    /**
     * @return array<string, Property>
     */
    private function guessPropertiesOf($object, string $name, string $reference, bool $validate): array
    {
        /** @var JsonSchema $object */
        $properties = [];

        foreach (($object->properties ?? null ?? []) as $key => $property) {
            $propertyObj = $property;

            if ($propertyObj instanceof Reference) {
                $propertyObj = $this->resolve($propertyObj, $this->getSchemaClass());
            }

            $required = false;
            if (\is_array($object->required ?? null)) {
                $required = \in_array($key, $object->required ?? null);
            }

            if (true === $propertyObj) {
                // A `true` schema accepts any value, like an empty schema: there is nothing to validate.
                $schemaClass = $this->getSchemaClass();
                $properties[$key] = new Property(new $schemaClass(), $key, $reference . '/properties/' . $key, false, $required);

                continue;
            }

            // A `false` schema forbids the property.
            if (!\is_object($propertyObj)) {
                continue;
            }

            $nullable = $this->isPropertyNullable($propertyObj);

            $newProperty = new Property($property, $key, $reference . '/properties/' . $key, $nullable, $required, null, $propertyObj->description ?? null, $propertyObj->default ?? null, $propertyObj->readOnly ?? null, $propertyObj->writeOnly ?? null);
            if (property_exists($propertyObj, 'deprecated')) {
                $newProperty->setDeprecated($propertyObj->deprecated ?? null);
            }
            if ($validate) {
                $this->chainValidator->guess($propertyObj, $name, $newProperty);
            }
            $properties[$key] = $newProperty;
        }

        return $properties;
    }

    protected function isPropertyNullable($property): bool
    {
        if (!\is_object($property) || !property_exists($property, 'oneOf')) {
            return false;
        }

        $oneOf = ($property->oneOf ?? null);
        if (!empty($oneOf)) {
            foreach ($oneOf as $oneOfProperty) {
                if (!($oneOfProperty instanceof JsonSchema)) {
                    continue;
                }
                if ($this->isPropertyNullable($oneOfProperty)) {
                    return true;
                }
            }

            return false;
        }

        if (property_exists($property, 'anyOf')) {
            if (\count($anyOf = (($property->anyOf ?? null) ?? [])) > 0) {
                foreach ($anyOf as $anyOfProperty) {
                    if (!($anyOfProperty instanceof JsonSchema)) {
                        continue;
                    }
                    if ($this->isPropertyNullable($anyOfProperty)) {
                        return true;
                    }
                }

                return false;
            }
        }

        if (property_exists($property, 'allOf')) {
            if (\count($allOf = (($property->allOf ?? null) ?? [])) > 0) {
                $schemaClass = $this->getSchemaClass();
                foreach ($allOf as $allOfProperty) {
                    if (!($allOfProperty instanceof $schemaClass)) {
                        continue;
                    }
                    if ($this->isPropertyNullable($allOfProperty)) {
                        return true;
                    }
                }
            }
        }

        $type = ($property->type ?? null);

        return 'null' == $type || (\is_array($type) && \in_array('null', $type));
    }

    public function guessType($object, string $name, string $reference, Registry $registry): Type
    {
        $discriminants = [];
        $required = ($object->required ?? null) ?: [];

        foreach (($object->properties ?? null ?? []) as $key => $property) {
            if (!\in_array($key, $required)) {
                continue;
            }

            if ($property instanceof Reference) {
                $property = $this->resolve($property, $this->getSchemaClass());
            }

            if (!\is_object($property)) {
                continue;
            }

            if (null !== ($property->enum ?? null)) {
                $isSimple = true;
                foreach (($property->enum ?? null ?? []) as $value) {
                    if (\is_array($value) || \is_object($value)) {
                        $isSimple = false;
                    }
                }
                if ($isSimple) {
                    $discriminants[$key] = ($property->enum ?? null);
                }
            } else {
                $discriminants[$key] = null;
            }
        }

        if ($registry->hasClass($reference) && null !== ($schema = $registry->getSchema($reference))) {
            return new ObjectType(
                $object,
                $registry->getClass($reference)->getName(),
                $schema->getNamespace(),
                $discriminants,
                $registry->getClass($reference)->getSubNamespace(),
                $this->guessNarrowedPropertyValues($object),
                $this->guessDeclaredProperties($object),
            );
        }

        return new Type($object, 'object');
    }

    /**
     * Give the names of the properties the schema declares, those of its allOf schemas included.
     *
     * @param array<int, object> $visited The schemas already read, against reference cycles
     *
     * @return string[]
     */
    private function guessDeclaredProperties($object, array $visited = []): array
    {
        if (\in_array($object, $visited, true)) {
            return [];
        }

        $visited[] = $object;
        $properties = array_map('strval', array_keys((array) ($object->properties ?? [])));

        foreach ($this->getConditionalSchemas($object, '') as $conditionalSchema) {
            $properties = [...$properties, ...array_map('strval', array_keys((array) ($conditionalSchema->properties ?? [])))];
        }

        foreach (($object->allOf ?? null ?? []) as $allOf) {
            if ($allOf instanceof Reference) {
                $allOf = $this->resolve($allOf, $this->getSchemaClass());
            }

            if (\is_object($allOf)) {
                $properties = [...$properties, ...$this->guessDeclaredProperties($allOf, $visited)];
            }
        }

        return array_values(array_unique($properties));
    }

    /**
     * Give the properties that the schema narrows to a single scalar value, through `const` or a
     * one-value `enum`, with that value: in a union, such a property tells the branches apart.
     *
     * @return array<string, int|string>
     */
    private function guessNarrowedPropertyValues($object): array
    {
        $values = [];

        foreach (($object->properties ?? null ?? []) as $key => $property) {
            if ($property instanceof Reference) {
                $property = $this->resolve($property, $this->getSchemaClass());
            }

            if (!\is_object($property)) {
                continue;
            }

            $value = property_exists($property, 'const') ? ($property->const ?? null) : null;
            $enum = $property->enum ?? null;

            if (null === $value && \is_array($enum) && 1 === \count($enum)) {
                $value = reset($enum);
            }

            if (\is_string($value) || \is_int($value)) {
                $values[(string) $key] = $value;
            }
        }

        return $values;
    }

    protected function getSchemaClass(): string
    {
        return JsonSchema::class;
    }

    protected function createClassGuess($object, string $reference, string $name, array $extensions): ClassGuess
    {
        return new ClassGuess($object, $reference, $this->naming->getClassName($name), $extensions, $object->deprecated ?? null);
    }

    private function initChainValidator(Registry $registry): void
    {
        if (null === $this->chainValidator) {
            $factory = $this->chainValidatorFactory ?? new ChainValidatorFactory();
            $this->chainValidator = $factory->create($this->naming, $registry, $this->denormalizer);
        }
    }
}
