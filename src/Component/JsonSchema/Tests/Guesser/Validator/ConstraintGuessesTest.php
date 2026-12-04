<?php

namespace Jane\Component\JsonSchema\Tests\Guesser\Validator;

use Jane\Component\JsonSchema\Guesser\Guess\Property;
use Jane\Component\JsonSchema\Guesser\Validator\Any\ConstValidator;
use Jane\Component\JsonSchema\Guesser\Validator\Any\EnumValidator;
use Jane\Component\JsonSchema\Guesser\Validator\Any\TypeValidator;
use Jane\Component\JsonSchema\Guesser\Validator\Format\HostnameValidator;
use Jane\Component\JsonSchema\Guesser\Validator\Format\UuidValidator;
use Jane\Component\JsonSchema\Guesser\Validator\Numeric\ExclusiveMaximumValidator;
use Jane\Component\JsonSchema\Guesser\Validator\Numeric\ExclusiveMinimumValidator;
use Jane\Component\JsonSchema\Guesser\Validator\Numeric\MaximumValidator;
use Jane\Component\JsonSchema\Guesser\Validator\Numeric\MinimumValidator;
use Jane\Component\JsonSchema\Guesser\Validator\Numeric\MultipleOfValidator;
use Jane\Component\JsonSchema\Guesser\Validator\RuntimeConstraintGuess;
use Jane\Component\JsonSchema\Guesser\Validator\String_\MaxLengthValidator;
use Jane\Component\JsonSchema\Guesser\Validator\String_\PatternValidator;
use Jane\Component\JsonSchema\Guesser\Validator\ValidatorGuess;
use Jane\Component\JsonSchema\JsonSchema\Model\JsonSchema;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Validator\Constraints\Choice;
use Symfony\Component\Validator\Constraints\GreaterThan;
use Symfony\Component\Validator\Constraints\GreaterThanOrEqual;
use Symfony\Component\Validator\Constraints\Hostname;
use Symfony\Component\Validator\Constraints\IdenticalTo;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Validator\Constraints\LessThan;
use Symfony\Component\Validator\Constraints\LessThanOrEqual;
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Constraints\Regex;
use Symfony\Component\Validator\Constraints\Type;

class ConstraintGuessesTest extends TestCase
{
    public function testNumberAcceptsIntegers(): void
    {
        $schema = new JsonSchema();
        $schema->type = ['number', 'string'];

        $guesses = $this->guess(new TypeValidator(), $schema);

        self::assertSame(Type::class, $guesses[0]->getConstraintClass());
        self::assertSame(['type' => ['string', 'int', 'float']], $guesses[0]->getArguments());
    }

    public function testMultipleOfBelowOneIsChecked(): void
    {
        $schema = new JsonSchema();
        $schema->type = 'number';
        $schema->multipleOf = 0.5;

        self::assertTrue((new MultipleOfValidator())->supports($schema));
    }

    /**
     * OpenAPI 2.0 / 3.0 (draft 4): the boolean form of exclusiveMinimum and
     * exclusiveMaximum makes minimum and maximum exclusive.
     */
    public function testBooleanExclusiveBoundsMakeTheBoundsExclusive(): void
    {
        // Shape of the OpenAPI 2.0 / 3.0 schema models, which type these keywords as booleans.
        $schema = new class() {
            public string $type = 'integer';
            public float $minimum = 1;
            public float $maximum = 10;
            public ?bool $exclusiveMinimum = true;
            public ?bool $exclusiveMaximum = true;
        };

        self::assertSame(GreaterThan::class, $this->guess(new MinimumValidator(), $schema)[0]->getConstraintClass());
        self::assertSame(LessThan::class, $this->guess(new MaximumValidator(), $schema)[0]->getConstraintClass());
        self::assertFalse((new ExclusiveMinimumValidator())->supports($schema));
        self::assertFalse((new ExclusiveMaximumValidator())->supports($schema));

        $schema->exclusiveMinimum = false;
        $schema->exclusiveMaximum = false;

        self::assertSame(GreaterThanOrEqual::class, $this->guess(new MinimumValidator(), $schema)[0]->getConstraintClass());
        self::assertSame(LessThanOrEqual::class, $this->guess(new MaximumValidator(), $schema)[0]->getConstraintClass());
    }

