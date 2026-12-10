<?php

namespace Jane\Component\OpenApi31\Guesser\OpenApiSchema;

use Jane\Component\JsonSchema\Guesser\JsonSchema\DefinitionGuesser;
use Jane\Component\JsonSchema\Registry\Registry;

/**
 * Guesses the classes of the "$defs" nested in a schema (#/components/schemas/Foo/$defs/Bar).
 *
 * While the document is walked ({@see NestedDefinitionDeferralGuesser}), the nested definitions are only queued: the
 * component schemas are named first, a nested definition sharing the name of a component is the one renamed.
 */
class NestedDefinitionGuesser extends DefinitionGuesser
{
    /** @var list<array{object: mixed, reference: string, registry: Registry}>|null queued definitions, null when not deferring */
    private ?array $deferred = null;

    public function guessClass($object, string $name, string $reference, Registry $registry): void
    {
        if (null !== $this->deferred) {
            $this->deferred[] = ['object' => $object, 'reference' => $reference, 'registry' => $registry];

            return;
        }

        parent::guessClass($object, $name, $reference, $registry);
    }

    public function defer(): void
    {
        $this->deferred ??= [];
    }

    /**
     * Guess the queued definitions, and the definitions nested in them, then stop deferring.
     */
    public function flush(): void
    {
        while ([] !== ($queued = $this->deferred ?? [])) {
            $this->deferred = [];

            foreach ($queued as ['object' => $object, 'reference' => $reference, 'registry' => $registry]) {
                parent::guessClass($object, '', $reference, $registry);
            }
        }

        $this->deferred = null;
    }
}
