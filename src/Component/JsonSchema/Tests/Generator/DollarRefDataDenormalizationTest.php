<?php

namespace Jane\Component\JsonSchema\Tests\Generator;

use Jane\Component\JsonSchema\Jane;
use Jane\Component\JsonSchema\Printer;
use Jane\Component\JsonSchema\Registry\Registry;
use Jane\Component\JsonSchema\Registry\Schema;
use Jane\Component\JsonSchemaRuntime\Reference;
use PhpParser\PrettyPrinter\Standard;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Filesystem\Filesystem;
use Symfony\Component\Serializer\Encoder\JsonEncoder;
use Symfony\Component\Serializer\Serializer;

/**
 * With the "reference" option, a model normalizer reads a "$ref" key as a JSON Reference only while
 * a document is denormalized (with its "document-origin"): in runtime data, such as a MongoDB DBRef
 * ({"$ref": "users", "$id": 1}), it is data.
 */
class DollarRefDataDenormalizationTest extends TestCase
{
    private string $tmpDir;

    protected function setUp(): void
    {
        $this->tmpDir = sys_get_temp_dir() . '/jane-dollar-ref-data-' . uniqid('', true);
        (new Filesystem())->mkdir($this->tmpDir);
    }

    protected function tearDown(): void
    {
        (new Filesystem())->remove($this->tmpDir);
    }

    public function testDollarRefKeyOfRuntimeDataIsData(): void
    {
        $namespace = $this->generate();
        $serializer = new Serializer([new ($namespace . '\Normalizer\JaneObjectNormalizer')()], [new JsonEncoder()]);

        $document = $serializer->deserialize('{"title": "Hello", "owner": {"$ref": "users", "$id": 1}}', $namespace . '\Model\Test', 'json');

        self::assertInstanceOf($namespace . '\Model\Test', $document);
        self::assertSame('Hello', $document->title);
        self::assertInstanceOf($namespace . '\Model\DBRef', $document->owner);

        $owner = $serializer->deserialize('{"$ref": "users", "$id": 1}', $namespace . '\Model\DBRef', 'json');

        self::assertInstanceOf($namespace . '\Model\DBRef', $owner);
    }

    public function testDollarRefKeyOfADocumentIsAReference(): void
    {
        $namespace = $this->generate();
        $serializer = new Serializer([new ($namespace . '\Normalizer\JaneObjectNormalizer')()], [new JsonEncoder()]);

        $reference = $serializer->deserialize('{"$ref": "#/definitions/DBRef"}', $namespace . '\Model\DBRef', 'json', [
            'document-origin' => $this->tmpDir . '/schema.json',
        ]);

        self::assertInstanceOf(Reference::class, $reference);
    }

    /**
     * Generate a schema with the "reference" option and autoload its namespace.
     */
    private function generate(): string
    {
        $namespace = 'JaneTest\DollarRefData' . str_replace('.', '', uniqid('', true));
        $directory = $this->tmpDir . '/generated';
        $schemaFile = $this->tmpDir . '/schema.json';

        file_put_contents($schemaFile, (string) json_encode([
            'type' => 'object',
            'properties' => [
                'title' => ['type' => 'string'],
                'owner' => ['$ref' => '#/definitions/DBRef'],
            ],
            'definitions' => [
                'DBRef' => [
                    'type' => 'object',
                    'properties' => [
                        'collection' => ['type' => 'string'],
                    ],
                ],
            ],
        ]));

        $registry = new Registry();
        $registry->addSchema(new Schema($schemaFile, $namespace, $directory, 'Test'));
        $registry->addOutputDirectory($directory);

        Jane::build(['reference' => true])->generate($registry);
        (new Printer(new Standard(['shortArraySyntax' => true])))->output($registry);

        spl_autoload_register(static function (string $class) use ($namespace, $directory): void {
            if (str_starts_with($class, $namespace . '\\')) {
                require_once $directory . '/' . str_replace('\\', '/', substr($class, \strlen($namespace) + 1)) . '.php';
            }
        });

        return $namespace;
    }
}
