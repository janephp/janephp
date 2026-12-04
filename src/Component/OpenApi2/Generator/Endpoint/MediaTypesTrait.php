<?php

namespace Jane\Component\OpenApi2\Generator\Endpoint;

use Jane\Component\OpenApi2\JsonSchema\Model\OpenApi;
use Jane\Component\OpenApiCommon\Generator\ContentType;
use Jane\Component\OpenApiCommon\Generator\RequestBodyContent\JsonBodyContentGenerator;
use Jane\Component\OpenApiCommon\Guesser\Guess\OperationGuess;

/**
 * The media types an OpenAPI 2 operation consumes and produces: the operation's
 * own list overrides the global one of the document, as the specification says.
 */
trait MediaTypesTrait
{
    /**
     * @return string[] the media types, lowercase and without parameters
     */
    private function effectiveConsumes(?OpenApi $openApi, OperationGuess $operation): array
    {
        return $this->effectiveMediaTypes($operation->getOperation()->consumes ?? null, $openApi?->consumes ?? null);
    }

    /**
     * @return string[] the media types, lowercase and without parameters
     */
    private function effectiveProduces(?OpenApi $openApi, OperationGuess $operation): array
    {
        return $this->effectiveMediaTypes($operation->getOperation()->produces ?? null, $openApi?->produces ?? null);
    }

    private function isJsonMediaType(string $mediaType): bool
    {
        return \in_array($mediaType, JsonBodyContentGenerator::JSON_TYPES, true) || str_ends_with($mediaType, '+json');
    }

    /**
     * @param string[] $mediaTypes
     */
    private function firstJsonMediaType(array $mediaTypes): ?string
    {
        foreach ($mediaTypes as $mediaType) {
            if ($this->isJsonMediaType($mediaType)) {
                return $mediaType;
            }
        }

        return null;
    }

    /**
     * @return string[]
     */
    private function effectiveMediaTypes(?array $operationMediaTypes, ?array $globalMediaTypes): array
    {
        $mediaTypes = $operationMediaTypes ?? $globalMediaTypes ?? [];

        return array_values(array_unique(array_map(
            static fn (string $mediaType): string => strtolower(ContentType::withoutParameters($mediaType)),
            array_filter($mediaTypes, '\is_string')
        )));
    }
}
