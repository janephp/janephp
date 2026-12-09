<?php

namespace Jane\Component\JsonSchema\Tests\Guesser\Guess;

use Jane\Component\JsonSchema\Guesser\Guess\ArrayType;
use Jane\Component\JsonSchema\Guesser\Guess\MultipleType;
use Jane\Component\JsonSchema\Guesser\Guess\ObjectType;
use Jane\Component\JsonSchema\Guesser\Guess\TupleType;
use Jane\Component\JsonSchema\Guesser\Guess\Type;
use Jane\Component\JsonSchema\JsonSchema\Model\JsonSchema;
use PHPUnit\Framework\TestCase;

class ArrayTypeTest extends TestCase
{
    public function testAListOfAUnionDocumentsTheUnionOnce(): void
    {
        $items = new MultipleType(new JsonSchema());
        $items->addType(new ObjectType(new JsonSchema(), 'Cat', 'Jane\Test'));
        $items->addType(new Type(new JsonSchema(), Type::TYPE_INTEGER));

        self::assertSame('list<Cat|int>', (string) (new ArrayType(new JsonSchema(), $items))->getDocTypeHint('Jane\Test\Model'));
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
