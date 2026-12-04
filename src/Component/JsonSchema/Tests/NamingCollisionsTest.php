<?php

namespace Jane\Component\JsonSchema\Tests;

use Jane\Component\JsonSchema\Console\Command\GenerateCommand;
use Jane\Component\JsonSchema\Console\Loader\ConfigLoader;
use Jane\Component\JsonSchema\Console\Loader\SchemaLoader;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Console\Input\ArrayInput;
use Symfony\Component\Console\Output\NullOutput;
use Symfony\Component\Filesystem\Filesystem;

/**
 * Generates the "naming-collisions" and "mapping-order" fixtures under their
 * own namespace and loads them: names that used to be invalid PHP (an empty
 * class or property name, an enum case named "class") or to collide (two
 * classes sharing a file) must load, each under a name of its own.
 */
final class NamingCollisionsTest extends TestCase
{
    private const NAMESPACE = 'Jane\Component\JsonSchema\Tests\NamingCollisionsRuntime';

    private static string $directory;

    public static function setUpBeforeClass(): void
    {
        self::$directory = sys_get_temp_dir() . '/jane-json-schema-naming-collisions-' . bin2hex(random_bytes(4));

        self::generate(__DIR__ . '/fixtures/naming-collisions/.jane', [
            'namespace' => self::NAMESPACE . '\Collisions',
            'directory' => self::$directory . '/Collisions',
        ]);

        // the mapped documents of the fixture, in both orders, under namespaces of this test
        $mapping = [];
        foreach ((require __DIR__ . '/fixtures/mapping-order/.jane')['mapping'] as $file => $options) {
            $suffix = substr($options['namespace'], \strlen('Jane\Component\JsonSchema\Tests\Expected\MappingOrder\\'));
            $mapping[$file] = array_merge($options, [
                'namespace' => self::NAMESPACE . '\MappingOrder\\' . $suffix,
                'directory' => self::$directory . '/MappingOrder/' . str_replace('\\', '/', $suffix),
            ]);
        }

        self::generate(__DIR__ . '/fixtures/mapping-order/.jane', ['mapping' => $mapping]);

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
        $classes = GeneratedCode::loadEveryClass(self::$directory, self::NAMESPACE);

        foreach (['Collisions\Model\Test', 'Collisions\Model\Test2', 'Collisions\Model\Test3', 'Collisions\Model\FooBar', 'Collisions\Model\FooBar2', 'Collisions\Model\FooBar3', 'Collisions\Model\Model', 'Collisions\Model\Keyword', 'Collisions\Model\Stacked'] as $class) {
            self::assertContains(self::NAMESPACE . '\\' . $class, $classes);
        }
    }

    public function testClassesNamedAlikeGetAClassEach(): void
    {
        self::assertSame(['a'], $this->publicProperties('Model\FooBar'));
        self::assertSame(['b'], $this->publicProperties('Model\FooBar2'));
        self::assertSame(['c'], $this->publicProperties('Model\FooBar3'));
        self::assertSame(['x'], $this->publicProperties('Model\TestNestInner'));
        self::assertSame(['y'], $this->publicProperties('Model\TestNestInner2'));

        // the root class keeps the "root-class" name, the "test" definition gets a suffix
        self::assertSame(['nestInner', 'nestInner2', 'fooBar', 'test', 'property', 'keyword', 'stacked'], $this->publicProperties('Model\Test'));
        self::assertSame(['d'], $this->publicProperties('Model\Test3'));
        self::assertSame($this->fqcn('Model\Test3'), $this->propertyType('Model\Test', 'test'));
        self::assertSame($this->fqcn('Model\FooBar2'), $this->propertyType('Model\Test', 'fooBar'));
    }

    public function testNonLatinNames(): void
    {
        // the inline object of the "Ελληνικά" property, and the properties of a non-Latin name
        self::assertSame(['property', 'property2', 'name'], $this->publicProperties('Model\Test2'));
        self::assertSame($this->fqcn('Model\Test2'), $this->propertyType('Model\Test', 'property'));
        // the "Ελληνικά" definition
        self::assertSame(['name'], $this->publicProperties('Model\Model'));
    }

    public function testEnumCases(): void
    {
        $keyword = $this->fqcn('Model\Keyword');
        self::assertSame(['ValueClass' => 'class', 'ValueClass2' => 'CLASS', 'Static' => 'static'], array_column(array_map(static fn (\BackedEnum $case): array => [$case->name, $case->value], $keyword::cases()), 1, 0));

        $stacked = $this->fqcn('Model\Stacked');
        self::assertSame(['AB', 'AB2', 'AB3', 'AB4'], array_map(static fn (\UnitEnum $case): string => $case->name, $stacked::cases()));
    }

    public function testMappedDocumentsNameTheirOwnClassesWhateverTheOrder(): void
    {
        foreach (['Forward', 'Reversed'] as $order) {
            $namespace = self::NAMESPACE . '\MappingOrder\\' . $order;

            self::assertTrue(class_exists($namespace . '\Schema2\Model\Foo'), $order);
            self::assertTrue(class_exists($namespace . '\Schema3\Model\Bar'), $order);
            self::assertSame($namespace . '\Schema2\Model\Foo', (string) (new \ReflectionProperty($namespace . '\Schema1\Model\Test', 'foo'))->getType(), $order);
            self::assertSame($namespace . '\Schema3\Model\Bar', (string) (new \ReflectionProperty($namespace . '\Schema2\Model\Foo', 'bar'))->getType(), $order);
        }
    }

    /**
     * @param array<string, mixed> $overrides
     */
    private static function generate(string $fixtureConfig, array $overrides): void
    {
        $configFile = self::$directory . '-' . bin2hex(random_bytes(4)) . '.jane.php';
        file_put_contents($configFile, \sprintf("<?php\n\nreturn array_merge(require %s, %s);\n", var_export($fixtureConfig, true), var_export($overrides, true)));

        try {
            $command = new GenerateCommand(new ConfigLoader(), new SchemaLoader());
            self::assertSame(0, $command->execute(new ArrayInput(['--config-file' => $configFile], $command->getDefinition()), new NullOutput()));
        } finally {
            unlink($configFile);
        }
    }

    private function fqcn(string $class): string
    {
        return self::NAMESPACE . '\Collisions\\' . $class;
    }

    private function propertyType(string $class, string $property): string
    {
        return ltrim((string) (new \ReflectionProperty($this->fqcn($class), $property))->getType(), '?');
    }

    /**
     * @return list<string>
     */
    private function publicProperties(string $class): array
    {
        return array_map(static fn (\ReflectionProperty $property): string => $property->getName(), (new \ReflectionClass($this->fqcn($class)))->getProperties(\ReflectionProperty::IS_PUBLIC));
    }
}
