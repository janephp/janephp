<?php

namespace Jane\Component\OpenApiCommon\Tests\Guesser;

use Jane\Component\JsonSchema\Jane;
use Jane\Component\JsonSchema\JsonSchema\Model\JsonSchema;
use Jane\Component\JsonSchemaRuntime\Reference;
use Jane\Component\OpenApiCommon\Guesser\GuessClass;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Filesystem\Filesystem;

class GuessClassTest extends TestCase
{
    private string $tmpDir;

    protected function setUp(): void
    {
        $this->tmpDir = sys_get_temp_dir() . '/jane-guess-class-' . uniqid('', true);
        (new Filesystem())->mkdir($this->tmpDir);
    }

    protected function tearDown(): void
    {
        (new Filesystem())->remove($this->tmpDir);
    }

    public function testResolveReturnsTheLastHopOfAChainOfReferences(): void
    {
        $file = $this->tmpDir . '/schema.json';
        file_put_contents($file, (string) json_encode(['definitions' => [
            'Creature' => ['$ref' => '#/definitions/Animal'],
            'Animal' => ['$ref' => '#/definitions/Pet'],
            'Pet' => ['type' => 'object', 'properties' => ['name' => ['type' => 'string']]],
        ]]));

        $guessClass = new GuessClass(JsonSchema::class, Jane::buildSerializer());

        [$reference, $schema] = $guessClass->resolve(new Reference('#/definitions/Creature', $file), JsonSchema::class);

        self::assertSame($file . '#/definitions/Pet', $reference);
        self::assertInstanceOf(JsonSchema::class, $schema);
        self::assertSame('object', $schema->type);
    }
}
