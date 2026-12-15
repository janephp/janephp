<?php

namespace Jane\Component\OpenApi3\Tests;

use Jane\Component\OpenApiCommon\Tests\InlineSpecClientTrait;
use PHPUnit\Framework\TestCase;

/**
 * A string request body is sent as is: it is never read as the path of a
 * local file, which would leak that file to the API server.
 */
class RequestBodyRuntimeTest extends TestCase
{
    use InlineSpecClientTrait;

    private const NAMESPACE = 'Jane\Component\OpenApi3\Tests\RequestBodyGenerated';

    protected function tearDown(): void
    {
        $this->removeInlineSpecDirectories();
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function stringBodyProvider(): iterable
    {
        yield 'path of an existing file' => [__FILE__];
        yield 'zero' => ['0'];
    }

    /**
     * @dataProvider stringBodyProvider
     */
    public function testStringBodyIsSentAsIs(string $body): void
    {
        $this->createClient()->upload($body);

        self::assertCount(1, $this->sentRequests);
        self::assertSame($body, (string) $this->sentRequests[0]->getBody());
    }

    public function testResourceBodyIsStreamed(): void
    {
        $resource = fopen(__FILE__, 'r');
        self::assertIsResource($resource);

        $this->createClient()->upload($resource);

        self::assertCount(1, $this->sentRequests);
        self::assertSame(file_get_contents(__FILE__), (string) $this->sentRequests[0]->getBody());

        $this->sentRequests[0]->getBody()->close();
    }

    private function createClient(): object
    {
        $namespace = self::NAMESPACE . '\Client' . bin2hex(random_bytes(4));
        $this->generateClientFromSpec([
            'openapi' => '3.0.3',
            'info' => ['title' => 'Request body', 'version' => '1.0.0'],
            'servers' => [['url' => 'https://api.example.com/v1']],
            'paths' => [
                '/upload' => ['post' => [
                    'operationId' => 'upload',
                    'requestBody' => [
                        'required' => true,
                        'content' => ['application/octet-stream' => ['schema' => ['type' => 'string', 'format' => 'binary']]],
                    ],
                    'responses' => ['204' => ['description' => 'Uploaded']],
                ]],
            ],
        ], $namespace);

        $clientClass = $namespace . '\Client';

        return $clientClass::create($this->recordingHttpClient());
    }
}
