<?php

namespace Jane\Component\OpenApiCommon\Guesser;

use Jane\Component\JsonSchema\Registry\Registry;
use Jane\Component\OpenApiCommon\Generator\Client\ServerUrlResolver;
use Jane\Component\OpenApiCommon\Guesser\Guess\OperationGuess;

/**
 * Reads the `servers` of an OpenAPI 3.x document, path item and operation.
 *
 * An operation (or path item) with its own server gets an absolute URI, which
 * the server URL decorator of the client sends as is.
 */
trait OperationServerTrait
{
    /** URL of the first server of the document being guessed */
    private ?string $documentServerUrl = null;

    /**
     * Resolves the first server of the document, reporting its problems as warnings.
     */
    private function guessDocumentServer(mixed $servers, string $reference, Registry $registry): void
    {
        $this->documentServerUrl = ServerUrlResolver::resolve(
            ServerUrlResolver::firstServer($servers),
            $registry->getSchema($reference)?->getOrigin(),
            null,
            $registry->addWarning(...)
        );
    }

    /**
     * The first server of the operation, else the first one of its path item.
     */
    private function guessOperationServer(OperationGuess $operationGuess, object $pathItem, object $operation, Registry $registry): void
    {
        $server = ServerUrlResolver::firstServer($operation->servers ?? null) ?? ServerUrlResolver::firstServer($pathItem->servers ?? null);

        if (null === $server) {
            return;
        }

        // A relative URL is relative to the document location; when that location
        // is not an http(s) URL, it is read relative to the server of the document.
        $fallback = null !== $this->documentServerUrl && ServerUrlResolver::isAbsolute($this->documentServerUrl) ? $this->documentServerUrl : null;

        $operationGuess->setServerUrl(ServerUrlResolver::resolve(
            $server,
            $registry->getSchema($operationGuess->getReference())?->getOrigin(),
            $fallback,
            $registry->addWarning(...)
        ));
    }
}
