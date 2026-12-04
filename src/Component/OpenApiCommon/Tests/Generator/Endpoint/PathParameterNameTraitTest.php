<?php

declare(strict_types=1);

namespace Jane\Component\OpenApiCommon\Tests\Generator\Endpoint;

use Jane\Component\JsonSchema\Tools\InflectorTrait;
use Jane\Component\OpenApiCommon\Generator\Endpoint\PathParameterNameTrait;
use PhpParser\Node\ArrayItem;
use PhpParser\PrettyPrinter\Standard;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class PathParameterNameTraitTest extends TestCase
{
    public static function provideParameterNames(): iterable
    {
        // Regex-constrained path templates like /cluster/{id:.+} declare the
        // constraint as part of the parameter name; it must never leak into
        // the generated PHP variable name (issue #1051).
        yield 'regex constraint' => ['id:.+', 'id'];
        yield 'regex constraint camelCase' => ['firmwareVersion:.+', 'firmwareVersion'];
        yield 'plain' => ['id', 'id'];
        yield 'snake_case' => ['pet_id', 'petId'];
        yield 'dashed' => ['pet-id', 'petId'];
        yield 'camelCase' => ['petId', 'petId'];
        // a variable cannot start with a digit, the property already got a "_"
        yield 'leading digit' => ['1st', '_1st'];
    }

    public function testResolvedPathPropertyNames(): void
    {
        $subject = $this->createSubject();

        // valid and distinct names are unchanged; property names are case-sensitive
        self::assertSame(['id', 'user_id', 'userId', 'userid', 'this', '_1st', 'accept'], $subject->propertyNames(['id', 'user_id', 'userId', 'userid', 'this', '1st', 'accept'], false));
        // the properties of the runtime BaseEndpoint, and "accept" when the endpoint declares it
        self::assertSame(['queryParameters2', 'formParameters2', 'headerParameters2', 'body2', 'accept2'], $subject->propertyNames(['queryParameters', 'formParameters', 'headerParameters', 'body', 'accept'], true));
        // names cleaned alike: the first declared keeps its name
        self::assertSame(['item_id', 'item_id2', 'item_id3'], $subject->propertyNames(['item-id', 'item_id', 'item.id'], false));
    }

    public function testResolvedParameterVariableNames(): void
    {
        $subject = $this->createSubject();

        // valid and distinct names are unchanged; variable names are case-sensitive
        self::assertSame(['id', 'petId', 'userid', 'userId'], $subject->variableNames(['id', 'pet_id', 'userid', 'userId'], []));
        self::assertSame(['this2', '_1st'], $subject->variableNames(['this', '1st'], []));
        // the first declared keeps its name
        self::assertSame(['userId', 'userId2', 'userId3'], $subject->variableNames(['user_id', 'userId', 'user-id'], []));
        // only the variables the method declares are taken
        self::assertSame(['queryParameters2', 'accept'], $subject->variableNames(['queryParameters', 'accept'], ['queryParameters']));
    }

    private function createSubject(): object
    {
        return new class() {
            use InflectorTrait;
            use PathParameterNameTrait;

            /**
             * @param list<string> $names
             *
             * @return list<string>
             */
            public function propertyNames(array $names, bool $hasAccept): array
            {
                return $this->resolvePathPropertyNames($names, $hasAccept);
            }

            /**
             * @param list<string> $names
             * @param list<string> $reserved
             *
             * @return list<string>
             */
            public function variableNames(array $names, array $reserved): array
            {
                return $this->resolveParameterVariableNames($names, $reserved);
            }
        };
    }

    #[DataProvider('provideParameterNames')]
    public function testNormalizePathVariableName(string $parameterName, string $expected): void
    {
        $subject = new class() {
            use InflectorTrait;
            use PathParameterNameTrait;

            public function variableName(string $parameterName): string
            {
                return $this->normalizePathVariableName($parameterName);
            }
        };

        self::assertSame($expected, $subject->variableName($parameterName));
    }

    #[DataProvider('providePathPropertyTypes')]
    public function testBuildPathPropertyFetchArrayItemsCastsNonStringScalars(array|string|null $type, string $expected): void
    {
        $subject = new class() {
            use InflectorTrait;
            use PathParameterNameTrait;

            /**
             * @param string[]                             $propertyNames
             * @param array<int, string|list<string>|null> $types
             *
             * @return ArrayItem[]
             */
            public function items(array $propertyNames, array $types): array
            {
                return $this->buildPathPropertyFetchArrayItems($propertyNames, $types);
            }
        };

        $items = $subject->items(['id'], [$type]);

        self::assertCount(1, $items);
        self::assertSame($expected, (new Standard())->prettyPrint($items));
    }

    public static function providePathPropertyTypes(): iterable
    {
        yield 'string is not cast' => ['string', 'rawurlencode($this->id)'];
        yield 'integer is cast' => ['integer', 'rawurlencode((string) $this->id)'];
        yield 'number is cast' => ['number', 'rawurlencode((string) $this->id)'];
        yield 'boolean is cast to 1/0' => ['boolean', 'rawurlencode((string) (int) $this->id)'];
        yield 'array is imploded' => ['array', "rawurlencode(implode(',', \$this->id))"];
        yield 'unknown type is left as-is' => [null, 'rawurlencode($this->id)'];

        // OpenAPI 3.1 "type" lists (issue #1166): a single non-null entry keeps
        // the scalar behavior, a real union cannot be safely coerced.
        yield 'list with single entry is imploded' => [['array'], "rawurlencode(implode(',', \$this->id))"];
        yield 'nullable list with single entry is imploded' => [['array', 'null'], "rawurlencode(implode(',', \$this->id))"];
        yield 'union list is left as-is' => [['integer', 'string'], 'rawurlencode($this->id)'];
        yield 'union list with array is left as-is' => [['integer', 'string', 'array'], 'rawurlencode($this->id)'];
        yield 'list reduced to null only is left as-is' => [['null'], 'rawurlencode($this->id)'];
    }

    #[DataProvider('provideStyledPathPropertyTypes')]
    public function testBuildPathPropertyFetchArrayItemsRoutesCollectionsAndStyledValues(?string $type, ?string $parameterName, string $expected): void
    {
        $subject = new class() {
            use InflectorTrait;
            use PathParameterNameTrait;

            /**
             * @param string[]                $propertyNames
             * @param array<int, string|null> $types
             * @param array<int, string>      $styledParameterNames
             *
             * @return ArrayItem[]
             */
            public function items(array $propertyNames, array $types, array $styledParameterNames = []): array
            {
                return $this->buildPathPropertyFetchArrayItems($propertyNames, $types, $styledParameterNames);
            }
        };

        $items = $subject->items(['id'], [$type], null !== $parameterName ? [0 => $parameterName] : []);

        self::assertCount(1, $items);
        self::assertSame($expected, (new Standard())->prettyPrint($items));
    }

    public static function provideStyledPathPropertyTypes(): iterable
    {
        yield 'collection shaped array is routed to the runtime encoder' => ['array', 'ids', '$this->encodePathStyledValue(\'ids\', $this->id)'];
        yield 'collection shaped object is routed to the runtime encoder' => ['object', 'role', '$this->encodePathStyledValue(\'role\', $this->id)'];
        yield 'unknown type is routed to the runtime encoder' => [null, null, '$this->encodePathStyledValue(\'id\', $this->id)'];
        yield 'explicit style on a scalar type is routed to the runtime encoder' => ['string', 'id', '$this->encodePathStyledValue(\'id\', $this->id)'];
        yield 'normalized property name is used when the parameter has no raw name' => ['array', null, '$this->encodePathStyledValue(\'id\', $this->id)'];
    }
}
