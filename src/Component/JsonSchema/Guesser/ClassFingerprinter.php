<?php

namespace Jane\Component\JsonSchema\Guesser;

use Jane\Component\JsonSchema\Guesser\Guess\ClassGuess;
use Jane\Component\JsonSchema\Guesser\Guess\EnumGuess;
use Jane\Component\JsonSchema\Registry\Registry;
use Jane\Component\JsonSchemaRuntime\Reference;

/**
 * Tells whether two guessed classes describe the same model.
 *
 * A schema reached through two paths (the same inline object under two
 * content types, an allOf around a single $ref, an inline const equal to a
 * component) is guessed twice under the same class name. Both generate the
 * same class, so they keep sharing that name, while classes describing
 * different models get a name of their own (see Schema::deduplicateClassNames()).
 *
 * The fingerprint of an object class is its guessed properties (name, flags
 * and schema) and its additional or pattern properties; the one of an enum is
 * its backing type, values and case names.
 */
final class ClassFingerprinter
{
    private const MAX_DEPTH = 32;

    public function __construct(
        private readonly PropertiesGuesserInterface $propertiesGuesser,
        private readonly Registry $registry,
        private readonly string $rootName,
    ) {
    }

    public function __invoke(ClassGuess $class): string
    {
        if ($class instanceof EnumGuess) {
            return serialize(['enum', $class->getBackingType(), $class->getValues(), $class->getVarNames()]);
        }

        try {
            $properties = $this->propertiesGuesser->guessProperties($class->getObject(), $this->rootName, $class->getReference(), $this->registry);
        } catch (\Throwable) {
            // nothing to compare with: the class is kept apart
            return serialize(['unguessable', spl_object_id($class)]);
        }

        $fingerprint = ['class', $class::class];
        foreach ($properties as $property) {
            $fingerprint[] = [$property->getName(), $property->isRequired(), $property->isNullable(), $this->normalize($property->getObject())];
        }

        foreach ($class->getExtensionsObject() as $pattern => $extension) {
            $fingerprint[] = ['extension', $pattern, $this->normalize($extension['object'] ?? null)];
        }

        return serialize($fingerprint);
    }

    /**
     * A plain-data copy of a parsed schema: references stay unresolved (by their URI), so cycles end there.
     */
    private function normalize(mixed $value, int $depth = 0): mixed
    {
        if ($depth > self::MAX_DEPTH) {
            return '…';
        }

        if ($value instanceof Reference) {
            return ['$ref' => (string) $value->getMergedUri()];
        }

        if (\is_object($value)) {
            $value = ['@class' => $value::class] + ($value instanceof \Traversable ? iterator_to_array($value) : get_object_vars($value));
        }

        if (\is_array($value)) {
            return array_map(fn ($item) => $this->normalize($item, $depth + 1), $value);
        }

        return $value;
    }
}
