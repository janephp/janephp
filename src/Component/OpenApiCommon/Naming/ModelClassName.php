<?php

namespace Jane\Component\OpenApiCommon\Naming;

use Jane\Component\JsonSchema\Guesser\Guess\ClassGuess;
use Jane\Component\JsonSchema\Registry\Registry;

/**
 * The fully qualified name, without the leading `\`, of the model generated for a class guess.
 */
final class ModelClassName
{
    public static function fromGuess(ClassGuess $classGuess, Registry $registry): string
    {
        return $registry->getSchema($classGuess->getReference())->getNamespace() . '\\Model' . XNamespaceResolver::subNamespaceSuffix($classGuess) . '\\' . $classGuess->getName();
    }
}
