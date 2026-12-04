<?php

namespace Jane\Component\JsonSchema\Tests\Guesser\Validator\Format;

use Jane\Component\JsonSchema\Guesser\Guess\Property;
use Jane\Component\JsonSchema\Guesser\Validator\Format\DateValidator;
use Jane\Component\JsonSchema\Guesser\Validator\RuntimeConstraintGuess;
use Jane\Component\JsonSchema\Guesser\Validator\ValidatorGuess;
use Jane\Component\JsonSchema\JsonSchema\Model\JsonSchema;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Validator\Constraints\Date;
use Symfony\Component\Validator\Constraints\DateTime;
use Symfony\Component\Validator\Constraints\NotBlank;

class DateValidatorTest extends TestCase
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

        $validator = new DateValidator();

        self::assertSame($expected, $validator->supports($schema));
    }

    public static function supportProvider(): iterable
    {
        yield 'plain string' => ['string', 'date', true];
        yield 'array string' => [['string'], 'date', true];
        yield 'nullable array' => [['string', 'null'], 'date', true];
        yield 'no type' => [null, 'date', true];
        yield 'wrong scalar type' => ['integer', 'date', false];
        yield 'wrong format' => ['string', 'date-time', false];
        yield 'missing format' => ['string', null, false];
    }

    public function testUnsupportedObjectClassIsRejected(): void
    {
        self::assertFalse((new DateValidator())->supports(new \stdClass()));
    }

    public function testGuessUsesDateConstraintForDefaultFormat(): void
    {
        $guess = new Property(new JsonSchema(), 'ticketDate', '#/properties/ticketDate');

        (new DateValidator('Y-m-d'))->guess(new JsonSchema(), 'ticketDate', $guess);

        $guesses = self::unwrapStringGuesses($guess);
        self::assertCount(2, $guesses);
        self::assertSame(Date::class, $guesses[0]->getConstraintClass());
        self::assertSame([], $guesses[0]->getArguments());
        self::assertSame(NotBlank::class, $guesses[1]->getConstraintClass());
        self::assertSame([], $guesses[1]->getArguments());
    }

    public function testGuessUsesDateTimeConstraintForCustomFormat(): void
    {
        $guess = new Property(new JsonSchema(), 'ticketDate', '#/properties/ticketDate');

        (new DateValidator('d.m.Y'))->guess(new JsonSchema(), 'ticketDate', $guess);

        $guesses = self::unwrapStringGuesses($guess);
        self::assertCount(2, $guesses);
        self::assertSame(DateTime::class, $guesses[0]->getConstraintClass());
        self::assertSame(['format' => 'd.m.Y'], $guesses[0]->getArguments());
        self::assertSame(NotBlank::class, $guesses[1]->getConstraintClass());
        self::assertSame([], $guesses[1]->getArguments());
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
