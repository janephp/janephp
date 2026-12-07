<?php

namespace Jane\Component\JsonSchema\Tests;

use Jane\Component\JsonSchema\Console\Command\GenerateCommand;
use Jane\Component\JsonSchema\Console\Loader\ConfigLoader;
use Jane\Component\JsonSchema\Console\Loader\SchemaLoader;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Console\Input\ArrayInput;
use Symfony\Component\Console\Output\NullOutput;
use Symfony\Component\Filesystem\Filesystem;
use Symfony\Component\Serializer\Encoder\JsonEncoder;
use Symfony\Component\Serializer\Exception\NotNormalizableValueException;
use Symfony\Component\Serializer\Normalizer\ArrayDenormalizer;
use Symfony\Component\Serializer\Serializer;

/**
 * Generates the "null-handling" fixture under namespaces of its own and loads it: null is accepted wherever the schema
 * allows it, also without a `type` list, a nullable enum gets its enum class, a nullable map is denormalized, a bare
 * `type: object` stays an object, null items stay null, a scalar where a model is expected throws, and a null
 * required date round trips with strict: false.
 */
final class NullHandlingRuntimeTest extends TestCase
{
    private const NAMESPACE = 'Jane\Component\JsonSchema\Tests\NullHandlingRuntime';
    private const WHEN = '2024-01-01T10:00:00+00:00';

    private static string $directory;

    public static function setUpBeforeClass(): void
    {
        self::$directory = sys_get_temp_dir() . '/jane-json-schema-null-handling-' . bin2hex(random_bytes(4));

        self::generate(['namespace' => self::NAMESPACE . '\Defaults', 'directory' => self::$directory . '/Defaults']);
        self::generate(['namespace' => self::NAMESPACE . '\NoValidation', 'directory' => self::$directory . '/NoValidation', 'validation' => false]);
        self::generate(['namespace' => self::NAMESPACE . '\NotStrict', 'directory' => self::$directory . '/NotStrict', 'validation' => false, 'strict' => false]);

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

    public function testNullIsAcceptedWhereTheSchemaAllowsItWithoutATypeList(): void
    {
        $data = ['when' => self::WHEN, 'oneOfChild' => null, 'anything' => null, 'enumWithNull' => null, 'nullableEnum' => null, 'nullableMap' => null];

        $model = $this->serializer('Defaults')->denormalize($data, self::fqcn('Defaults\Model\Test'));

        foreach (['oneOfChild', 'anything', 'enumWithNull', 'nullableEnum', 'nullableMap'] as $property) {
            self::assertNull($model->{$property}, $property);
        }
    }

    public function testATypedPropertyStillRefusesNull(): void
    {
        $this->expectException(self::fqcn('Defaults\Runtime\Normalizer\ValidationException'));

        $this->serializer('Defaults')->denormalize(['when' => self::WHEN, 'bareObject' => null], self::fqcn('Defaults\Model\Test'));
    }

    public function testANullableEnumGetsItsEnumClass(): void
    {
        $model = $this->serializer('Defaults')->denormalize(['when' => self::WHEN, 'nullableEnum' => 'b'], self::fqcn('Defaults\Model\Test'));

        self::assertSame(\constant(self::fqcn('Defaults\Model\TestNullableEnum::B')), $model->nullableEnum);
    }

    public function testANullableMapAndABareObjectStayObjects(): void
    {
        $serializer = $this->serializer('Defaults');
        $json = '{"when":"2024-01-01T10:00:00+00:00","nullableMap":{"a":1},"bareObject":{}}';

        $model = $serializer->deserialize($json, self::fqcn('Defaults\Model\Test'), 'json');

        self::assertSame(1, $model->nullableMap['a']);
        self::assertSame($json, $serializer->serialize($model, 'json'));
    }

    public function testNullItemsStayNull(): void
    {
        $serializer = $this->serializer('NoValidation');
        $data = ['when' => self::WHEN, 'lists' => [null, ['x']]];

        $model = $serializer->denormalize($data, self::fqcn('NoValidation\Model\Test'));

        self::assertSame([null, ['x']], $model->lists);
        self::assertSame($data, $serializer->normalize($model));
    }

    public function testAScalarWhereAModelIsExpectedThrows(): void
    {
        $this->expectException(NotNormalizableValueException::class);

        $this->serializer('NoValidation')->denormalize(['when' => self::WHEN, 'child' => 'Rex'], self::fqcn('NoValidation\Model\Test'));
    }

    public function testANullRequiredDateRoundTripsWithoutStrictMode(): void
    {
        $serializer = $this->serializer('NotStrict');

        $model = $serializer->denormalize(['when' => null], self::fqcn('NotStrict\Model\Test'));

        self::assertNull($model->when);
        self::assertSame(['when' => null], $serializer->normalize($model));
    }

    private function serializer(string $mode): Serializer
    {
        return new Serializer([new ArrayDenormalizer(), new (self::fqcn($mode . '\Normalizer\JaneObjectNormalizer'))()], [new JsonEncoder()]);
    }

    /**
     * Name a class generated at runtime, which static analysis cannot know.
     */
    private static function fqcn(string $class): string
    {
        return self::NAMESPACE . '\\' . $class;
    }

    private static function generate(array $overrides): void
    {
        $configFile = self::$directory . '-' . bin2hex(random_bytes(4)) . '.jane.php';
        file_put_contents($configFile, \sprintf("<?php\n\nreturn array_merge(require %s, %s);\n", var_export(__DIR__ . '/fixtures/null-handling/.jane', true), var_export($overrides, true)));

        try {
            $command = new GenerateCommand(new ConfigLoader(), new SchemaLoader());
            self::assertSame(0, $command->execute(new ArrayInput(['--config-file' => $configFile], $command->getDefinition()), new NullOutput()));
        } finally {
            unlink($configFile);
        }
    }
}
