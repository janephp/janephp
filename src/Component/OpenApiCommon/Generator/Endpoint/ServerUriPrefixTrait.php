<?php

namespace Jane\Component\OpenApiCommon\Generator\Endpoint;

use Jane\Component\JsonSchema\Generator\Context\Context;
use Jane\Component\OpenApiCommon\Generator\Client\ServerUrlResolver;
use Jane\Component\OpenApiCommon\Guesser\Guess\OperationGuess;

trait ServerUriPrefixTrait
{
    /**
     * What the URI of an OpenAPI 3.x endpoint starts with:
     * - the URL of the operation (or path item) server, absolute when it could be resolved;
     * - else the path of a relative document server that could not be made absolute
     *   (a document loaded from a file): the HTTP client `base_uri` gives the host;
     * - else nothing, the server URL decorator of the client adds the document server URL.
     */
    private function serverUriPrefix(OperationGuess $operation, ?Context $context): string
    {
        $serverUrl = $operation->getServerUrl();

        if (null === $serverUrl) {
            if (null === $context) {
                return '';
            }

            $schema = $context->getCurrentSchema();
            $serverUrl = ServerUrlResolver::resolve(ServerUrlResolver::firstServer($schema->getParsed()->servers ?? null), $schema->getOrigin());

            if (null === $serverUrl || ServerUrlResolver::isAbsolute($serverUrl)) {
                return '';
            }
        }

        return rtrim($serverUrl, '/');
    }
}
