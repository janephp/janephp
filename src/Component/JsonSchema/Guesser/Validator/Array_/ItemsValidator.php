<?php

namespace Jane\Component\JsonSchema\Guesser\Validator\Array_;

use Jane\Component\JsonSchema\Generator\Naming;
use Jane\Component\JsonSchema\Guesser\Guess\ClassGuess;
use Jane\Component\JsonSchema\Guesser\Guess\Property;
use Jane\Component\JsonSchema\Guesser\Validator\NestedSchemaGuessTrait;
use Jane\Component\JsonSchema\Guesser\Validator\ValidatorGuess;
use Jane\Component\JsonSchema\Guesser\Validator\ValidatorInterface;
use Jane\Component\JsonSchema\Registry\Registry;
use Jane\Component\JsonSchemaRuntime\Reference;
use Symfony\Component\Serializer\Normalizer\DenormalizerInterface;
use Symfony\Component\Validator\Constraints\All;

class ItemsValidator implements ValidatorInterface
{
    use NestedSchemaGuessTrait;

    /**
     * Without the denormalizer, naming and registry, items that are a reference are not validated.
     */
    public function __construct(
        ValidatorInterface $chainValidator,
        ?DenormalizerInterface $denormalizer = null,
        ?Naming $naming = null,
        ?Registry $registry = null,
    ) {
        $this->chainValidator = $chainValidator;
        if (null !== $denormalizer) {
            $this->denormalizer = $denormalizer;
        }
        $this->naming = $naming;
        $this->registry = $registry;
    }

    public function supports($object): bool
    {
        if (!$this->checkObject($object)) {
            return false;
        }

        $type = ($object->type ?? null);
        $isArray = \is_array($type) ? \in_array('array', $type) : 'array' === $type;
        $items = $object->items ?? null;

        return $isArray && ($items instanceof Reference || (\is_object($items) && $this->checkObject($items)));
    }

    /**
     * @param ClassGuess|Property $guess
     */
    public function guess($object, string $name, $guess): void
    {
        $constraints = $this->guessNestedSchema($object->items ?? null, $object, $name);

        if (\count($constraints) > 0) {
            $guess->addValidatorGuess(new ValidatorGuess(All::class, [
                'constraints' => $constraints,
            ]));
        }
    }
}
