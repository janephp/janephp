<?php

namespace Jane\Component\OpenApiCommon\Tests;

use Jane\Component\OpenApiCommon\Console\Command\GenerateCommand;
use Jane\Component\OpenApiCommon\Console\Loader\ConfigLoader;
use Jane\Component\OpenApiCommon\Console\Loader\OpenApiMatcher;
use Jane\Component\OpenApiCommon\Console\Loader\SchemaLoader;
use Symfony\Component\Console\Input\ArrayInput;
use Symfony\Component\Console\Output\BufferedOutput;
use Symfony\Component\HttpClient\MockHttpClient;
use Symfony\Component\HttpClient\Response\MockResponse;

/**
 * Generates a client from a specification written in the test, into a
 * temporary directory and its own namespace, and autoloads it.
 */
trait InlineSpecGenerationTrait
{
    /** @var list<string> */
    private array $inlineSpecDirectories = [];

    /** @var list<array{method: string, url: string, options: array<string, mixed>}> */
    private array $sentRequests = [];

    /**
     * @param array<string, mixed> $spec    the document, encoded as JSON
     * @param array<string, mixed> $options overrides of the generation configuration
     *
     * @return array{0: int, 1: string} the exit code, and the console output with its whitespace collapsed
     */
    private function generateFromSpec(array $spec, string $namespace, array $options = []): array
    {
        $directory = sys_get_temp_dir() . \DIRECTORY_SEPARATOR . 'jane-inline-spec-' . bin2hex(random_bytes(6));
        $generatedDirectory = $directory . \DIRECTORY_SEPARATOR . 'generated';
        mkdir($generatedDirectory, 0777, true);
        $this->inlineSpecDirectories[] = $directory;

        $specFile = $directory . \DIRECTORY_SEPARATOR . 'openapi.json';
        file_put_contents($specFile, json_encode($spec, \JSON_PRETTY_PRINT | \JSON_UNESCAPED_SLASHES));

        $configFile = $directory . \DIRECTORY_SEPARATOR . '.jane-openapi';
        file_put_contents($configFile, '<?php return ' . var_export(array_merge([
            'openapi-file' => $specFile,
            'namespace' => $namespace,
            'directory' => $generatedDirectory,
        ], $options), true) . ';');

        spl_autoload_register(static function (string $class) use ($namespace, $generatedDirectory): void {
            if (!str_starts_with($class, $namespace . '\\')) {
                return;
            }

            $file = $generatedDirectory . \DIRECTORY_SEPARATOR . str_replace('\\', \DIRECTORY_SEPARATOR, substr($class, \strlen($namespace) + 1)) . '.php';
            if (is_file($file)) {
                require_once $file;
            }
        });

        $command = new GenerateCommand(new ConfigLoader(), new SchemaLoader(), new OpenApiMatcher());
        $output = new BufferedOutput();
        $exitCode = $command->execute(new ArrayInput(['--config-file' => $configFile], $command->getDefinition()), $output);

        return [$exitCode, (string) preg_replace('/\s+/', ' ', $output->fetch())];
    }

    /**
     * The name of a generated class, as a string static analysis does not resolve.
     */
    private static function generatedClass(string $namespace, string $class): string
    {
        return $namespace . '\\' . $class;
    }

    /**
     * An HTTP client answering 200 to every request, recording them in $sentRequests.
     */
    private function recordingHttpClient(?string $baseUri = null): MockHttpClient
    {
        return new MockHttpClient(function (string $method, string $url, array $options): MockResponse {
            $this->sentRequests[] = ['method' => $method, 'url' => $url, 'options' => $options];

            return new MockResponse('{}', ['http_code' => 200, 'response_headers' => ['Content-Type' => 'application/json']]);
        }, $baseUri);
    }

    /**
     * The value of a header of the last request, null when it was not sent.
     */
    private function lastRequestHeader(string $name): ?string
    {
        $request = end($this->sentRequests);
        if (false === $request) {
            return null;
        }

        foreach ($request['options']['headers'] ?? [] as $header) {
            if (\is_string($header) && 0 === stripos($header, $name . ':')) {
                return trim(substr($header, \strlen($name) + 1));
            }
        }

        return null;
    }

    private function removeInlineSpecDirectories(): void
    {
        foreach ($this->inlineSpecDirectories as $directory) {
            self::removeInlineSpecDirectory($directory);
        }

        $this->inlineSpecDirectories = [];
        $this->sentRequests = [];
    }

    private static function removeInlineSpecDirectory(string $path): void
    {
        if (!is_dir($path)) {
            return;
        }

        foreach (scandir($path) ?: [] as $entry) {
            if ('.' === $entry || '..' === $entry) {
                continue;
            }

            $entryPath = $path . \DIRECTORY_SEPARATOR . $entry;
            is_dir($entryPath) ? self::removeInlineSpecDirectory($entryPath) : unlink($entryPath);
        }

        rmdir($path);
    }
}
