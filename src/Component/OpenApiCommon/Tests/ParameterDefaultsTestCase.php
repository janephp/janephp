<?php

namespace Jane\Component\OpenApiCommon\Tests;

use PHPUnit\Framework\TestCase;
use Symfony\Component\Serializer\Encoder\JsonEncoder;
use Symfony\Component\Serializer\Normalizer\ArrayDenormalizer;
use Symfony\Component\Serializer\Serializer;

/**
 * Runtime coverage of the `parameter-defaults` fixture of each OpenAPI version: a required query or header parameter
 * with a default used never to be sent, and a body property still holding its default used to be sent anyway.
 */
abstract class ParameterDefaultsTestCase extends TestCase
{
    /**
     * The namespace of the `parameter-defaults` fixture, `…\Expected\ParameterDefaults`.
     */
    abstract protected static function fixtureNamespace(): string;

    /**
     * The fixtures directory of the component.
     */
    abstract protected static function fixturesDirectory(): string;

    /**
     * Build the PutItem endpoint with its required arguments only.
     */
    abstract protected function createPutItem(array $queryParameters = [], array $headerParameters = []): object;

    public static function setUpBeforeClass(): void
    {
        $namespace = static::fixtureNamespace();
        $directory = static::fixturesDirectory() . '/parameter-defaults/expected';

        spl_autoload_register(static function (string $class) use ($namespace, $directory): void {
            if (!str_starts_with($class, $namespace . '\\')) {
                return;
            }

            $file = $directory . '/' . str_replace('\\', '/', substr($class, \strlen($namespace) + 1)) . '.php';
            if (is_file($file)) {
                require_once $file;
            }
        });
    }

    public function testRequiredQueryAndHeaderParametersSendTheirDefault(): void
    {
        $endpoint = $this->createPutItem();

        self::assertSame('limit=20&sort=asc', $endpoint->getQueryString());
        self::assertSame('v1', $endpoint->getHeaders()['X-Api-Version'] ?? null);
    }

    public function testAPassedParameterReplacesTheDefault(): void
    {
        $endpoint = $this->createPutItem(['limit' => 5], ['X-Api-Version' => 'v2']);

        self::assertSame('limit=5&sort=asc', $endpoint->getQueryString());
        self::assertSame('v2', $endpoint->getHeaders()['X-Api-Version'] ?? null);
    }

    public function testABodyPropertyStillHoldingItsDefaultIsNotSent(): void
    {
        $serializer = $this->serializer();
        $item = new (static::fixtureNamespace() . '\Model\Item')();

        // "name" is required: always sent, also with its default
        self::assertSame(['name' => 'unnamed'], $serializer->normalize($item));

        $item->quantity = 3;
        $item->enabled = false;
        $item->tags = ['a'];

        self::assertSame(['name' => 'unnamed', 'quantity' => 3, 'enabled' => false, 'tags' => ['a']], $serializer->normalize($item));
    }

    public function testADenormalizedValueOtherThanTheDefaultIsSentBack(): void
    {
        $serializer = $this->serializer();
        $data = ['name' => 'box', 'quantity' => 2, 'enabled' => false, 'label' => 'x'];

        self::assertSame($data, $serializer->normalize($serializer->denormalize($data, static::fixtureNamespace() . '\Model\Item')));
    }

    /**
     * Assert the file of the endpoint compiles without any deprecation, such as an implicitly nullable parameter.
     */
    protected static function assertEndpointCompilesWithoutDeprecation(string $endpoint): void
    {
        $file = static::fixturesDirectory() . '/parameter-defaults/expected/Endpoint/' . $endpoint . '.php';
        exec(\sprintf('%s -d error_reporting=-1 -d display_errors=1 -l %s 2>&1', escapeshellarg(\PHP_BINARY), escapeshellarg($file)), $output, $exitCode);

        self::assertSame(0, $exitCode, implode("\n", $output));
        self::assertStringNotContainsString('Deprecated', implode("\n", $output));
    }

    private function serializer(): Serializer
    {
        return new Serializer([new ArrayDenormalizer(), new (static::fixtureNamespace() . '\Normalizer\JaneObjectNormalizer')()], [new JsonEncoder()]);
    }
}
