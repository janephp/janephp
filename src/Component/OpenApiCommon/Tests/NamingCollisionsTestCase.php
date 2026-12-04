<?php

namespace Jane\Component\OpenApiCommon\Tests;

use Jane\Component\JsonSchema\Tests\GeneratedCode;
use PHPUnit\Framework\TestCase;

/**
 * Generates the "naming-collisions" fixture of an OpenAPI version and loads
 * it: names that used to be invalid PHP ($this, $1st, a method named
 * 123start, a {item-id} leaking into a method name) or to collide (two
 * parameters, an operation and a Client method, two classes or two security
 * schemes sharing a name) must now load, each under a name of its own.
 */
abstract class NamingCollisionsTestCase extends TestCase
{
    use GeneratedFixtureClientTrait;

    abstract protected static function fixtureDirectory(): string;

    abstract protected static function namespace(): string;

    public static function setUpBeforeClass(): void
    {
        self::generateFixtureClient(static::fixtureDirectory(), static::namespace());
    }

    public static function tearDownAfterClass(): void
    {
        self::removeGeneratedFixtureClients();
    }

    public function testEveryGeneratedClassLoads(): void
    {
        $classes = GeneratedCode::loadEveryClass(self::$generatedFixtureDirectories[0], static::namespace());

        foreach (['Model\FooBar', 'Model\FooBar2', 'Model\FooBar3', 'Model\Holder', 'Model\Holder2', 'Model\HolderNestInner', 'Model\HolderNestInner2', 'Authentication\ApiKeyAuthentication', 'Authentication\ApiKeyAuthentication2'] as $class) {
            self::assertContains(static::namespace() . '\\' . $class, $classes);
        }
    }

    public function testPathParameterVariablesAreValidAndDistinct(): void
    {
        // "$this" cannot be a parameter, "$1st" is not a variable
        self::assertSame(['this2'], $this->constructorParameters('GetThis'));
        self::assertSame('/this/a%20b', $this->endpoint('GetThis', 'a b')->getUri());
        self::assertSame(['_1st'], $this->constructorParameters('GetFirst'));
        self::assertSame('/first/1', $this->endpoint('GetFirst', 1)->getUri());

        // the first declared parameter keeps its name
        self::assertSame(['userId', 'userId2'], $this->constructorParameters('GetUser'));
        self::assertSame('/users/1/2', $this->endpoint('GetUser', 1, 2)->getUri());
    }

    public function testUrlBasedNameOfAParameterWithAHyphen(): void
    {
        self::assertSame(['itemId'], $this->constructorParameters('GetItemByItemId'));
        self::assertSame('/items/x', $this->endpoint('GetItemByItemId', 'x')->getUri());
        self::assertTrue(method_exists(static::namespace() . '\Client', 'getItemByItemId'));
    }

    public function testOperationMethodsDoNotOverrideTheClient(): void
    {
        $client = new \ReflectionClass(static::namespace() . '\Client');

        self::assertTrue($client->hasMethod('_123start'));
        self::assertTrue($client->hasMethod('create2'));
        self::assertTrue($client->hasMethod('executeEndpoint2'));
        self::assertTrue($client->hasMethod('stream2'));
        self::assertTrue($client->getMethod('create')->isStatic(), 'create() stays the generated factory.');
        self::assertSame(1, $client->getMethod('executeEndpoint')->getNumberOfParameters(), 'executeEndpoint() stays the runtime one.');

        // only the client method clashed: the endpoint classes keep their names
        foreach (['Create', 'ExecuteEndpoint', 'Stream', '_123start'] as $endpoint) {
            self::assertTrue(class_exists(static::namespace() . '\Endpoint\\' . $endpoint), $endpoint);
        }
    }

    public function testSecuritySchemesNamedAlikeGetAClassEach(): void
    {
        $first = static::namespace() . '\Authentication\ApiKeyAuthentication';
        $second = static::namespace() . '\Authentication\ApiKeyAuthentication2';

        self::assertSame('api-key', (new $first('key'))->getScope());
        self::assertSame('api_key', (new $second('key'))->getScope());
    }

    public function testClassesNamedAlikeGetAClassEach(): void
    {
        self::assertSame(['a'], $this->publicProperties('Model\FooBar'));
        self::assertSame(['b'], $this->publicProperties('Model\FooBar2'));
        self::assertSame(['c'], $this->publicProperties('Model\FooBar3'));
        self::assertSame(['x'], $this->publicProperties('Model\HolderNestInner'));
        self::assertSame(['y'], $this->publicProperties('Model\HolderNestInner2'));
        self::assertSame(static::namespace() . '\Model\FooBar2', (string) (new \ReflectionProperty(static::namespace() . '\Model\Holder', 'fooBar'))->getType());

        // a non-Latin object property: its class and its own properties used to have an empty name
        self::assertSame(['property', 'property2', 'name'], $this->publicProperties('Model\Holder2'));
        self::assertSame(static::namespace() . '\Model\Holder2', (string) (new \ReflectionProperty(static::namespace() . '\Model\Holder', 'property'))->getType());
    }

    /**
     * @return list<string>
     */
    protected function constructorParameters(string $endpoint): array
    {
        $constructor = (new \ReflectionClass(static::namespace() . '\Endpoint\\' . $endpoint))->getConstructor();

        return array_map(static fn (\ReflectionParameter $parameter): string => $parameter->getName(), $constructor?->getParameters() ?? []);
    }

    protected function endpoint(string $endpoint, mixed ...$arguments): object
    {
        $class = static::namespace() . '\Endpoint\\' . $endpoint;

        return new $class(...$arguments);
    }

    /**
     * @return list<string>
     */
    protected function publicProperties(string $class): array
    {
        $properties = (new \ReflectionClass(static::namespace() . '\\' . $class))->getProperties(\ReflectionProperty::IS_PUBLIC);

        return array_values(array_map(static fn (\ReflectionProperty $property): string => $property->getName(), array_filter($properties, static fn (\ReflectionProperty $property): bool => !$property->isStatic())));
    }
}
