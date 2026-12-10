<?php

namespace Jane\Component\OpenApi31\Tests;

use Jane\Component\OpenApiCommon\Tests\GeneratedFixtureClientTrait;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpClient\MockHttpClient;
use Symfony\Component\HttpClient\Response\MockResponse;

/**
 * A request body typed with a discriminated schema accepts its children (allOf): a child is sent with its own
 * properties, the parent as the parent, and the response is dispatched to the child its discriminator names.
 */
class DiscriminatorRequestBodyRuntimeTest extends TestCase
{
    use GeneratedFixtureClientTrait;

    private const NAMESPACE = 'Jane\Component\OpenApi31\Tests\DiscriminatorRequestBodyRuntime';

    /** @var list<array{body: string, contentType: ?string}> */
    private array $requests = [];

    public static function setUpBeforeClass(): void
    {
        self::generateFixtureClient(__DIR__ . '/fixtures/discriminator-request-body', self::NAMESPACE);
    }

    public static function tearDownAfterClass(): void
    {
        self::removeGeneratedFixtureClients();
    }

    public function testAChildBodySendsItsOwnProperties(): void
    {
        $cat = new (self::fqcn('Model\Cat'))();
        $cat->name = 'Tom';
        $cat->petType = 'cat';
        $cat->huntingSkill = 'lazy';

        $this->createClient('{"name":"Tom","petType":"cat"}')->postPet($cat);

        self::assertSame(['name' => 'Tom', 'petType' => 'cat', 'huntingSkill' => 'lazy'], json_decode($this->requests[0]['body'], true));
        self::assertSame('application/json', $this->requests[0]['contentType']);
    }

    public function testAParentBodyIsSentAsTheParent(): void
    {
        $this->createClient('{"name":"Tom","petType":"cat"}')->postPet(self::pet());

        self::assertSame(['name' => 'Tom', 'petType' => 'cat'], json_decode($this->requests[0]['body'], true));
        self::assertSame('application/json', $this->requests[0]['contentType']);
    }

    public function testTheResponseIsDispatchedToTheChild(): void
    {
        $cat = $this->createClient('{"name":"Tom","petType":"cat","huntingSkill":"lazy"}')->postPet(self::pet());

        self::assertInstanceOf(self::fqcn('Model\Cat'), $cat);
        self::assertSame('lazy', $cat->huntingSkill);

        $dog = $this->createClient('{"name":"Rex","petType":"dog","packSize":3}')->postPet(self::pet());

        self::assertInstanceOf(self::fqcn('Model\Dog'), $dog);
        self::assertSame(3, $dog->packSize);
    }

    private static function pet(): object
    {
        $pet = new (self::fqcn('Model\Pet'))();
        $pet->name = 'Tom';
        $pet->petType = 'cat';

        return $pet;
    }

    private function createClient(string $response): object
    {
        $httpClient = new MockHttpClient(function (string $method, string $url, array $options) use ($response): MockResponse {
            $contentType = null;

            foreach ($options['headers'] ?? [] as $header) {
                if (str_starts_with(strtolower($header), 'content-type:')) {
                    $contentType = trim(substr($header, \strlen('content-type:')));
                }
            }

            $this->requests[] = ['body' => (string) ($options['body'] ?? ''), 'contentType' => $contentType];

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
