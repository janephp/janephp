<?php

namespace Jane\Component\JsonSchema\Guesser\Validator;

/**
 * Tells whether a schema accepts null, by the rules of its own dialect.
 */
trait NullabilityTrait
{
    /**
     * Whether null is a valid value for the schema.
     *
     * A schema with a `type` accepts null only when its type does: `null` in the type (JSON Schema, OpenAPI 3.1),
     * `nullable: true` (OpenAPI 3.0) or `x-nullable: true` (OpenAPI 2.0). A schema without a `type` accepts any value
     * its other keywords accept: an `enum` holding null, no non-null `const`, a `oneOf` or `anyOf` branch accepting
     * null, every `allOf` member accepting null. A reference is assumed to refuse null.
     */
    protected function schemaAcceptsNull(mixed $schema): bool
    {
        if (\is_bool($schema)) {
            return $schema;
        }

        if (!\is_object($schema) || !(property_exists($schema, 'type') || property_exists($schema, 'properties'))) {
            return false;
        }

        if (true === self::readKeyword($schema, 'nullable')) {
            return true;
        }

        if (method_exists($schema, 'offsetExists') && method_exists($schema, 'offsetGet') && $schema->offsetExists('x-nullable') && true === $schema->offsetGet('x-nullable')) {
            return true;
        }

        $type = self::readKeyword($schema, 'type');
        if (null !== $type) {
            return \is_array($type) ? \in_array('null', $type, true) : 'null' === $type;
        }

        $enum = self::readKeyword($schema, 'enum');
        if (\is_array($enum)) {
            return \in_array(null, $enum, true);
        }

        // A "const: null" cannot be told from a missing const: both read as null.
        if (null !== self::readKeyword($schema, 'const')) {
            return false;
        }

        foreach (['oneOf', 'anyOf'] as $keyword) {
            $branches = self::readKeyword($schema, $keyword);
            if (\is_array($branches) && [] !== $branches) {
                foreach ($branches as $branch) {
                    if ($this->schemaAcceptsNull($branch)) {
                        return true;
                    }
                }

                return false;
            }
        }

        $members = self::readKeyword($schema, 'allOf');
        if (\is_array($members)) {
            foreach ($members as $member) {
                if (!$this->schemaAcceptsNull($member)) {
                    return false;
                }
            }
        }

        return true;
    }

    private static function readKeyword(object $schema, string $keyword): mixed
    {
        return property_exists($schema, $keyword) ? ($schema->{$keyword} ?? null) : null;
    }
}
