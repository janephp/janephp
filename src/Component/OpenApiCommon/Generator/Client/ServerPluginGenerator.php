<?php

namespace Jane\Component\OpenApiCommon\Generator\Client;

use Jane\Component\OpenApiRuntime\Client\Plugin\ServerUrlHttpClient;
use PhpParser\Node;
use PhpParser\Node\Expr;
use PhpParser\Node\Name;
use PhpParser\Node\Stmt;

trait ServerPluginGenerator
{
    /**
     * @param object      $openApi
     * @param string|null $origin  where the document was loaded from, to resolve a relative server URL
     *
     * @return array{0: string|null} the absolute server URL, or null when there is none
     */
    abstract protected function discoverServer(mixed $openApi, ?string $origin = null): array;

    /**
     * @param object $openApi
     */
    protected function needsServerPlugins(mixed $openApi, ?string $origin = null): bool
    {
        [$baseUri] = $this->discoverServer($openApi, $origin);

        return !(empty($baseUri) || $baseUri === '/');
    }

    /**
     * Emits the registration of the server URL decorator: request URLs are
     * rewritten to the spec's server URL (scheme, host, port and base path).
     *
     * @param object $openApi
     */
    protected function getServerPluginsStatements(mixed $openApi, ?string $origin = null): array
    {
        [$baseUri] = $this->discoverServer($openApi, $origin);

        return [
            new Stmt\Expression(new Expr\Assign(
                new Expr\ArrayDimFetch(new Expr\Variable('plugins')),
                new Expr\New_(new Name\FullyQualified(ServerUrlHttpClient::class), [
                    new Node\Arg(new Node\Scalar\String_($baseUri)),
                ])
            )),
        ];
    }
}
