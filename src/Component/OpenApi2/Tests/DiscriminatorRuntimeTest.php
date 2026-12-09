<?php

namespace Jane\Component\OpenApi2\Tests;

use Jane\Component\OpenApiCommon\Tests\GeneratedFixtureClientTrait;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpClient\MockHttpClient;
use Symfony\Component\HttpClient\Response\MockResponse;

/**
 * The standard OpenAPI 2.0 discriminator: a definition composing a discriminated one with allOf is its child, told by
 * its definition name or its `x-discriminator-value`.
 */
class DiscriminatorRuntimeTest extends TestCase
{
    use GeneratedFixtureClientTrait;

    private const NAMESPACE = 'Jane\Component\OpenApi2\Tests\DiscriminatorRuntime';

    /** @var list<string> */
    private array $bodies = [];

    public static function setUpBeforeClass(): void
    {
        self::generateFixtureClient(__DIR__ . '/fixtures/discriminator-standard', self::NAMESPACE);
    }

    public static function tearDownAfterClass(): void
    {
        self::removeGeneratedFixtureClients();
    }

    public function testAChildPayloadGivesTheChildModel(): void
    {
        $cat = $this->createClient('{"name":"Tom","petType":"Cat","huntingSkill":"lazy"}')->postPet(self::pet());

        self::assertInstanceOf(self::fqcn('Model\Cat'), $cat);
        self::assertSame('lazy', $cat->huntingSkill);

        $dog = $this->createClient('{"name":"Rex","petType":"dog","packSize":3}')->postPet(self::pet());

        self::assertInstanceOf(self::fqcn('Model\Dog'), $dog);
        self::assertSame(3, $dog->packSize);
    }

    public function testAChildBodySendsItsOwnProperties(): void
    {
        $cat = new (self::fqcn('Model\Cat'))();
        $cat->name = 'Tom';
        $cat->petType = 'Cat';
        $cat->huntingSkill = 'lazy';

        $this->createClient('{"name":"Tom","petType":"Cat"}')->postPet($cat);

        self::assertSame(['name' => 'Tom', 'petType' => 'Cat', 'huntingSkill' => 'lazy'], json_decode($this->bodies[0], true));
    }

    public function testAParentWhoseDiscriminatorNamesAChildIsSentAsTheParent(): void
    {
        $pet = self::pet();
        $pet->petType = 'Cat';

        $this->createClient('{"name":"Tom","petType":"Pet"}')->postPet($pet);

        self::assertSame(['name' => 'Tom', 'petType' => 'Cat'], json_decode($this->bodies[0], true));
    }

    private static function pet(): object
    {
        $pet = new (self::fqcn('Model\Pet'))();
        $pet->name = 'Tom';
        $pet->petType = 'Pet';

        return $pet;
    }

    private function createClient(string $response): object
    {
        $httpClient = new MockHttpClient(function (string $method, string $url, array $options) use ($response): MockResponse {
            $this->bodies[] = (string) ($options['body'] ?? '');

            return new MockResponse($response, ['http_code' => 200, 'response_headers' => ['Content-Type' => 'application/json']]);
        }, 'https://api.example.com');

        return (self::NAMESPACE . '\Client')::create($httpClient);
    }

    /**
     * Name a class generated at runtime, which static analysis cannot know.
     */
    private static function fqcn(string $class): string
    {
        return self::NAMESPACE . '\\' . $class;
    }
}
