<?php

namespace Jane\Component\OpenApi2\Generator\Client;

use Jane\Component\OpenApi2\JsonSchema\Model\OpenApi;
use Jane\Component\OpenApiCommon\Generator\Client\ServerPluginGenerator as BaseServerPluginGenerator;

trait ServerPluginGenerator
{
    use BaseServerPluginGenerator;

    /**
     * @param OpenApi $openApi
     *
     * @return array{0: string|null}
     */
    protected function discoverServer($openApi, ?string $origin = null): array
    {
        if (null !== ($host = ($openApi->host ?? null))) {
            $hostScheme = null;

            // A host given with its scheme (`https://api.example.com`): the scheme is not part of the host.
            if (str_contains($host, '://')) {
                [$hostScheme, $host] = explode('://', $host, 2);
            }

            $schemes = array_values(array_map('strtolower', ($openApi->schemes ?? null) ?? []));

            // One scheme is used as is. Among several, https is preferred when listed, else the first one.
            $scheme = match (true) {
                1 === \count($schemes) => $schemes[0],
                \count($schemes) > 1 => \in_array('https', $schemes, true) ? 'https' : $schemes[0],
                null !== $hostScheme && '' !== $hostScheme => strtolower($hostScheme),
                default => 'https',
            };

            $baseUri = $scheme . '://' . trim($host, '/');

            if (null !== ($basePath = ($openApi->basePath ?? null))) {
                $baseUri .= '/' . trim($basePath, '/');
            }

            return [$baseUri];
        }

        return [null];
    }
}
