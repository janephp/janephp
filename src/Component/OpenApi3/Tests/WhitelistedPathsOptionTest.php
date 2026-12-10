<?php

namespace Jane\Component\OpenApi3\Tests;

use Jane\Component\OpenApiCommon\Tests\InlineSpecGenerationTrait;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Console\Command\Command;

/**
 * How `whitelisted-paths` selects the operations, and keeps what they need.
 */
class WhitelistedPathsOptionTest extends TestCase
{
    use InlineSpecGenerationTrait;

    private const NAMESPACE = 'Jane\Component\OpenApi3\Tests\WhitelistedPathsOptionGenerated';

    protected function tearDown(): void
    {
        $this->removeInlineSpecDirectories();
    }

    public function testEnumsOfAWhitelistedOperationAreGeneratedAsObjects(): void
    {
        [$exitCode, $output] = $this->generateFromSpec($this->spec(), self::NAMESPACE . '\Enums', [
            'whitelisted-paths' => [['^/pets$', 'GET']],
            'enums-as-objects' => true,
        ]);

        self::assertSame(Command::SUCCESS, $exitCode, $output);
        $generated = $this->generatedDirectory();
        self::assertFileExists($generated . '/Model/Pet.php');
        self::assertFileExists($generated . '/Model/PetStatus.php');
        self::assertStringContainsString('PetStatus $status', (string) file_get_contents($generated . '/Model/Pet.php'));
        // the enum of the operation that is not whitelisted is still pruned
        self::assertFileDoesNotExist($generated . '/Model/OwnerRole.php');
        self::assertFileDoesNotExist($generated . '/Model/Owner.php');
    }

    public function testTheMethodsOfEveryMatchingEntryAreGenerated(): void
    {
        [$exitCode, $output] = $this->generateFromSpec($this->spec(), self::NAMESPACE . '\Merged', [
            // two entries for one path, with lowercase methods
            'whitelisted-paths' => [['^/pets$', 'get'], ['^/pets$', ['post']]],
        ]);

        self::assertSame(Command::SUCCESS, $exitCode, $output);
        self::assertFileExists($this->generatedDirectory() . '/Endpoint/ListPets.php');
        self::assertFileExists($this->generatedDirectory() . '/Endpoint/CreatePet.php');
        self::assertFileDoesNotExist($this->generatedDirectory() . '/Endpoint/ListOwners.php');
    }

    public function testAnInvalidPathRegexIsRejected(): void
    {
        [$exitCode, $output] = $this->generateFromSpec($this->spec(), self::NAMESPACE . '\Invalid', [
            'whitelisted-paths' => ['^/pets($'],
        ]);

        self::assertSame(Command::FAILURE, $exitCode);
        self::assertStringContainsString('whitelisted-paths[0]: "^/pets($" is not a valid path regex: Compilation failed: missing closing parenthesis', $output);
    }

    private function generatedDirectory(): string
    {
        return end($this->inlineSpecDirectories) . '/generated';
    }

    /**
     * @return array<string, mixed>
     */
    private function spec(): array
    {
        $json = static fn (string $schema): array => ['application/json' => ['schema' => ['$ref' => '#/components/schemas/' . $schema]]];

        return [
            'openapi' => '3.0.3',
            'info' => ['title' => 'Whitelisted paths', 'version' => '1.0.0'],
            'paths' => [
                '/pets' => [
                    'get' => ['operationId' => 'listPets', 'responses' => ['200' => ['description' => 'ok', 'content' => $json('Pet')]]],
                    'post' => ['operationId' => 'createPet', 'requestBody' => ['content' => $json('Pet')], 'responses' => ['201' => ['description' => 'ok']]],
                ],
                '/owners' => [
                    'get' => ['operationId' => 'listOwners', 'responses' => ['200' => ['description' => 'ok', 'content' => $json('Owner')]]],
                ],
            ],
            'components' => [
                'schemas' => [
                    'Pet' => ['type' => 'object', 'properties' => [
                        'name' => ['type' => 'string'],
                        'status' => ['type' => 'string', 'enum' => ['available', 'sold']],
                    ]],
                    'Owner' => ['type' => 'object', 'properties' => [
                        'role' => ['type' => 'string', 'enum' => ['admin', 'user']],
                    ]],
                ],
            ],
        ];
    }
}
