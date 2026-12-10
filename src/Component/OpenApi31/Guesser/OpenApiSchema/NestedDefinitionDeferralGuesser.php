<?php

namespace Jane\Component\OpenApi31\Guesser\OpenApiSchema;

use Jane\Component\JsonSchema\Guesser\ClassGuesserInterface;
use Jane\Component\JsonSchema\Guesser\GuesserInterface;
use Jane\Component\JsonSchema\Registry\Registry;
use Jane\Component\OpenApi31\JsonSchema\Model\OpenApi;

/**
 * Registered around {@see OpenApiGuesser}: before it, the nested "$defs" start being queued, after it they are
 * guessed (see {@see NestedDefinitionGuesser}).
 */
class NestedDefinitionDeferralGuesser implements GuesserInterface, ClassGuesserInterface
{
    public function __construct(
        private readonly NestedDefinitionGuesser $nestedDefinitionGuesser,
        private readonly bool $start,
    ) {
    }

    public function supportObject($object): bool
    {
        return $object instanceof OpenApi;
    }

    public function guessClass($object, string $name, string $reference, Registry $registry): void
    {
        if ($this->start) {
            $this->nestedDefinitionGuesser->defer();

            return;
        }

        $this->nestedDefinitionGuesser->flush();
    }
}
