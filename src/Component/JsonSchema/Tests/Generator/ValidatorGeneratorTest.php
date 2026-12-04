<?php

namespace Jane\Component\JsonSchema\Tests\Generator;

use Jane\Component\JsonSchema\Generator\Context\Context;
use Jane\Component\JsonSchema\Generator\File;
use Jane\Component\JsonSchema\Generator\Naming;
use Jane\Component\JsonSchema\Generator\ValidatorGenerator;
use Jane\Component\JsonSchema\Guesser\Guess\ClassGuess;
use Jane\Component\JsonSchema\Guesser\Guess\Property;
use Jane\Component\JsonSchema\Guesser\Validator\Any\EnumValidator;
use Jane\Component\JsonSchema\Guesser\Validator\ReferenceGuess;
use Jane\Component\JsonSchema\Guesser\Validator\ValidatorGuess;
use Jane\Component\JsonSchema\JsonSchema\Model\JsonSchema;
use Jane\Component\JsonSchema\Registry\Registry;
use Jane\Component\JsonSchema\Registry\Schema;
use PhpParser\PrettyPrinter\Standard;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Symfony\Component\EventDispatcher\EventDispatcher;
use Symfony\Component\Validator\Constraints\Choice;
use Symfony\Component\Validator\Constraints\EqualTo;
use Symfony\Component\Validator\Constraints\NotNull;

class ValidatorGeneratorTest extends TestCase
{
    private Schema $schema;

    /**
     * `enum: [alpha, beta, null]` reaches the generator as a constraint
     * argument array holding a null member. It must be emitted as an explicit
     * `null` choice: dropping it would silently reject a value the
     * specification allows.
     */
    public function testEnumContainingNullKeepsTheNullChoice(): void
    {
        $schema = new JsonSchema();
        $schema->type = 'string';
        $schema->enum = ['alpha', 'beta', null];

        $property = new Property($schema, 'label', '#/properties/label');
        (new EnumValidator())->guess($schema, 'label', $property);

        $code = $this->generateConstraintClass($property);

        self::assertStringContainsString("choices: ['alpha', 'beta', null]", $code);
    }

    #[DataProvider('arrayArgumentProvider')]
    public function testArrayArgumentsAreEmittedVerbatim(array $choices, string $expected): void
    {
        $property = new Property(new JsonSchema(), 'label', '#/properties/label');
        $property->addValidatorGuess(new ValidatorGuess(Choice::class, ['choices' => $choices]));

        self::assertStringContainsString($expected, $this->generateConstraintClass($property));
    }

    public static function arrayArgumentProvider(): iterable
    {
        yield 'only null' => [[null], 'choices: [null]'];
        yield 'null first' => [[null, 'alpha'], "choices: [null, 'alpha']"];
        yield 'null between scalars' => [['alpha', null, 3, 1.5, true], "choices: ['alpha', null, 3, 1.5, true]"];
        yield 'no null' => [['alpha', 'beta'], "choices: ['alpha', 'beta']"];
        yield 'nested array with null' => [[['alpha', null]], "choices: [['alpha', null]]"];
    }

    /**
     * An argument that is itself null keeps its existing meaning: the option is
     * not passed at all, so the constraint keeps its own default.
     */
    public function testNullArgumentIsStillOmitted(): void
    {
        $property = new Property(new JsonSchema(), 'label', '#/properties/label');
        $property->addValidatorGuess(new ValidatorGuess(Choice::class, ['choices' => ['alpha'], 'message' => null]));

        $code = $this->generateConstraintClass($property);

        self::assertStringContainsString("Choice(choices: ['alpha'])", $code);
    }

    /**
     * The members of an object `const` keep their keys.
     */
    public function testObjectArgumentsKeepTheirKeys(): void
    {
        $value = new \stdClass();
        $value->a = 1;
        $value->b = (object) ['c' => [true, null]];

        $property = new Property(new JsonSchema(), 'label', '#/properties/label');
        $property->addValidatorGuess(new ValidatorGuess(EqualTo::class, ['value' => $value]));

        self::assertStringContainsString("EqualTo(value: ['a' => 1, 'b' => ['c' => [true, null]]])", $this->generateConstraintClass($property));
    }

