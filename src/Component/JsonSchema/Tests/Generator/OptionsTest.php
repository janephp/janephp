<?php

namespace Jane\Component\JsonSchema\Tests\Generator;

use Jane\Component\JsonSchema\Exception\InvalidOptionException;
use Jane\Component\JsonSchema\Generator\Options;
use Jane\Component\JsonSchema\Generator\ValidationOption;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class OptionsTest extends TestCase
{
    public function testUndeclaredStatusesThrowByDefault(): void
    {
        self::assertTrue(Options::defaults()->throwUnexpectedStatusCode);
        self::assertTrue(Options::fromArray([])->throwUnexpectedStatusCode);
        self::assertTrue(Options::fromArray([])->toArray()['throw-unexpected-status-code']);
    }

    public function testThrowingOnUndeclaredStatusesCanBeSwitchedOff(): void
    {
        self::assertFalse(Options::fromArray(['throw-unexpected-status-code' => false])->throwUnexpectedStatusCode);
    }

    public function testUnknownEnumValuesThrowByDefault(): void
    {
        self::assertSame(Options::ENUMS_UNKNOWN_VALUE_THROW, Options::defaults()->enumsUnknownValue);
        self::assertSame(Options::ENUMS_UNKNOWN_VALUE_THROW, Options::fromArray([])->toArray()['enums-unknown-value']);
    }

    public function testUnknownEnumValueHandlingCanBeConfigured(): void
    {
        self::assertSame(Options::ENUMS_UNKNOWN_VALUE_NULL, Options::fromArray(['enums-unknown-value' => 'null'])->enumsUnknownValue);
        self::assertSame(Options::ENUMS_UNKNOWN_VALUE_SCALAR, Options::fromArray(['enums-unknown-value' => 'scalar'])->enumsUnknownValue);
    }

    public function testPaginationIsOptIn(): void
    {
        self::assertSame([], Options::defaults()->pagination);
        self::assertSame([], Options::fromArray([])->toArray()['pagination']);
    }

    public function testPaginationRoundTrips(): void
    {
        $pagination = [['^/items$', 'GET', ['strategy' => 'cursor', 'param' => 'cursor', 'next-cursor' => 'meta.next', 'items' => 'data']]];

        self::assertSame($pagination, Options::fromArray(['pagination' => $pagination])->pagination);
        self::assertSame($pagination, Options::fromArray(['pagination' => $pagination])->toArray()['pagination']);
    }

    public function testAnUnsupportedUnknownEnumValueHandlingIsRejected(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('The "enums-unknown-value" option must be one of "throw", "null", "scalar"; "ignore" given.');

        Options::fromArray(['enums-unknown-value' => 'ignore']);
    }

    public function testValidationDefaultsToFalse(): void
    {
        self::assertFalse(Options::defaults()->validation);
        self::assertFalse(Options::fromArray([])->validation);
        self::assertFalse(Options::fromArray([])->toArray()['validation']);
    }

    public function testAMissingValidationKeyDoesNotTriggerADeprecation(): void
    {
        set_error_handler(static function (int $errno, string $errstr): void {
            if (\E_USER_DEPRECATED === $errno) {
                throw new \UnexpectedValueException('An unexpected deprecation notice has been triggered: ' . $errstr);
            }
        }, \E_USER_DEPRECATED);

        try {
            self::assertFalse(Options::fromArray([])->validation);
            self::assertFalse(Options::fromArray(['other-option' => true])->validation);
        } finally {
            restore_error_handler();
        }
    }

    public function testValidationEnumRoundTripsThroughFromArrayAndToArray(): void
    {
        foreach ([ValidationOption::NormalizeOnly, ValidationOption::DenormalizeOnly, ValidationOption::Both] as $case) {
            $options = Options::fromArray(['validation' => $case]);

            self::assertSame($case, $options->validation);
            self::assertSame($case, $options->toArray()['validation']);
        }
    }

    public function testAnUnsupportedValidationValueIsRejected(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('The "validation" option must be false or a ValidationOption enum case ("NormalizeOnly", "DenormalizeOnly", "Both"); "string" given.');

        Options::fromArray(['validation' => 'both']);
    }

    /**
     * @return \Generator<string, array{0: array<string, mixed>, 1: string}>
     */
    public static function provideInvalidOptions(): \Generator
    {
        yield 'a string for a boolean' => [['reference' => 'yes'], 'The "reference" option must be of type bool; string given.'];
        yield 'an integer for a boolean' => [['enums-as-objects' => 1], 'The "enums-as-objects" option must be of type bool; int given.'];
        yield 'a boolean for a string' => [['date-format' => true], 'The "date-format" option must be of type string; bool given.'];
        yield 'a string for an array' => [['whitelisted-paths' => '^/pets'], 'The "whitelisted-paths" option must be of type array; string given.'];
        yield 'a string for a map' => [['custom-string-format-mapping' => 'uuid'], 'The "custom-string-format-mapping" option must be of type array; string given.'];
        yield 'an unknown fetch mode' => [['default-fetch-mode' => 'bogus'], 'The "default-fetch-mode" option must be one of "lazy", "eager", "preload"; "bogus" given.'];
        yield 'an endpoint generator of another type' => [['endpoint-generator' => 42], 'The "endpoint-generator" option must be a class name or an instance of Jane\Component\OpenApiCommon\Generator\EndpointGeneratorInterface; int given.'];
        yield 'an object that is no endpoint generator' => [['endpoint-generator' => new \stdClass()], 'The "endpoint-generator" option must be a class name or an instance of Jane\Component\OpenApiCommon\Generator\EndpointGeneratorInterface; stdClass given.'];
    }

    /**
     * @param array<string, mixed> $options
     */
    #[DataProvider('provideInvalidOptions')]
    public function testAnOptionOfTheWrongTypeOrValueIsRejected(array $options, string $message): void
    {
        $this->expectException(InvalidOptionException::class);
        $this->expectExceptionMessage($message);

        Options::fromArray($options);
    }

    public function testNullStandsForTheDefaultOfAnOption(): void
    {
        self::assertTrue(Options::fromArray(['strict' => null])->strict);
        self::assertSame([], Options::fromArray(['pagination' => null])->pagination);
    }

    public function testAFetchModeIsAccepted(): void
    {
        foreach (Options::FETCH_MODES as $mode) {
            self::assertSame($mode, Options::fromArray(['default-fetch-mode' => $mode])->defaultFetchMode);
        }
    }
}
