<?php

namespace Jane\Component\JsonSchema\Guesser\Validator;

use Jane\Component\JsonSchema\Generator\Naming;
use Jane\Component\JsonSchema\Guesser\Guess\NonObjectGuessInterface;
use Jane\Component\JsonSchema\Guesser\GuesserResolverTrait;
use Jane\Component\JsonSchema\Registry\Registry;
use Jane\Component\JsonSchemaRuntime\Reference;
use Symfony\Component\Validator\Constraints\NotNull;

/**
 * Guesses the constraints of a schema nested in another one (array items,
 * pattern and additional property values), so the parent validates it under
 * its own path.
 */
trait NestedSchemaGuessTrait
{
    use GuesserResolverTrait;
    use ObjectCheckTrait;

    private ValidatorInterface $chainValidator;

    private ?Naming $naming = null;

    private ?Registry $registry = null;

    /** @var array<string, true> references being guessed, a schema that nests itself stops there */
    private array $guessing = [];

    /**
     * @param object $parent the schema holding the nested one, its class is the one to resolve references to
     *
     * @return ValidatorGuess[]
     */
    private function guessNestedSchema(mixed $nested, object $parent, string $name): array
    {
        if ($nested instanceof Reference) {
            if (null === $this->naming || null === $this->registry || !isset($this->denormalizer)) {
                return [];
            }

            $uri = (string) $nested->getMergedUri();
            $classGuess = $this->registry->getClass($uri);

            // A model has a generated constraint of its own: reference it.
            if (null !== $classGuess && !$classGuess instanceof NonObjectGuessInterface) {
                return [new ReferenceGuess($this->naming->getConstraintName($classGuess->getName()), $uri)];
            }

            if (isset($this->guessing[$uri])) {
                return [];
            }

            $this->guessing[$uri] = true;

            try {
                return $this->guessNestedSchema($this->resolve($nested, \get_class($parent)), $parent, $name);
            } finally {
                unset($this->guessing[$uri]);
            }
        }

        if (!\is_object($nested) || !$this->checkObject($nested)) {
            return [];
        }

        $collector = new ValidatorGuessCollector();
        $this->chainValidator->guess($nested, $name, $collector);

        // Nullability of nested values is not handled here.
        return array_values(array_filter(
            $collector->getValidatorGuesses(),
            static fn (ValidatorGuess $guess): bool => NotNull::class !== $guess->getConstraintClass(),
        ));
    }
}
