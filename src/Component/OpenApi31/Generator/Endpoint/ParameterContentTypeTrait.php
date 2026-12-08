<?php

namespace Jane\Component\OpenApi31\Generator\Endpoint;

use Jane\Component\OpenApi31\JsonSchema\Model\Parameter;

trait ParameterContentTypeTrait
{
    /**
     * The media type of a parameter declaring a `content` instead of a schema, null otherwise.
     */
    private function getParameterContentType(Parameter $parameter): ?string
    {
        if (!is_iterable($parameter->content ?? null)) {
            return null;
        }

        foreach ($parameter->content as $contentType => $mediaType) {
            return (string) $contentType;
        }

        return null;
    }
}
