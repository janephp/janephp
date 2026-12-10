<?php

namespace Jane\Component\OpenApi31\Generator\Client;

use Jane\Component\OpenApi31\JsonSchema\Model\OpenApi;
use Jane\Component\OpenApi31\JsonSchema\Model\Server;
use Jane\Component\OpenApiCommon\Generator\Client\ServerPluginGenerator as BaseServerPluginGenerator;
use Jane\Component\OpenApiCommon\Generator\Client\ServerUrlResolver;

trait ServerPluginGenerator
{
    use BaseServerPluginGenerator;

    /**
     * A relative server URL that cannot be resolved against the document location
     * gives no server URL: the endpoint URIs start with its path instead.
     *
     * @param OpenApi $openApi
     *
     * @return array{0: string|null}
     */
    protected function discoverServer($openApi, ?string $origin = null): array
    {
        $servers = ($openApi->servers ?? null);
        $server = $servers !== null && !empty($servers[0]) && $servers[0] instanceof Server ? $servers[0] : null;
        $baseUri = ServerUrlResolver::resolve($server, $origin);

        return [null !== $baseUri && ServerUrlResolver::isAbsolute($baseUri) ? $baseUri : null];
    }
}
