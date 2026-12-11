<?php

namespace Jane\Component\JsonSchema\Tests\Guesser\Guess;

use Jane\Component\JsonSchema\Generator\Context\Context;
use Jane\Component\JsonSchema\Guesser\Guess\ArrayType;
use Jane\Component\JsonSchema\Guesser\Guess\MapType;
use Jane\Component\JsonSchema\Guesser\Guess\MultipleType;
use Jane\Component\JsonSchema\Guesser\Guess\ObjectType;
use Jane\Component\JsonSchema\Guesser\Guess\TupleType;
use Jane\Component\JsonSchema\Guesser\Guess\Type;
use Jane\Component\JsonSchema\JsonSchema\Model\JsonSchema;
use Jane\Component\JsonSchema\Registry\Registry;
use Jane\Component\JsonSchema\Registry\Schema;
use PhpParser\Node\Expr\Variable;
use PhpParser\PrettyPrinter\Standard;
use PHPUnit\Framework\TestCase;
use Symfony\Component\EventDispatcher\EventDispatcher;

class ArrayTypeTest extends TestCase
{
    public function testAListOfAUnionDocumentsTheUnionOnce(): void
    {
        $items = new MultipleType(new JsonSchema());
        $items->addType(new ObjectType(new JsonSchema(), 'Cat', 'Jane\Test'));
        $items->addType(new Type(new JsonSchema(), Type::TYPE_INTEGER));

        self::assertSame('list<Cat|int>', (string) (new ArrayType(new JsonSchema(), $items))->getDocTypeHint('Jane\Test\Model'));
    }

    /**
     * `{allOf: [$ref: Cat], nullable: true}` items are typed with Cat, whose schema is not nullable: the list keeps a
     * null item instead of denormalizing it to an empty Cat.
     */
    public function testANullableWrapperAroundAModelKeepsNullItems(): void
    {
        $wrapper = new JsonSchema();
        $wrapper->type = ['object', 'null'];
        $itemType = new ObjectType(new JsonSchema(), 'Cat', 'Jane\Test');

        $listSchema = new JsonSchema();
        $listSchema->items = $wrapper;
        $mapSchema = new JsonSchema();
        $mapSchema->additionalProperties = $wrapper;

        foreach ([new ArrayType($listSchema, $itemType), new MapType($mapSchema, $itemType)] as $type) {
            self::assertStringContainsString('Cat|null', (string) $type->getDocTypeHint('Jane\Test\Model'));
            self::assertStringContainsString('if (null === $value) {', $this->printDenormalization($type));
        }

        // without the wrapper, the model's own denormalizer handles the item
        $plainSchema = new JsonSchema();
        $plainSchema->items = new JsonSchema();
        self::assertStringNotContainsString('if (null === $value) {', $this->printDenormalization(new ArrayType($plainSchema, $itemType)));
    }

    private function printDenormalization(ArrayType $type): string
    {
        $context = new Context(new Registry(), true, new EventDispatcher());
        $context->setCurrentSchema(new Schema('/schema.json', 'Jane\Test', '/tmp', 'Test'));

        [$statements] = $type->createDenormalizationStatement($context, new Variable('input'));

        return (new Standard())->prettyPrint($statements);
    }

    public function testATupleDocumentsEachPosition(): void
    {
        $schema = new JsonSchema();
        $schema->minItems = 1;
        $positions = [new Type(new JsonSchema(), Type::TYPE_STRING), new ObjectType(new JsonSchema(), 'Cat', 'Jane\Test')];

        self::assertSame('array{0: string, 1?: Cat, ...}', (string) (new TupleType($schema, $positions, new Type(new JsonSchema(), Type::TYPE_MIXED), 1))->getDocTypeHint('Jane\Test\Model'));
        self::assertSame('array{0?: string, 1?: Cat, ...<int, int>}', (string) (new TupleType($schema, $positions, new Type(new JsonSchema(), Type::TYPE_INTEGER)))->getDocTypeHint('Jane\Test\Model'));
        self::assertSame('array{0?: string, 1?: Cat}', (string) (new TupleType($schema, $positions, null))->getDocTypeHint('Jane\Test\Model'));
    }
}
