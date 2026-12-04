<?php

namespace Jane\Component\JsonSchema\Guesser\JsonSchema;

use Jane\Component\JsonSchema\Guesser\ChainGuesserAwareInterface;
use Jane\Component\JsonSchema\Guesser\ChainGuesserAwareTrait;
use Jane\Component\JsonSchema\Guesser\ClassGuesserInterface;
use Jane\Component\JsonSchema\Guesser\GuesserInterface;
use Jane\Component\JsonSchema\JsonSchema\Model\JsonSchema;
use Jane\Component\JsonSchema\Registry\Registry;
use Jane\Component\JsonSchema\Tools\JsonPointer;

class DefinitionGuesser implements ChainGuesserAwareInterface, GuesserInterface, ClassGuesserInterface
{
    use ChainGuesserAwareTrait;

    /**
     * @param JsonSchema $object
     */
    public function guessClass($object, string $name, string $reference, Registry $registry): void
    {
        /**
         * @var string     $key
         * @var JsonSchema $definition
         */
        foreach (($object->definitions ?? null) ?? [] as $key => $definition) {
            $this->chainGuesser->guessClass($definition, $key, $reference . '/definitions/' . JsonPointer::escapeToken($key), $registry);
        }
        /**
         * @var string     $key
         * @var JsonSchema $definition
         */
        foreach (($object->dollarDefs ?? null) ?? [] as $key => $definition) {
            $this->chainGuesser->guessClass($definition, $key, $reference . '/$defs/' . JsonPointer::escapeToken($key), $registry);
        }
    }

    public function supportObject($object): bool
    {
        return ($object instanceof JsonSchema)
            && (
                (null !== ($object->definitions ?? null) && \count($object->definitions ?? null) > 0)
                || (null !== ($object->dollarDefs ?? null) && \count($object->dollarDefs ?? null) > 0)
            );
    }

    protected function getSchemaClass(): string
    {
        return JsonSchema::class;
    }
}
