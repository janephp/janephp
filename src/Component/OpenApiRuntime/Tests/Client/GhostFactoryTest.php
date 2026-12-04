<?php

namespace Jane\Component\OpenApiRuntime\Tests\Client;

use Jane\Component\JsonSchemaRuntime\Exception\JaneExceptionInterface;
use Jane\Component\OpenApiRuntime\Client\Exception\LazyResponseMismatchException;
use Jane\Component\OpenApiRuntime\Client\GhostFactory;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class GhostFactoryTest extends TestCase
{
    protected function setUp(): void
    {
        if (!GhostFactory::canCreate()) {
            self::markTestSkipped('native lazy objects require PHP >= 8.4');
        }
    }

    public function testCopiesPrivateProtectedAndInheritedProperties(): void
    {
        $parsed = new GhostFactoryChildModel('kept');
        $parsed->name = 'Rex';
        $parsed->setExtra(['color' => 'brown']);
        $parsed->setOwn(5);

        $proxy = GhostFactory::create(GhostFactoryChildModel::class, static fn (): object => $parsed);

        self::assertTrue((new \ReflectionClass($proxy))->isUninitializedLazyObject($proxy));
        self::assertSame('Rex', $proxy->name);
        self::assertSame(['color' => 'brown'], $proxy->getExtra(), 'the private additional properties must survive the copy.');
        self::assertSame(5, $proxy->getOwn());
        self::assertSame('kept', $proxy->readonly);
    }

    public function testLeavesUninitializedPropertiesUninitialized(): void
    {
        $proxy = GhostFactory::create(GhostFactoryChildModel::class, static fn (): object => new GhostFactoryChildModel());

        self::assertSame([], $proxy->getExtra());
        self::assertFalse((new \ReflectionProperty(GhostFactoryChildModel::class, 'name'))->isInitialized($proxy));
    }

    /**
     * @return iterable<string, array{mixed, string}>
     */
    public static function provideMismatchingValues(): iterable
    {
        yield 'subclass' => [new GhostFactoryChildModel(), GhostFactoryChildModel::class];
        yield 'other class' => [new \stdClass(), 'stdClass'];
        yield 'null' => [null, 'null'];
        yield 'scalar' => ['body', 'string'];
    }

    #[DataProvider('provideMismatchingValues')]
    public function testThrowsWhenTheParsedValueIsNotOfTheProxiedClass(mixed $parsed, string $type): void
    {
        $proxy = GhostFactory::create(GhostFactoryParentModel::class, static fn (): mixed => $parsed);

        try {
            $proxy->name;
            self::fail('Expected a LazyResponseMismatchException.');
        } catch (LazyResponseMismatchException $exception) {
            self::assertInstanceOf(JaneExceptionInterface::class, $exception);
            self::assertSame($parsed, $exception->getValue());
            self::assertSame(GhostFactoryParentModel::class, $exception->getProxiedClass());
            self::assertStringContainsString($type, $exception->getMessage());
            self::assertStringContainsString('eager', $exception->getMessage());
        }
    }

    public function testSupportsOnlyConcreteClasses(): void
    {
        self::assertTrue(GhostFactory::supports(GhostFactoryParentModel::class));
        self::assertFalse(GhostFactory::supports(GhostFactoryEnum::class), 'an enum cannot be a lazy ghost.');
        self::assertFalse(GhostFactory::supports(GhostFactoryAbstractModel::class));
        self::assertFalse(GhostFactory::supports(\Countable::class));
        self::assertFalse(GhostFactory::supports('Jane\Component\OpenApiRuntime\Tests\Client\Missing'));
        self::assertFalse(GhostFactory::supports(\stdClass::class));
    }
}

class GhostFactoryParentModel
{
    public string $name;
    protected ?string $nickname = null;
    private array $extraProperties = [];

    public function getExtra(): array
    {
        return $this->extraProperties;
    }

    public function setExtra(array $extra): void
    {
        $this->extraProperties = $extra;
    }
}

class GhostFactoryChildModel extends GhostFactoryParentModel
{
    private int $own;

    public function __construct(public readonly string $readonly = 'default')
    {
    }

    public function getOwn(): int
    {
        return $this->own;
    }

    public function setOwn(int $own): void
    {
        $this->own = $own;
    }
}

abstract class GhostFactoryAbstractModel
{
}

enum GhostFactoryEnum: string
{
    case A = 'a';
}
