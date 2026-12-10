<?php

namespace Jane\Component\OpenApi3\Generator\Client;

use Jane\Component\OpenApi3\JsonSchema\Model\OpenApi;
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
        $baseUri = ServerUrlResolver::resolve(ServerUrlResolver::firstServer($openApi->servers ?? null), $origin);

        return [null !== $baseUri && ServerUrlResolver::isAbsolute($baseUri) ? $baseUri : null];
    }
}
