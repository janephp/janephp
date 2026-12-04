<?php

namespace Jane\Component\JsonSchema\Tests\Guesser;

use Jane\Component\JsonSchema\Guesser\Guess\ArrayType;
use Jane\Component\JsonSchema\Guesser\Guess\MultipleType;
use Jane\Component\JsonSchema\Guesser\JsonSchema\JsonSchemaGuesserFactory;
use Jane\Component\JsonSchema\Jane;
use Jane\Component\JsonSchema\JsonSchema\Model\JsonSchema;
use Jane\Component\JsonSchema\Registry\Registry;
use Jane\Component\JsonSchema\Registry\Schema;
use Jane\Component\JsonSchemaRuntime\Reference;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Filesystem\Filesystem;

class ReferenceGuesserTest extends TestCase
{
    private string $tmpDir;

    protected function setUp(): void
    {
        $this->tmpDir = sys_get_temp_dir() . '/jane-reference-guesser-' . uniqid('', true);
        (new Filesystem())->mkdir($this->tmpDir);
    }

    protected function tearDown(): void
    {
        (new Filesystem())->remove($this->tmpDir);
    }

    public function testTwoDocumentsReferencingEachOtherAreWalkedOnce(): void
    {
        $this->writeJson('a.json', [
            'type' => 'object',
            'properties' => ['b' => ['$ref' => 'b.json#/definitions/B']],
        ]);
        $this->writeJson('b.json', ['definitions' => [
            'B' => ['type' => 'object', 'properties' => ['c' => ['$ref' => 'c.json#/definitions/C']]],
        ]]);
        $this->writeJson('c.json', ['definitions' => [
            'C' => ['type' => 'object', 'properties' => ['b' => ['$ref' => 'b.json#/definitions/B']]],
        ]]);

        $registry = $this->guessClasses('a.json');

        $classes = $registry->getFirstSchema()->getClasses();
        self::assertCount(3, $classes);
        self::assertNotNull($registry->getClass($this->tmpDir . '/b.json#/definitions/B'));
        self::assertNotNull($registry->getClass($this->tmpDir . '/c.json#/definitions/C'));
    }

    public function testAReferenceIsMarkedOncePerRegistry(): void
    {
        $registry = new Registry();

        self::assertTrue($registry->markReferenceGuessed('/schemas/b.json#/definitions/B'));
        self::assertFalse($registry->markReferenceGuessed('/schemas/b.json#/definitions/B'));
        self::assertTrue((new Registry())->markReferenceGuessed('/schemas/b.json#/definitions/B'));
    }

    public function testARecursiveSchemaWithoutAClassTypesItsRecursionAsMixed(): void
    {
        $this->writeJson('schema.json', [
            'definitions' => [
                'Value' => [
                    'oneOf' => [
                        ['type' => 'string'],
                        ['type' => 'array', 'items' => ['$ref' => '#/definitions/Value']],
                    ],
                ],
            ],
        ]);

        $serializer = Jane::buildSerializer();
        $registry = new Registry();
        $registry->addSchema(new Schema($this->tmpDir . '/schema.json', 'Test', $this->tmpDir, 'Test'));

        $type = JsonSchemaGuesserFactory::create($serializer)->guessType(
            new Reference('#/definitions/Value', $this->tmpDir . '/schema.json'),
            'value',
            $this->tmpDir . '/schema.json#/properties/value',
            $registry
        );

        self::assertInstanceOf(MultipleType::class, $type);
        self::assertSame(['string', 'array'], array_map(static fn ($type) => $type->getName(), $type->getTypes()));
        $arrayType = $type->getTypes()[1];
        self::assertInstanceOf(ArrayType::class, $arrayType);
        self::assertSame('mixed', $arrayType->getItemType()->getName());
    }

    private function guessClasses(string $file): Registry
    {
        $serializer = Jane::buildSerializer();
        $registry = new Registry();
        $registry->addSchema(new Schema($this->tmpDir . '/' . $file, 'Test', $this->tmpDir, 'Test'));

        $jsonSchema = $serializer->deserialize((string) file_get_contents($this->tmpDir . '/' . $file), JsonSchema::class, 'json', [
            'document-origin' => $this->tmpDir . '/' . $file,
        ]);
        JsonSchemaGuesserFactory::create($serializer)->guessClass($jsonSchema, 'Test', $this->tmpDir . '/' . $file . '#', $registry);

        return $registry;
    }

    private function writeJson(string $file, array $data): void
    {
        file_put_contents($this->tmpDir . '/' . $file, (string) json_encode($data));
    }
}
