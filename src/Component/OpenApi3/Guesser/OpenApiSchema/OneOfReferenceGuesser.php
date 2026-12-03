<?php

declare(strict_types=1);

namespace Jane\Component\OpenApi3\Guesser\OpenApiSchema;

use Jane\Component\OpenApi3\JsonSchema\Model\Schema;
use Jane\Component\OpenApiCommon\Guesser\OpenApiSchema\AbstractXOfReferenceGuesser;

/**
 * OpenAPI 3.0 oneOf guesser giving each inline object branch its own model.
 *
 * It only supports unions with an inline object branch: the types of other oneOf unions stay
 * with OneOfGuesser.
 */
class OneOfReferenceGuesser extends AbstractXOfReferenceGuesser
{
    protected function getUnionName(): string
    {
        return 'oneOf';
    }

    protected function guessesElementClasses(): bool
    {
        return false;
    }

    public function supportObject($object): bool
    {
        $union = $this->getUnionElements($object);

        return null !== $union && $this->hasInlineObjectBranch($union);
    }

    protected function getUnionElements($object): ?array
    {
        return $object instanceof Schema && \is_array($object->oneOf ?? null) ? ($object->oneOf ?? null) : null;
    }
}
