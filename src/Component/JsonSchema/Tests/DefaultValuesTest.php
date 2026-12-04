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
use Symfony\Component\Serializer\Normalizer\ArrayDenormalizer;
use Symfony\Component\Serializer\Serializer;

/**
 * Generates the "default-type-mismatch" fixture under namespaces of its own and loads it: a schema default that
 * does not fit the PHP type of its property used to make the model class fatal, and a non-required property still
 * holding its default used to be sent anyway.
 */
final class DefaultValuesTest extends TestCase
{
    private const NAMESPACE = 'Jane\Component\JsonSchema\Tests\DefaultValuesRuntime';

    private static string $directory;

    public static function setUpBeforeClass(): void
    {
        self::$directory = sys_get_temp_dir() . '/jane-json-schema-default-values-' . bin2hex(random_bytes(4));

        self::generate(['namespace' => self::NAMESPACE . '\Throw', 'directory' => self::$directory . '/Throw']);
        self::generate(['namespace' => self::NAMESPACE . '\Scalar', 'directory' => self::$directory . '/Scalar', 'enums-unknown-value' => 'scalar']);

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

    public function testEveryGeneratedClassLoads(): void
    {
        foreach (['Throw', 'Scalar'] as $mode) {
            self::assertContains(self::NAMESPACE . '\\' . $mode . '\Model\Test', GeneratedCode::loadEveryClass(self::$directory . '/' . $mode, self::NAMESPACE . '\\' . $mode));
        }
    }

    public function testOnlyDefaultsFittingThePropertyTypeAreDeclared(): void
    {
        $model = new (self::fqcn('Throw\Model\Test'))();

        self::assertSame(\constant(self::NAMESPACE . '\Throw\Model\Status::Active'), $model->status);
        self::assertSame(\constant(self::NAMESPACE . '\Throw\Model\TestStatusWithDefault::Inactive'), $model->statusWithDefault);
        self::assertSame(\constant(self::NAMESPACE . '\Throw\Model\TestPriority::Value2'), $model->priority);
        self::assertSame(42, $model->integerWithNumericString);
        self::assertFalse($model->booleanWithStringFalse);
        self::assertSame(1.0, $model->numberWithInteger);
        self::assertSame('always sent', $model->requiredWithDefault);

        // dropped: no value of the property type matches them
        foreach (['dateTime', 'date', 'statusWithUnknownDefault', 'integerWithString', 'booleanWithString', 'stringWithBoolean'] as $property) {
            self::assertFalse((new \ReflectionProperty($model, $property))->hasDefaultValue(), \sprintf('"%s" must have no default.', $property));
        }
    }

    public function testAnUnknownEnumDefaultStaysRawInScalarMode(): void
    {
        $model = new (self::fqcn('Scalar\Model\Test'))();

        self::assertSame(\constant(self::NAMESPACE . '\Scalar\Model\TestStatusWithDefault::Inactive'), $model->statusWithDefault);
        self::assertSame('archived', $model->statusWithUnknownDefault);
    }

    public function testAPropertyStillHoldingItsDefaultIsNotSent(): void
    {
        $serializer = $this->serializer();
        $model = new (self::fqcn('Throw\Model\Test'))();

        // the required property is always sent, also with its default
        self::assertSame(['requiredWithDefault' => 'always sent'], $serializer->normalize($model));

        $model->integerWithNumericString = 7;
        $model->statusWithDefault = \constant(self::NAMESPACE . '\Throw\Model\TestStatusWithDefault::Active');

        self::assertSame(['statusWithDefault' => 'active', 'integerWithNumericString' => 7, 'requiredWithDefault' => 'always sent'], $serializer->normalize($model));
    }

    public function testADenormalizedValueOtherThanTheDefaultIsSentBack(): void
    {
        $serializer = $this->serializer();
        $data = ['priority' => 3, 'booleanWithStringFalse' => true, 'numberWithInteger' => 2.5, 'requiredWithDefault' => 'x'];

        $model = $serializer->denormalize($data, self::NAMESPACE . '\Throw\Model\Test');

        self::assertSame($data, $serializer->normalize($model));
    }

    private function serializer(): Serializer
    {
        return new Serializer([new ArrayDenormalizer(), new (self::fqcn('Throw\Normalizer\JaneObjectNormalizer'))()], [new JsonEncoder()]);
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
        file_put_contents($configFile, \sprintf("<?php\n\nreturn array_merge(require %s, %s);\n", var_export(__DIR__ . '/fixtures/default-type-mismatch/.jane', true), var_export($overrides, true)));

        try {
            $command = new GenerateCommand(new ConfigLoader(), new SchemaLoader());
            self::assertSame(0, $command->execute(new ArrayInput(['--config-file' => $configFile], $command->getDefinition()), new NullOutput()));
        } finally {
            unlink($configFile);
        }
    }
}
