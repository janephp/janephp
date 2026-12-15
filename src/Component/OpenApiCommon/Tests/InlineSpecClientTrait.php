<?php

namespace Jane\Component\OpenApiCommon\Tests;

use Http\Discovery\Psr17FactoryDiscovery;
use Jane\Component\OpenApiCommon\Console\Command\GenerateCommand;
use Jane\Component\OpenApiCommon\Console\Loader\ConfigLoader;
use Jane\Component\OpenApiCommon\Console\Loader\OpenApiMatcher;
use Jane\Component\OpenApiCommon\Console\Loader\SchemaLoader;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use Symfony\Component\Console\Input\ArrayInput;
use Symfony\Component\Console\Output\BufferedOutput;
use Symfony\Component\Filesystem\Filesystem;

/**
 * Generates a client from an inline specification into its own namespace and
 * temporary directory, and records the requests it sends instead of sending
 * them.
 */
trait InlineSpecClientTrait
{
    /** @var list<RequestInterface> */
    private array $sentRequests = [];

    /** @var list<string> */
    private array $inlineSpecDirectories = [];

    /**
     * @param array<string, mixed> $spec
     *
     * @return string the directory of the generated client
     */
    private function generateClientFromSpec(array $spec, string $namespace): string
    {
        $directory = sys_get_temp_dir() . '/jane-inline-spec-' . bin2hex(random_bytes(8));
        $this->inlineSpecDirectories[] = $directory;
        (new Filesystem())->mkdir($directory . '/generated');

        file_put_contents($directory . '/spec.json', json_encode($spec, \JSON_THROW_ON_ERROR | \JSON_UNESCAPED_SLASHES));
        file_put_contents($directory . '/.jane-openapi', \sprintf(
            '<?php return [%s];',
            implode(', ', [
                "'openapi-file' => " . var_export($directory . '/spec.json', true),
                "'namespace' => " . var_export($namespace, true),
                "'directory' => " . var_export($directory . '/generated', true),
            ])
        ));

        $command = new GenerateCommand(new ConfigLoader(), new SchemaLoader(), new OpenApiMatcher());
        $output = new BufferedOutput();
        $exitCode = $command->execute(new ArrayInput(['--config-file' => $directory . '/.jane-openapi'], $command->getDefinition()), $output);
        self::assertSame(0, $exitCode, $output->fetch());

        $generated = $directory . '/generated';
        spl_autoload_register(static function (string $class) use ($namespace, $generated): void {
            if (!str_starts_with($class, $namespace . '\\')) {
                return;
            }

            $file = $generated . '/' . str_replace('\\', '/', substr($class, \strlen($namespace) + 1)) . '.php';

            if (is_file($file)) {
                require_once $file;
            }
        });

        return $generated;
    }

    private function recordingHttpClient(): ClientInterface
    {
        $sentRequests = &$this->sentRequests;

        return new class($sentRequests) implements ClientInterface {
            /** @var list<RequestInterface> */
            private array $sentRequests;

            /**
             * @param list<RequestInterface> $sentRequests
             */
            public function __construct(array &$sentRequests)
            {
                $this->sentRequests = &$sentRequests;
            }

            public function sendRequest(RequestInterface $request): ResponseInterface
            {
                $this->sentRequests[] = $request;

                return Psr17FactoryDiscovery::findResponseFactory()->createResponse(200);
            }
        };
    }

    private function removeInlineSpecDirectories(): void
    {
        (new Filesystem())->remove($this->inlineSpecDirectories);
        $this->inlineSpecDirectories = [];
    }
}
