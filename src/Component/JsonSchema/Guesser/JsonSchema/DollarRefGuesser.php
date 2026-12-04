<?php

namespace Jane\Component\JsonSchema\Guesser\JsonSchema;

use Jane\Component\JsonSchema\Guesser\Guess\Type;
use Jane\Component\JsonSchema\Guesser\ReferenceGuesser;
use Jane\Component\JsonSchema\Registry\Registry;
use Jane\Component\JsonSchemaRuntime\Reference;

/**
 * A "$ref" with sibling keywords (a "type", a "description" next to it) is not parsed as a Reference: the
 * reference still gives the schema its type. A schema composing its own properties or allOf keeps its inline handling.
 */
class DollarRefGuesser extends ReferenceGuesser
{
    public function supportObject($object): bool
    {
        $schemaClass = $this->getSchemaClass();

        return $object instanceof $schemaClass
            && \is_string($object->dollarRef ?? null)
            && null === ($object->properties ?? null)
            && null === ($object->allOf ?? null);
    }

    public function guessClass($object, string $name, string $reference, Registry $registry): void
    {
        parent::guessClass($this->toReference($object, $reference), $name, $reference, $registry);
    }

    public function guessType($object, string $name, string $reference, Registry $registry): Type
    {
        return parent::guessType($this->toReference($object, $reference), $name, $reference, $registry);
    }

    private function toReference($object, string $reference): Reference
    {
        [$origin] = explode('#', $reference, 2);

        return new Reference($object->dollarRef, $origin);
    }
}
