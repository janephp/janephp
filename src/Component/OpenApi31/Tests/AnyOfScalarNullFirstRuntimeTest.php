<?php

namespace Jane\Component\OpenApi31\Tests;

use Jane\Component\OpenApiCommon\Tests\GeneratedFixtureClientTrait;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpClient\MockHttpClient;
use Symfony\Component\HttpClient\Response\MockResponse;

/**
 * An OpenAPI 3.1 anyOf keeps its scalar branches and its reference after a null branch, and a discriminated union
 * picks its branch through a bare-name mapping or, without a mapping, through the schema name.
 */
class AnyOfScalarNullFirstRuntimeTest extends TestCase
{
    use GeneratedFixtureClientTrait;

    private const NAMESPACE = 'Jane\Component\OpenApi31\Tests\AnyOfScalarNullFirstRuntime';

    public static function setUpBeforeClass(): void
    {
        self::generateFixtureClient(__DIR__ . '/fixtures/any-of-scalar-null-first', self::NAMESPACE);
    }

    public static function tearDownAfterClass(): void
    {
        self::removeGeneratedFixtureClients();
    }

    public function testScalarBranchesAndANullFirstBranchAreKept(): void
    {
        $owner = $this->getOwner(['scalar' => 3, 'nullFirst' => ['petType' => 'cat', 'meow' => 'meow']]);

        self::assertSame(3, $owner->scalar);
        self::assertInstanceOf(self::fqcn('Model\Cat'), $owner->nullFirst);
        self::assertSame('meow', $owner->nullFirst->meow);

        $owner = $this->getOwner(['scalar' => 'three', 'nullFirst' => null]);

        self::assertSame('three', $owner->scalar);
        self::assertNull($owner->nullFirst);
    }

    public function testDiscriminatedUnionsPickTheirBranch(): void
    {
        $owner = $this->getOwner([
            'bareNameMapping' => ['petType' => 'dog', 'bark' => 'woof'],
            'noMapping' => ['petType' => 'Cat', 'meow' => 'meow'],
        ]);

        self::assertInstanceOf(self::fqcn('Model\Dog'), $owner->bareNameMapping);
        self::assertInstanceOf(self::fqcn('Model\Cat'), $owner->noMapping);
    }

    private function getOwner(array $data): object
    {
        $httpClient = new MockHttpClient(new MockResponse(json_encode($data, \JSON_THROW_ON_ERROR), ['http_code' => 200, 'response_headers' => ['Content-Type' => 'application/json']]), 'https://api.example.com');

        return (self::NAMESPACE . '\Client')::create($httpClient)->getOwner();
    }

    /**
     * Name a class generated at runtime, which static analysis cannot know.
     */
    private static function fqcn(string $class): string
    {
        return self::NAMESPACE . '\\' . $class;
    }
}
