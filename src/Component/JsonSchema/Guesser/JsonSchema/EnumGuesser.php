<?php

namespace Jane\Component\JsonSchema\Guesser\JsonSchema;

use Jane\Component\JsonSchema\Generator\Naming;
use Jane\Component\JsonSchema\Generator\Options;
use Jane\Component\JsonSchema\Guesser\ClassGuesserInterface;
use Jane\Component\JsonSchema\Guesser\Guess\EnumGuess;
use Jane\Component\JsonSchema\Guesser\Guess\EnumType;
use Jane\Component\JsonSchema\Guesser\Guess\Type;
use Jane\Component\JsonSchema\Guesser\GuesserInterface;
use Jane\Component\JsonSchema\Guesser\TypeGuesserInterface;
use Jane\Component\JsonSchema\JsonSchema\Model\JsonSchema;
use Jane\Component\JsonSchema\Registry\Registry;

class EnumGuesser implements GuesserInterface, ClassGuesserInterface, TypeGuesserInterface
{
    public const VAR_NAMES_EXTENSION = 'x-enum-varnames';

    public function __construct(
        protected readonly Naming $naming = new Naming(),
        protected readonly string $unknownValue = Options::ENUMS_UNKNOWN_VALUE_THROW,
    ) {
    }

    public function supportObject($object): bool
    {
        $schemaClass = $this->getSchemaClass();

        if (!$object instanceof $schemaClass) {
            return false;
        }

        if (null === $this->getEnumType($object)) {
            return false;
        }

        if (null !== ($object->enum ?? null) && [] !== $this->getEnumValues($object)) {
            return true;
        }

        // JSON Schema 2020-12: "const" is functionally equivalent to an "enum" with a single value.
        return null !== ($object->const ?? null);
    }

    /**
     * @param JsonSchema $object
     */
    public function guessClass($object, string $name, string $reference, Registry $registry): void
    {
        if (!$this->supportObject($object) || $registry->hasClass($reference)) {
            return;
        }

        $schema = $registry->getSchema($reference);

        if (null === $schema) {
            return;
        }

        $schema->addClass($reference, new EnumGuess(
            $object,
            $reference,
            $this->naming->getClassName($name),
            $this->getBackingType($this->getEnumType($object)),
            $this->getEnumValues($object),
            property_exists($object, 'deprecated') && (($object->deprecated ?? null) ?? false),
            $this->getVarNames($object)
        ));
    }

    public function guessType($object, string $name, string $reference, Registry $registry): Type
    {
        if (!$this->supportObject($object)) {
            return new Type($object, 'mixed');
        }

        $backingType = $this->getBackingType($this->getEnumType($object));
        $schema = $registry->getSchema($reference);
        $classGuess = $registry->getClass($reference);

        if (null !== $schema && $classGuess instanceof EnumGuess) {
            return new EnumType(
                $object,
                $backingType,
                $classGuess->getName(),
                $schema->getNamespace(),
                $classGuess->getSubNamespace(),
                $this->unknownValue,
                $classGuess
            );
        }

        return new Type($object, $backingType);
    }

    protected function getSchemaClass(): string
    {
        return JsonSchema::class;
    }

    /**
     * The type of the enum values: "string" or "integer", alone or next to "null" in a type list
     * (`type: [string, "null"]`, a nullable enum in JSON Schema and OpenAPI 3.1).
     */
    private function getEnumType(object $object): ?string
    {
        $type = $object->type ?? null;

        if (\is_array($type)) {
            $types = array_values(array_diff($type, ['null']));
            $type = 1 === \count($types) ? $types[0] : null;
        }

        return \is_string($type) && \in_array($type, ['string', 'integer'], true) ? $type : null;
    }

    /**
     * Read the "x-enum-varnames" vendor extension: the case name of each enum value, by position.
     *
     * @return list<string|null> the trimmed names, null for an entry that is not a non-empty string; empty when the extension is absent or not a list
     */
    private function getVarNames(object $object): array
    {
        if (!$object instanceof \ArrayAccess || !isset($object[self::VAR_NAMES_EXTENSION])) {
            return [];
        }

        $varNames = $object[self::VAR_NAMES_EXTENSION];

        if (!\is_array($varNames) || !array_is_list($varNames)) {
            return [];
        }

        $varNames = array_map(
            static fn ($varName): ?string => \is_string($varName) && '' !== trim($varName) ? trim($varName) : null,
            $varNames
        );

        // The names follow the values, which leave out null.
        $enum = $object->enum ?? null;
        if (\is_array($enum)) {
            $varNames = array_values(array_diff_key($varNames, array_filter($enum, static fn ($value): bool => null === $value)));
        }

        return $varNames;
    }

    /**
     * The enum values: the "enum" keyword list, or a single-value list built from "const"
     * (JSON Schema 2020-12: "const" is functionally equivalent to an "enum" with a single value).
     *
     * @param JsonSchema $object
     *
     * @return list<string|int>
     */
    private function getEnumValues($object): ?array
    {
        if (null !== ($object->enum ?? null)) {
            // A null value is the null of a nullable enum, not one of its cases.
            return array_values(array_filter($object->enum, static fn ($value): bool => null !== $value));
        }

        return [$object->const];
    }

    private function getBackingType(?string $type): string
    {
        return 'integer' === $type ? 'int' : 'string';
    }
}
