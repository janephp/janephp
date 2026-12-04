<?php

namespace Jane\Component\OpenApi2\Tests;

use Jane\Component\OpenApiCommon\Tests\GeneratedFixtureClientTrait;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpClient\MockHttpClient;
use Symfony\Component\HttpClient\Response\MockResponse;

/**
 * A Swagger 2 body or formData parameter given as a reference ("$ref": "#/parameters/…"), and an
 * inline body next to the parameters of the path item, are sent with the request.
 */
class ParameterReferenceBodyRuntimeTest extends TestCase
{
    use GeneratedFixtureClientTrait;

    private const BODY_NAMESPACE = 'Jane\Component\OpenApi2\Tests\ParameterReferenceBodyRuntime\Body';
    private const FORM_NAMESPACE = 'Jane\Component\OpenApi2\Tests\ParameterReferenceBodyRuntime\Form';
    private const PATH_ITEM_NAMESPACE = 'Jane\Component\OpenApi2\Tests\ParameterReferenceBodyRuntime\PathItem';

    /** @var list<array{method: string, url: string, body: string}> */
    private array $requests = [];

    public static function setUpBeforeClass(): void
    {
        self::generateFixtureClient(__DIR__ . '/fixtures/body-parameter-reference', self::BODY_NAMESPACE);
        self::generateFixtureClient(__DIR__ . '/fixtures/form-data-parameter-reference', self::FORM_NAMESPACE);
        self::generateFixtureClient(__DIR__ . '/fixtures/path-item-parameters-inline-body', self::PATH_ITEM_NAMESPACE);
    }

    public static function tearDownAfterClass(): void
    {
        self::removeGeneratedFixtureClients();
    }

    public function testBodyParameterGivenAsAReferenceIsSent(): void
    {
        $client = $this->createClient(self::BODY_NAMESPACE);

        $pet = self::createModel(self::BODY_NAMESPACE . '\Model\Pet');
        $pet->name = 'Rex';
        $client->createPet($pet);

        $pets = self::createModel(self::BODY_NAMESPACE . '\Model\InlinePetsBody');
        $pets->names = ['Rex', 'Médor'];
        $client->replacePets($pets);

        self::assertSame('POST', $this->requests[0]['method']);
        self::assertSame(['name' => 'Rex'], json_decode($this->requests[0]['body'], true));
        self::assertSame('PUT', $this->requests[1]['method']);
        self::assertSame(['names' => ['Rex', 'Médor']], json_decode($this->requests[1]['body'], true));
    }

    public function testFormDataParameterGivenAsAReferenceIsSent(): void
    {
        $client = $this->createClient(self::FORM_NAMESPACE);

        $client->createPet(['name' => 'Rex', 'age' => 3]);

        self::assertSame('https://api.example.com/pets', $this->requests[0]['url']);
        parse_str($this->requests[0]['body'], $form);
        self::assertSame(['name' => 'Rex', 'age' => '3'], $form);

        // a file parameter given as a reference makes the body multipart
        $photo = fopen('php://memory', 'r+');
        fwrite($photo, 'PHOTO-BYTES');
        rewind($photo);
        $client->uploadPhoto(['photo' => $photo]);

        self::assertSame('https://api.example.com/pets/photo', $this->requests[1]['url']);
        self::assertStringContainsString('name="photo"', $this->requests[1]['body']);
        self::assertStringContainsString('PHOTO-BYTES', $this->requests[1]['body']);
    }

    public function testInlineBodyNextToThePathItemParametersIsSent(): void
    {
        $client = $this->createClient(self::PATH_ITEM_NAMESPACE);

        $pet = self::createModel(self::PATH_ITEM_NAMESPACE . '\Model\OwnersOwnerIdPetsPostBody');
        $pet->name = 'Rex';
        $client->createPet(42, $pet);

        self::assertSame('https://api.example.com/owners/42/pets', $this->requests[0]['url']);
        self::assertSame(['name' => 'Rex'], json_decode($this->requests[0]['body'], true));
    }

    private static function createModel(string $class): object
    {
        return new $class();
    }

    private function createClient(string $namespace): object
    {
        $httpClient = new MockHttpClient(function (string $method, string $url, array $options): MockResponse {
            $body = $options['body'] ?? '';
            if (\is_callable($body)) {
                $chunks = '';
                while ('' !== ($chunk = $body(8192))) {
                    $chunks .= $chunk;
                }
                $body = $chunks;
            }

            $this->requests[] = ['method' => $method, 'url' => $url, 'body' => (string) $body];

            // the status codes the fixtures declare
            return new MockResponse('', ['http_code' => 'PUT' === $method ? 204 : 201]);
        }, 'https://api.example.com');

        return ($namespace . '\Client')::create($httpClient);
    }
}
