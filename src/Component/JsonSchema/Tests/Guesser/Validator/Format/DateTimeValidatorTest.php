<?php

namespace Jane\Component\JsonSchema\Tests\Guesser\Validator\Format;

use Jane\Component\JsonSchema\Guesser\Guess\DateTimeType;
use Jane\Component\JsonSchema\Guesser\Guess\Property;
use Jane\Component\JsonSchema\Guesser\Validator\Format\DateTimeValidator;
use Jane\Component\JsonSchema\Guesser\Validator\RuntimeConstraintGuess;
use Jane\Component\JsonSchema\Guesser\Validator\ValidatorGuess;
use Jane\Component\JsonSchema\JsonSchema\Model\JsonSchema;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Validator\Constraints\AtLeastOneOf;
use Symfony\Component\Validator\Constraints\DateTime;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Constraints\Regex;

class DateTimeValidatorTest extends TestCase
{
    #[DataProvider('supportProvider')]
    public function testSupport(mixed $type, ?string $format, bool $expected): void
    {
        $schema = new JsonSchema();
        if (null !== $type) {
            $schema->type = $type;
        }
        if (null !== $format) {
            $schema->format = $format;
        }

        $validator = new DateTimeValidator();

        self::assertSame($expected, $validator->supports($schema));
    }

    public static function supportProvider(): iterable
    {
        yield 'plain string' => ['string', 'date-time', true];
        yield 'array string' => [['string'], 'date-time', true];
        yield 'nullable array' => [['string', 'null'], 'date-time', true];
        yield 'no type' => [null, 'date-time', true];
        yield 'wrong scalar type' => ['integer', 'date-time', false];
        yield 'wrong format' => ['string', 'date', false];
        yield 'missing format' => ['string', null, false];
    }

    public function testUnsupportedObjectClassIsRejected(): void
    {
        self::assertFalse((new DateTimeValidator())->supports(new \stdClass()));
    }

    public function testGuessUsesOraPatternForDefaultRfc3339(): void
    {
        $guess = new Property(new JsonSchema(), 'updatedAt', '#/properties/updatedAt');

        (new DateTimeValidator(\DateTimeInterface::RFC3339))->guess(new JsonSchema(), 'updatedAt', $guess);

        $guesses = self::unwrapStringGuesses($guess);
        self::assertCount(2, $guesses);
        // The default RFC 3339 format gets the lenient regex check, in sync with the
        // lenient denormalizer, so `Z` and fractional seconds are not rejected.
        self::assertSame(Regex::class, $guesses[0]->getConstraintClass());
        self::assertSame(['pattern' => DateTimeType::RFC3339_LENIENT_PATTERN], $guesses[0]->getArguments());
        self::assertSame(NotBlank::class, $guesses[1]->getConstraintClass());
        self::assertSame([], $guesses[1]->getArguments());
    }

    public function testGuessUsesStrictDateTimeConstraintForCustomFormat(): void
    {
        $guess = new Property(new JsonSchema(), 'updatedAt', '#/properties/updatedAt');

        (new DateTimeValidator(\DateTimeInterface::RFC3339_EXTENDED))->guess(new JsonSchema(), 'updatedAt', $guess);

        $guesses = self::unwrapStringGuesses($guess);
        self::assertCount(2, $guesses);
        self::assertSame(DateTime::class, $guesses[0]->getConstraintClass());
        self::assertSame(['format' => \DateTimeInterface::RFC3339_EXTENDED], $guesses[0]->getArguments());
        self::assertSame(NotBlank::class, $guesses[1]->getConstraintClass());
        self::assertSame([], $guesses[1]->getArguments());
    }

    /**
     * One constraint validates both directions: the denormalizer reads the
     * input format, the normalizer writes the output format.
     */
    public function testGuessAcceptsInputOrOutputFormatWhenTheyDiffer(): void
    {
        $guess = new Property(new JsonSchema(), 'updatedAt', '#/properties/updatedAt');

        (new DateTimeValidator(\DateTimeInterface::RFC3339, 'd/m/Y H:i:s'))->guess(new JsonSchema(), 'updatedAt', $guess);

        $guesses = self::unwrapStringGuesses($guess);
        self::assertCount(2, $guesses);
        self::assertSame(AtLeastOneOf::class, $guesses[0]->getConstraintClass());

        $alternatives = $guesses[0]->getArguments()['constraints'];
        self::assertCount(2, $alternatives);
        self::assertSame(DateTime::class, $alternatives[0]->getConstraintClass());
        self::assertSame(['format' => 'd/m/Y H:i:s'], $alternatives[0]->getArguments());
        self::assertSame(Regex::class, $alternatives[1]->getConstraintClass());
        self::assertSame(['pattern' => DateTimeType::RFC3339_LENIENT_PATTERN], $alternatives[1]->getArguments());
        self::assertSame(NotBlank::class, $guesses[1]->getConstraintClass());
    }

    public function testGuessUsesASingleConstraintWhenInputAndOutputFormatsAreEqual(): void
    {
        $guess = new Property(new JsonSchema(), 'updatedAt', '#/properties/updatedAt');

        (new DateTimeValidator('d/m/Y H:i:s', 'd/m/Y H:i:s'))->guess(new JsonSchema(), 'updatedAt', $guess);

        $guesses = self::unwrapStringGuesses($guess);
        self::assertCount(2, $guesses);
        self::assertSame(DateTime::class, $guesses[0]->getConstraintClass());
        self::assertSame(['format' => 'd/m/Y H:i:s'], $guesses[0]->getArguments());
    }

    /**
     * The guesses of a format apply to strings only.
     *
     * @return ValidatorGuess[]
     */
    private static function unwrapStringGuesses(Property $guess): array
    {
        $guesses = $guess->getValidatorGuesses();
        self::assertCount(1, $guesses);
        self::assertInstanceOf(RuntimeConstraintGuess::class, $guesses[0]);
        self::assertSame(RuntimeConstraintGuess::ONLY_FOR_TYPE, $guesses[0]->getConstraintClass());
        self::assertSame(['string'], $guesses[0]->getArguments()['types']);

        return $guesses[0]->getArguments()['constraints'];
    }
}