    #[DataProvider('patternProvider')]
    public function testPattern(string $pattern, string $expectedRegex, bool $notBlank): void
    {
        $schema = new JsonSchema();
        $schema->type = 'string';
        $schema->pattern = $pattern;

        $guesses = $this->guess(new PatternValidator(), $schema);

        self::assertSame(Regex::class, $guesses[0]->getConstraintClass());
        self::assertSame($expectedRegex, $guesses[0]->getArguments()['pattern']);
        self::assertSame($notBlank, isset($guesses[1]) && NotBlank::class === $guesses[1]->getConstraintClass());
    }

    public static function patternProvider(): iterable
    {
        yield 'plain' => ['^[a-z]+$', '#^[a-z]+$#u', true];
        yield 'hash escaped' => ['^#[0-9a-f]{6}$', '#^\#[0-9a-f]{6}$#u', true];
        yield 'hash already escaped' => ['^\#$', '#^\#$#u', true];
        yield 'hash after an escaped backslash' => ['^\\\\#$', '#^\\\\\#$#u', true];
        yield 'accepts the empty string' => ['^a*$', '#^a*$#u', false];
    }

    public function testStringConstraintsOnlyApplyToStringsInAMultiType(): void
    {
        $schema = new JsonSchema();
        $schema->type = ['string', 'integer'];
        $schema->maxLength = 3;

        $guesses = $this->guess(new MaxLengthValidator(), $schema);

        self::assertCount(1, $guesses);
        self::assertInstanceOf(RuntimeConstraintGuess::class, $guesses[0]);
        self::assertSame(RuntimeConstraintGuess::ONLY_FOR_TYPE, $guesses[0]->getConstraintClass());
        self::assertSame(['string'], $guesses[0]->getArguments()['types']);
        self::assertSame(Length::class, $guesses[0]->getArguments()['constraints'][0]->getConstraintClass());

        $schema->type = 'string';

        self::assertSame(Length::class, $this->guess(new MaxLengthValidator(), $schema)[0]->getConstraintClass());
    }

    public function testHostnameDoesNotRequireATopLevelDomain(): void
    {
        $schema = new JsonSchema();
        $schema->type = 'string';
        $schema->format = 'hostname';

        $inner = $this->guess(new HostnameValidator(), $schema)[0]->getArguments()['constraints'];

        self::assertSame(Hostname::class, $inner[0]->getConstraintClass());
        self::assertSame(['requireTld' => false], $inner[0]->getArguments());
    }

    public function testUuidAcceptsTheNilUuid(): void
    {
        $schema = new JsonSchema();
        $schema->type = 'string';
        $schema->format = 'uuid';

        $inner = $this->guess(new UuidValidator(), $schema)[0]->getArguments()['constraints'];

        self::assertSame(Regex::class, $inner[0]->getConstraintClass());
        self::assertSame(1, preg_match($inner[0]->getArguments()['pattern'], '00000000-0000-0000-0000-000000000000'));
    }

    public function testEnumIsCheckedWhateverTheType(): void
    {
        $schema = new JsonSchema();
        $schema->type = 'integer';
        $schema->enum = [1, 2];

        self::assertTrue((new EnumValidator())->supports($schema));
        self::assertSame(Choice::class, $this->guess(new EnumValidator(), $schema)[0]->getConstraintClass());
    }

    public function testConst(): void
    {
        $schema = new JsonSchema();
        $schema->type = 'boolean';
        $schema->const = false;

        self::assertTrue((new ConstValidator())->supports($schema));
        $guess = $this->guess(new ConstValidator(), $schema)[0];
        self::assertSame(IdenticalTo::class, $guess->getConstraintClass());
        self::assertFalse($guess->getArguments()['value']);

        // 1 and 1.0 are the same JSON number, "1" is not.
        $schema->type = 'number';
        $schema->const = 1;
        $guess = $this->guess(new ConstValidator(), $schema)[0];
        self::assertSame(Choice::class, $guess->getConstraintClass());
        self::assertSame([1, 1.0], $guess->getArguments()['choices']);

        // Before Symfony 8, an array given to EqualTo is read as its options: the runtime JsonEqualTo takes it.
        $schema->type = 'object';
        $schema->const = ['a' => 1];
        $guess = $this->guess(new ConstValidator(), $schema)[0];
        self::assertInstanceOf(RuntimeConstraintGuess::class, $guess);
        self::assertSame(RuntimeConstraintGuess::JSON_EQUAL_TO, $guess->getConstraintClass());
        self::assertSame(['a' => 1], $guess->getArguments()['value']);
    }

    /**
     * @return ValidatorGuess[]
     */
    private function guess(object $validator, object $schema): array
    {
        $property = new Property($schema, 'value', '#/properties/value');
        $validator->guess($schema, 'value', $property);

        return $property->getValidatorGuesses();
    }
}
