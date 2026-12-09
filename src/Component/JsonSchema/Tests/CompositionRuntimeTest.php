<?php

namespace Jane\Component\JsonSchema\Tests;

use Jane\Component\JsonSchema\Console\Command\GenerateCommand;
use Jane\Component\JsonSchema\Console\Loader\ConfigLoader;
use Jane\Component\JsonSchema\Console\Loader\SchemaLoader;
use Jane\Component\JsonSchemaRuntime\Exception\UninitializedPropertyException;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Console\Input\ArrayInput;
use Symfony\Component\Console\Output\NullOutput;
use Symfony\Component\Filesystem\Filesystem;
use Symfony\Component\Serializer\Encoder\JsonEncoder;
use Symfony\Component\Serializer\Normalizer\ArrayDenormalizer;
use Symfony\Component\Serializer\Serializer;

/**
 * Generates the "composition" fixture under a namespace of its own and loads it: an allOf member without a type, a
 * required list inherited through allOf, unions of lists, boolean schemas, conditional and unevaluated keywords, an
 * array or object, and tuples keep their data.
 */
final class CompositionRuntimeTest extends TestCase
{
    private const NAMESPACE = 'Jane\Component\JsonSchema\Tests\CompositionRuntime';

    private static string $directory;

    public static function setUpBeforeClass(): void
    {
        self::$directory = sys_get_temp_dir() . '/jane-json-schema-composition-' . bin2hex(random_bytes(4));

        $configFile = self::$directory . '.jane.php';
        file_put_contents($configFile, \sprintf("<?php\n\nreturn array_merge(require %s, %s);\n", var_export(__DIR__ . '/fixtures/composition/.jane', true), var_export(['namespace' => self::NAMESPACE, 'directory' => self::$directory], true)));

        try {
            $command = new GenerateCommand(new ConfigLoader(), new SchemaLoader());
            self::assertSame(0, $command->execute(new ArrayInput(['--config-file' => $configFile], $command->getDefinition()), new NullOutput()));
        } finally {
            unlink($configFile);
        }

        spl_autoload_register(static function (string $class): void {
            if (!str_starts_with($class, self::NAMESPACE . '\\')) {
                return;
            }

            $file = self::$directory . '/' . str_replace('\\', '/', substr($class, \strlen(self::NAMESPACE) + 1)) . '.php';

            if (is_file($file)) {
                require_once $file;
            }
        });
    }

    public static function tearDownAfterClass(): void
    {
        (new Filesystem())->remove(self::$directory);
    }

    public function testATypelessAllOfMemberKeepsItsProperties(): void
    {
        $this->assertRoundTrip(['typeless' => ['name' => 'a', 'extra' => 'kept']]);
    }

    public function testARequiredListInheritedThroughAllOfIsEnforcedOnNormalize(): void
    {
        $this->assertRoundTrip(['inherited' => ['name' => 'a', 'label' => 'b', 'code' => 1]]);

        $inherited = $this->serializer()->denormalize(['name' => 'a', 'label' => 'b'], self::fqcn('Model\InheritedRequired'));

        $this->expectException(UninitializedPropertyException::class);
        $this->serializer()->normalize($inherited);
    }

    public function testASingleReferenceInAllOfIsTheReferencedModel(): void
    {
        $model = $this->serializer()->denormalize(['single' => ['meow' => 'm']], self::fqcn('Model\Test'));

        self::assertInstanceOf(self::fqcn('Model\Cat'), $model->single);
    }

    public function testTheSecondListBranchIsReached(): void
    {
        $serializer = $this->serializer();

        $models = $serializer->denormalize(['lists' => [['meow' => 'm']]], self::fqcn('Model\Test'));
        $integers = $serializer->denormalize(['lists' => [1, 2]], self::fqcn('Model\Test'));

        self::assertInstanceOf(self::fqcn('Model\Cat'), $models->lists[0]);
        self::assertSame([1, 2], $integers->lists);
        self::assertSame(['lists' => [1, 2]], $serializer->normalize($integers));
    }

    public function testABooleanSchemaPropertyKeepsAnyValue(): void
    {
        $this->assertRoundTrip(['anything' => ['any' => ['thing']]]);
    }

    public function testConditionalAndUnevaluatedPropertiesAreKept(): void
    {
        $this->assertRoundTrip([
            'conditional' => ['kind' => 'card', 'cardNumber' => '4242', 'iban' => 'FR76', 'kindLabel' => 'Card'],
            'unevaluated' => ['known' => 'k', 'other' => 'kept'],
        ]);
    }

    public function testAnArrayOrObjectKeepsItsKeys(): void
    {
        $this->assertRoundTrip(['arrayOrObject' => ['a' => 1]]);
        $this->assertRoundTrip(['arrayOrObject' => [1, 2]]);
    }

    public function testTuplePositionsAreTyped(): void
    {
        $serializer = $this->serializer();
        $model = $serializer->denormalize(['tuple' => ['a', ['meow' => 'm'], 3], 'prefixTuple' => [1, ['x' => 1.5]]], self::fqcn('Model\Test'));

        self::assertSame('a', $model->tuple[0]);
        self::assertInstanceOf(self::fqcn('Model\Cat'), $model->tuple[1]);
        self::assertSame(3, $model->tuple[2]);
        self::assertSame(1, $model->prefixTuple[0]);
        self::assertInstanceOf(self::fqcn('Model\TestPrefixTupleItem1'), $model->prefixTuple[1]);
        self::assertSame('{"tuple":["a",{"meow":"m"},3],"prefixTuple":[1,{"x":1.5}]}', $serializer->serialize($model, 'json'));
    }

    private function assertRoundTrip(array $data): void
    {
        $serializer = $this->serializer();
        $json = json_encode($data, \JSON_THROW_ON_ERROR);

        self::assertSame($json, $serializer->serialize($serializer->deserialize($json, self::fqcn('Model\Test'), 'json'), 'json'));
    }

    private function serializer(): Serializer
    {
        return new Serializer([new ArrayDenormalizer(), new (self::fqcn('Normalizer\JaneObjectNormalizer'))()], [new JsonEncoder()]);
    }

    /**
     * Name a class generated at runtime, which static analysis cannot know.
     */
    private static function fqcn(string $class): string
    {
        return self::NAMESPACE . '\\' . $class;
    }
}
