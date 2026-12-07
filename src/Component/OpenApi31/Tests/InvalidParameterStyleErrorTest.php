<?php

namespace Jane\Component\OpenApi31\Tests;

use Jane\Component\OpenApiCommon\Console\Command\GenerateCommand;
use Jane\Component\OpenApiCommon\Console\Loader\ConfigLoader;
use Jane\Component\OpenApiCommon\Console\Loader\OpenApiMatcher;
use Jane\Component\OpenApiCommon\Console\Loader\SchemaLoader;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\ArrayInput;
use Symfony\Component\Console\Output\BufferedOutput;

/**
 * A parameter whose `style` its location does not allow fails the generation with every violation.
 */
class InvalidParameterStyleErrorTest extends TestCase
{
    protected const OPENAPI_VERSION = '3.1.0';

    public function testStyleNotAllowedForItsLocationFailsWithCleanError(): void
    {
        [$returnCode, $rendered] = $this->generate([
            '/things/{id}' => [
                'parameters' => [
                    ['name' => 'id', 'in' => 'path', 'required' => true, 'style' => 'form', 'schema' => ['type' => 'string']],
                ],
                'get' => [
                    'operationId' => 'getThing',
                    'parameters' => [
                        ['name' => 'filter', 'in' => 'query', 'style' => 'matrix', 'schema' => ['type' => 'string']],
                        ['name' => 'X-Ids', 'in' => 'header', 'style' => 'form', 'schema' => ['type' => 'array', 'items' => ['type' => 'string']]],
                        ['name' => 'session', 'in' => 'cookie', 'style' => 'simple', 'schema' => ['type' => 'string']],
                        ['name' => 'fine', 'in' => 'query', 'style' => 'deepObject', 'schema' => ['type' => 'object']],
                    ],
                    'responses' => ['204' => ['description' => 'No content']],
                ],
            ],
        ], [
            'Bad' => ['name' => 'bad', 'in' => 'query', 'style' => 'label', 'schema' => ['type' => 'string']],
        ]);

        $this->assertSame(Command::FAILURE, $returnCode, $rendered);
        $this->assertStringContainsString('/paths/~1things~1{id}/parameters/0/style', $rendered);
        $this->assertStringContainsString('/paths/~1things~1{id}/get/parameters/0/style', $rendered);
        $this->assertStringContainsString('/paths/~1things~1{id}/get/parameters/1/style', $rendered);
        $this->assertStringContainsString('/paths/~1things~1{id}/get/parameters/2/style', $rendered);
        $this->assertStringNotContainsString('/get/parameters/3/style', $rendered);
        $this->assertStringContainsString('/components/parameters/Bad/style', $rendered);
        $this->assertStringContainsString('Style "matrix" of the query parameter "filter"', $rendered);
    }

    public function testStylesAllowedForTheirLocationGenerate(): void
    {
        [$returnCode, $rendered] = $this->generate([
            '/things/{id}' => [
                'get' => [
                    'operationId' => 'getThing',
                    'parameters' => [
                        ['name' => 'id', 'in' => 'path', 'required' => true, 'style' => 'label', 'schema' => ['type' => 'string']],
                        ['name' => 'ids', 'in' => 'query', 'style' => 'pipeDelimited', 'schema' => ['type' => 'array', 'items' => ['type' => 'string']]],
                        ['name' => 'X-Ids', 'in' => 'header', 'style' => 'simple', 'schema' => ['type' => 'array', 'items' => ['type' => 'string']]],
                        ['name' => 'session', 'in' => 'cookie', 'style' => 'form', 'schema' => ['type' => 'string']],
                    ],
                    'responses' => ['204' => ['description' => 'No content']],
                ],
            ],
        ]);

        $this->assertSame(Command::SUCCESS, $returnCode, $rendered);
    }

    /**
     * @return array{int, string}
     */
    private function generate(array $paths, array $componentParameters = []): array
    {
        $directory = sys_get_temp_dir() . '/jane-invalid-parameter-style-' . bin2hex(random_bytes(8));
        mkdir($directory . '/generated', 0777, true);

        $document = [
            'openapi' => static::OPENAPI_VERSION,
            'info' => ['title' => 'Test', 'version' => '1.0.0'],
            'paths' => $paths,
        ];
        if ([] !== $componentParameters) {
            $document['components'] = ['parameters' => $componentParameters];
        }

        file_put_contents($directory . '/openapi.json', json_encode($document, \JSON_PRETTY_PRINT | \JSON_UNESCAPED_SLASHES));
        file_put_contents($directory . '/.jane-openapi', \sprintf(
            "<?php\n\nreturn [\n    'openapi-file' => %s,\n    'namespace' => %s,\n    'directory' => %s,\n];\n",
            var_export($directory . '/openapi.json', true),
            var_export(static::class . 'Generated', true),
            var_export($directory . '/generated', true)
        ));

        try {
            $command = new GenerateCommand(new ConfigLoader(), new SchemaLoader(), new OpenApiMatcher());
            $output = new BufferedOutput();
            $returnCode = $command->execute(new ArrayInput(['--config-file' => $directory . '/.jane-openapi'], $command->getDefinition()), $output);

            return [$returnCode, $output->fetch()];
        } finally {
            $this->removeDirectory($directory);
        }
    }

    private function removeDirectory(string $path): void
    {
        foreach (scandir($path) ?: [] as $entry) {
            if ('.' === $entry || '..' === $entry) {
                continue;
            }

            $entryPath = $path . '/' . $entry;
            is_dir($entryPath) ? $this->removeDirectory($entryPath) : unlink($entryPath);
        }

        rmdir($path);
    }
}
