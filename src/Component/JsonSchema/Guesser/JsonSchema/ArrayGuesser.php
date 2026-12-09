<?php

namespace Jane\Component\JsonSchema\Guesser\JsonSchema;

use Jane\Component\JsonSchema\Guesser\ChainGuesserAwareInterface;
use Jane\Component\JsonSchema\Guesser\ChainGuesserAwareTrait;
use Jane\Component\JsonSchema\Guesser\ClassGuesserInterface;
use Jane\Component\JsonSchema\Guesser\Guess\ArrayType;
use Jane\Component\JsonSchema\Guesser\Guess\TupleType;
use Jane\Component\JsonSchema\Guesser\Guess\Type;
use Jane\Component\JsonSchema\Guesser\GuesserInterface;
use Jane\Component\JsonSchema\Guesser\TypeGuesserInterface;
use Jane\Component\JsonSchema\JsonSchema\Model\JsonSchema;
use Jane\Component\JsonSchema\Registry\Registry;
use Jane\Component\JsonSchema\Registry\Schema;

class ArrayGuesser implements GuesserInterface, TypeGuesserInterface, ChainGuesserAwareInterface, ClassGuesserInterface
{
    use ChainGuesserAwareTrait;

    /**
     * Upper bound on how deeply the same schema reference may be re-entered
     * while guessing its item types. Acts as a recursion guard against
     * self-referential arrays that would otherwise never terminate.
     */
    private const MAX_REF_GUESS_LEVEL = 20;

    /** @var array<string, int> */
    protected array $refGuessLevel = [];

    /**
     * Guess the class of array items.
     *
     * In this base guesser the check targets {@see Schema::class} (the schema
     * container), which array items never are, so the call is effectively
     * inert for the plain JsonSchema component; the OpenAPI guesser
     * (OpenApiCommon\Guesser\OpenApiSchema\ArrayGuesser) overrides
     * getSchemaClass() through SchemaClassTrait to guess its item models.
     */
    public function guessClass($object, string $name, string $reference, Registry $registry): void
    {
        if (is_a($object->items ?? null, $this->getSchemaClass())) {
            $this->chainGuesser->guessClass($object->items ?? null, $name . 'Item', $reference . '/items', $registry);
        }
    }

    public function supportObject($object): bool
    {
        return ($object instanceof JsonSchema) && ('array' === ($object->type ?? null) || (null === ($object->type ?? null) && \is_array($object->prefixItems ?? null) && [] !== $object->prefixItems));
    }

    public function guessType($object, string $name, string $reference, Registry $registry): Type
    {
        $this->refGuessLevel[$reference] = ($this->refGuessLevel[$reference] ?? 0) + 1;

        if ($this->refGuessLevel[$reference] > self::MAX_REF_GUESS_LEVEL) {
            return new ArrayType($object, new Type($object, 'mixed'));
        }

        $items = ($object->items ?? null);
        $prefixItems = $object->prefixItems ?? null;

        if (\is_array($prefixItems) && [] !== $prefixItems) {
            // JSON Schema 2020-12: `items` types the items after the positional ones.
            return $this->guessTupleType($object, $prefixItems, 'prefixItems', $items, 'items', $name, $reference, $registry);
        }

        if (\is_array($items) && [] !== $items) {
            // Up to 2019-09: `additionalItems` types the items after the positional ones.
            return $this->guessTupleType($object, $items, 'items', $object->additionalItems ?? null, 'additionalItems', $name, $reference, $registry);
        }

        if (null === $items || \is_array($items) || \is_bool($items)) {
            return new ArrayType($object, new Type($object, 'mixed'));
        }

        return new ArrayType($object, $this->chainGuesser->guessType($items, $name . 'Item', $reference . '/items', $registry));
    }

    /**
     * @param array<int, mixed> $positionalItems
     */
    private function guessTupleType(object $object, array $positionalItems, string $positionalKeyword, mixed $restItems, string $restKeyword, string $name, string $reference, Registry $registry): TupleType
    {
        $positionalTypes = [];
        foreach (array_values($positionalItems) as $position => $item) {
            $positionalTypes[] = $this->chainGuesser->guessType($item, $name . 'Item' . $position, $reference . '/' . $positionalKeyword . '/' . $position, $registry);
        }

        $restType = match (true) {
            false === $restItems => null,
            null === $restItems || true === $restItems => new Type($object, 'mixed'),
            default => $this->chainGuesser->guessType($restItems, $name . ('items' === $restKeyword ? 'Item' : 'AdditionalItems'), $reference . '/' . $restKeyword, $registry),
        };

        return new TupleType($object, $positionalTypes, $restType, (int) ($object->minItems ?? 0));
    }

    protected function getSchemaClass(): string
    {
        return Schema::class;
    }
}
