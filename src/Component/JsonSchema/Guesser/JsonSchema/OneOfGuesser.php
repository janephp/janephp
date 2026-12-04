<?php

namespace Jane\Component\JsonSchema\Guesser\JsonSchema;

use Jane\Component\JsonSchema\Guesser\ChainGuesserAwareInterface;
use Jane\Component\JsonSchema\Guesser\ChainGuesserAwareTrait;
use Jane\Component\JsonSchema\Guesser\ClassGuesserInterface;
use Jane\Component\JsonSchema\Guesser\Guess\MultipleType;
use Jane\Component\JsonSchema\Guesser\Guess\Type;
use Jane\Component\JsonSchema\Guesser\GuesserInterface;
use Jane\Component\JsonSchema\Guesser\TypeGuesserInterface;
use Jane\Component\JsonSchema\JsonSchema\Model\JsonSchema;
use Jane\Component\JsonSchema\Registry\Registry;
use Jane\Component\JsonSchemaRuntime\Reference;

class OneOfGuesser implements ChainGuesserAwareInterface, ClassGuesserInterface, TypeGuesserInterface, GuesserInterface
{
    use ChainGuesserAwareTrait;

    /**
     * Give each inline object branch its own model, named by position (`…OneOf0`, `…OneOf1`).
     */
    public function guessClass($object, string $name, string $reference, Registry $registry): void
    {
        foreach (($object->oneOf ?? null ?? []) as $oneOfKey => $oneOf) {
            // A branch in another document is only walked from here
            if ($oneOf instanceof Reference) {
                $this->chainGuesser->guessClass($oneOf, $name . 'OneOf' . $oneOfKey, $reference . '/oneOf/' . $oneOfKey, $registry);

                continue;
            }

            if (!$this->guessesBranchClasses() || 'object' !== ($oneOf->type ?? null)) {
                continue;
            }

            $this->chainGuesser->guessClass($oneOf, $name . 'OneOf' . $oneOfKey, $reference . '/oneOf/' . $oneOfKey, $registry);
        }
    }

    /**
     * Whether this guesser gives the inline object branches their model. A subclass whose
     * branch models come from another guesser turns it off.
     */
    protected function guessesBranchClasses(): bool
    {
        return true;
    }

    public function supportObject($object): bool
    {
        return ($object instanceof JsonSchema) && 'object' !== ($object->type ?? null) && \is_array($object->oneOf ?? null) && \count($object->oneOf ?? null) > 0;
    }

    public function guessType($object, string $name, string $reference, Registry $registry): Type
    {
        $type = new MultipleType($object);

        foreach (($object->oneOf ?? null ?? []) as $oneOfKey => $oneOf) {
            $type->addType($this->chainGuesser->guessType($oneOf, $name, $reference . '/oneOf/' . $oneOfKey, $registry));
        }

        return $type;
    }
}
