<?php

namespace Jane\Component\JsonSchema\Tests\Guesser\Validator;

use Jane\Component\JsonSchema\Guesser\Validator\Any\NotNullValidator;
use Jane\Component\JsonSchema\JsonSchema\Model\JsonSchema;
use Jane\Component\JsonSchemaRuntime\Reference;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * NotNull is added to a schema that refuses null, by the rules of its own dialect (the OpenAPI 2.0 `x-nullable` and
 * 3.0 `nullable` keywords are covered by the NullHandlingRuntimeTest of their component).
 */
class NotNullValidatorTest extends TestCase
{
    #[DataProvider('provideSchemas')]
    public function testNotNullIsAddedWhenTheSchemaRefusesNull(object $schema, bool $refusesNull): void
    {
        self::assertSame($refusesNull, (new NotNullValidator())->supports($schema));
    }

    /**
     * @return iterable<string, array{object, bool}>
     */
    public static function provideSchemas(): iterable
    {
        yield 'a type' => [self::jsonSchema(['type' => 'string']), true];
        yield 'null in the type list' => [self::jsonSchema(['type' => ['string', 'null']]), false];
        yield 'no type' => [self::jsonSchema([]), false];
        yield 'an enum holding null, without type' => [self::jsonSchema(['enum' => ['a', null]]), false];
        yield 'an enum without null, without type' => [self::jsonSchema(['enum' => ['a', 'b']]), true];
        yield 'a non-null const, without type' => [self::jsonSchema(['const' => 'a']), true];
        yield 'a oneOf with a null branch' => [self::jsonSchema(['oneOf' => [self::jsonSchema(['type' => 'object']), self::jsonSchema(['type' => 'null'])]]), false];
        yield 'a oneOf without a null branch' => [self::jsonSchema(['oneOf' => [self::jsonSchema(['type' => 'object']), self::jsonSchema(['type' => 'string'])]]), true];
        yield 'an anyOf with an empty branch' => [self::jsonSchema(['anyOf' => [self::jsonSchema(['type' => 'object']), self::jsonSchema([])]]), false];
        yield 'an allOf of a reference' => [self::jsonSchema(['allOf' => [new Reference('#/definitions/Foo', '/schema.json')]]), true];
    }

    /**
     * @param array<string, mixed> $keywords
     */
    private static function jsonSchema(array $keywords): JsonSchema
    {
        $schema = new JsonSchema();
        foreach ($keywords as $keyword => $value) {
            $schema->{$keyword} = $value;
        }

        return $schema;
    }
}