    /**
     * One constraint validates both directions: a required readOnly property
     * (never sent) or writeOnly property (never received) is optional.
     */
    public function testRequiredReadOnlyAndWriteOnlyPropertiesAreOptional(): void
    {
        $readOnly = new Property(new JsonSchema(), 'id', '#/properties/id', false, true, null, null, null, true);
        $writeOnly = new Property(new JsonSchema(), 'password', '#/properties/password', false, true, null, null, null, false, true);
        $required = new Property(new JsonSchema(), 'name', '#/properties/name', false, true);
        foreach ([$readOnly, $writeOnly, $required] as $property) {
            $property->addValidatorGuess(new ValidatorGuess(NotNull::class));
        }

        $code = $this->generateConstraintClass([$readOnly, $writeOnly, $required], ['id', 'password', 'name']);

        self::assertStringContainsString("'id' => new \\Symfony\\Component\\Validator\\Constraints\\Optional(", $code);
        self::assertStringContainsString("'password' => new \\Symfony\\Component\\Validator\\Constraints\\Optional(", $code);
        self::assertStringContainsString("'name' => new \\Symfony\\Component\\Validator\\Constraints\\Required(", $code);
    }

    /**
     * A model referencing itself must not build its own constraint in
     * getConstraints(): Symfony's Compound calls it from its constructor.
     */
    public function testReferencedModelIsBuiltOnFirstUse(): void
    {
        $property = new Property(new JsonSchema(), 'next', '#/definitions/Payload/properties/next');
        $property->addValidatorGuess(new ValidatorGuess(NotNull::class));
        $classGuesses = [new ReferenceGuess('PayloadConstraint', '#/definitions/Payload', 'next')];

        $code = $this->generateConstraintClass([$property], [], $classGuesses);

        self::assertStringContainsString("'next' => new \\Symfony\\Component\\Validator\\Constraints\\Optional([new \\Jane\\Tests\\Generated\\Runtime\\Normalizer\\ReferenceConstraint(class: \\Jane\\Tests\\Generated\\Validator\\PayloadConstraint::class)])", $code);
        self::assertStringNotContainsString('new \\Jane\\Tests\\Generated\\Validator\\PayloadConstraint()', $code);
        self::assertTrue($this->schema->isRuntimeFileRequired('Jane\\Tests\\Generated\\Runtime\\Normalizer\\ReferenceConstraint'));
    }

    /**
     * @param Property|Property[] $properties
     * @param string[]            $required
     * @param ValidatorGuess[]    $classGuesses
     */
    private function generateConstraintClass(Property|array $properties, array $required = [], array $classGuesses = []): string
    {
        $object = new JsonSchema();
        $class = new ClassGuess($object, '#/definitions/Payload', 'Payload');
        $class->setProperties(\is_array($properties) ? $properties : [$properties]);
        $class->setRequired($required);
        foreach ($classGuesses as $classGuess) {
            $class->addValidatorGuess($classGuess);
        }

        $schema = new Schema('schema.json', 'Jane\Tests\Generated', '/generated', 'Payload');
        $schema->addClass('#/definitions/Payload', $class);
        $this->schema = $schema;

        $registry = new Registry();
        $registry->addSchema($schema);

        (new ValidatorGenerator(new Naming()))->generate($schema, 'Payload', new Context($registry, false, new EventDispatcher()));

        $files = array_values(array_filter(
            $schema->getFiles(),
            static fn (File $file): bool => ValidatorGenerator::FILE_TYPE_VALIDATOR === $file->getType()
        ));

        self::assertCount(1, $files);

        return (new Standard(['shortArraySyntax' => true]))->prettyPrint([$files[0]->getNode()]);
    }
}
