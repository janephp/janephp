<?php

declare(strict_types=1);

namespace Jane\Component\OpenApi31\Guesser\OpenApiSchema;

use Jane\Component\JsonSchemaRuntime\Reference;
use Jane\Component\OpenApi31\JsonSchema\Model\Schema;
use Jane\Component\OpenApiCommon\Guesser\OpenApiSchema\AbstractXOfReferenceGuesser;

/**
 * OpenAPI 3.1 anyOf reference guesser (allOf-wrapped references included).
 */
class AnyOfReferenceGuesser extends AbstractXOfReferenceGuesser
{
    protected function getUnionName(): string
    {
        return 'anyOf';
    }

    /**
     * Also a union whose reference is not the first branch (`[{type: 'null'}, {$ref: ...}]`), and a union of typed
     * branches without any reference (`[{type: string}, {type: integer}]`).
     */
    public function supportObject($object): bool
    {
        if (parent::supportObject($object)) {
            return true;
        }

        $union = $this->getUnionElements($object) ?? [];
        if ([] === $union) {
            return false;
        }

        foreach ($union as $element) {
            if ($element instanceof Reference) {
                return true;
            }
        }

        foreach ($union as $element) {
            if (!$element instanceof Schema || null === ($element->type ?? null)) {
                return false;
            }
        }

        return true;
    }

    protected function supportsWrappedReferences(): bool
    {
        return true;
    }

    protected function hasUnionContent($schema): bool
    {
        return null !== ($schema->type ?? null)
            || (\is_array($schema->allOf ?? null) && [] !== ($schema->allOf ?? null))
            || (\is_array($schema->anyOf ?? null) && [] !== ($schema->anyOf ?? null));
    }

    protected function getUnionElements($object): ?array
    {
        return $object instanceof Schema && \is_array($object->anyOf ?? null) ? ($object->anyOf ?? null) : null;
    }
}
