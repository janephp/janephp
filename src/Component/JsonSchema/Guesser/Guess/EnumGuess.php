<?php

namespace Jane\Component\JsonSchema\Guesser\Guess;

use Jane\Component\JsonSchema\Generator\UniqueNameRegistry;

class EnumGuess extends ClassGuess implements NonObjectGuessInterface
{
    /**
     * @param object            $object      Object linked to the generation
     * @param string            $reference   Reference of the schema
     * @param string            $name        Name of the enum
     * @param string            $backingType Backing type of the generated enum ('string' or 'int')
     * @param array<string|int> $values      Values of the enum
     * @param list<string|null> $varNames    Case names from the "x-enum-varnames" extension, by value position; null for an unusable entry, empty when the extension is absent
     */
    public function __construct(
        object $object,
        string $reference,
        string $name,
        private readonly string $backingType,
        private readonly array $values,
        bool $deprecated = false,
        private readonly array $varNames = [],
    ) {
        parent::__construct($object, $reference, $name, [], $deprecated);
    }

    public function getBackingType(): string
    {
        return $this->backingType;
    }

    /**
     * @return array<string|int>
     */
    public function getValues(): array
    {
        return $this->values;
    }

    /**
     * Get the case names read from "x-enum-varnames", by value position.
     *
     * @return list<string|null>
     */
    public function getVarNames(): array
    {
        return $this->varNames;
    }

    /**
     * Get the name of the enum case generated for each value, by value position.
     *
     * The enum declaration and any reference to one of its cases (such as a property default) both read their names
     * here, so they cannot drift apart.
     *
     * @return array<int, string>
     */
    public function getCaseNames(): array
    {
        $names = [];
        // case names are case-sensitive; duplicates are numbered: AB, AB2, AB3
        $caseNames = new UniqueNameRegistry([], true);

        foreach (array_values($this->values) as $index => $value) {
            $names[$index] = $caseNames->reserve(
                self::buildCaseNameFromVarName($this->varNames[$index] ?? null) ?? self::buildCaseName($value, $this->backingType),
                (string) $index
            );
        }

        return $names;
    }

    /**
     * Get the name of the case generated for $value, or null when $value is not one of the enum values.
     */
    public function getCaseName(mixed $value): ?string
    {
        if ('int' === $this->backingType && \is_string($value) && (string) (int) $value === $value) {
            $value = (int) $value;
        }

        if (!\is_string($value) && !\is_int($value)) {
            return null;
        }

        $caseNames = $this->getCaseNames();

        foreach (array_values($this->values) as $index => $enumValue) {
            if ($this->toBackingValue($enumValue) === $value) {
                return $caseNames[$index];
            }
        }

        return null;
    }

    /**
     * Get the value as the enum case stores it.
     */
    private function toBackingValue(string|int $value): string|int
    {
        return 'string' === $this->backingType ? (string) $value : (int) $value;
    }

    /**
     * Get the "x-enum-varnames" entry as a case name, or null when there is none, or it is not a valid PHP identifier or is `class`.
     */
    private static function buildCaseNameFromVarName(?string $varName): ?string
    {
        // Matches a valid PHP identifier (a letter, `_` or byte \x80-\xff, then also digits); such a name is kept as written.
        if (null === $varName || 1 !== preg_match('/^[a-zA-Z_\x80-\xff][a-zA-Z0-9_\x80-\xff]*$/D', $varName)) {
            return null;
        }

        // "class" is reserved for Enum::class
        return 'class' === strtolower($varName) ? null : $varName;
    }

    private static function buildCaseName(string|int $value, string $backingType): string
    {
        $name = 'int' === $backingType ? 'Value' . $value : (string) $value;

        // Replace non-alphanumeric characters by spaces to detect word boundaries
        $name = preg_replace('/[^a-zA-Z0-9]/', ' ', $name);
        // Then convert the result to PascalCase
        $name = str_replace(' ', '', ucwords(strtolower(trim((string) $name))));

        // PHP identifiers cannot start with a number, fallback on a Value prefix
        // and "class" is reserved for Enum::class
        if ('' === $name || is_numeric(substr($name, 0, 1)) || 'class' === strtolower($name)) {
            $name = 'Value' . $name;
        }

        return $name;
    }
}
