<?php

namespace Jane\Component\OpenApiCommon\Generator\Normalizer;

use Jane\Component\JsonSchema\Generator\Context\Context;
use Jane\Component\JsonSchema\Guesser\Guess\ClassGuess;
use Jane\Component\OpenApiCommon\Guesser\Guess\ParentClass;

/**
 * The model of a child of a discriminated parent class, shared by its normalizer and denormalizer.
 */
trait ChildClassTrait
{
    /**
     * The name of the class guessed for the child schema, which a name
     * collision may have suffixed; the name derived from the mapping otherwise.
     */
    private function getChildClassName(ParentClass $classGuess, string $discriminatorValue, Context $context): string
    {
        if (null !== ($childGuess = $this->getChildGuess($classGuess, $discriminatorValue, $context))) {
            return $childGuess->getName();
        }

        return $this->getNaming()->getClassName((string) $classGuess->getChildEntryClassNameByKey($discriminatorValue));
    }

    /**
     * The fully qualified name of the child model, in its own sub-namespace when it has one.
     */
    private function getChildClassFqcn(ParentClass $classGuess, string $discriminatorValue, Context $context): string
    {
        $namespace = $context->getCurrentSchema()->getNamespace();

        if (null !== ($childGuess = $this->getChildGuess($classGuess, $discriminatorValue, $context))) {
            return $this->getNaming()->getModelNamespace($namespace, $childGuess->getSubNamespace()) . '\\' . $childGuess->getName();
        }

        return \sprintf('%s\\Model\\%s', $namespace, $this->getChildClassName($classGuess, $discriminatorValue, $context));
    }

    private function getChildGuess(ParentClass $classGuess, string $discriminatorValue, Context $context): ?ClassGuess
    {
        $reference = $classGuess->getChildEntryReferenceByKey($discriminatorValue);

        return null !== $reference ? $context->getRegistry()->getClass($reference) : null;
    }
}
