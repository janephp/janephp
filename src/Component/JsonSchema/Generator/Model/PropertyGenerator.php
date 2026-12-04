<?php

namespace Jane\Component\JsonSchema\Generator\Model;

use Jane\Component\JsonSchema\Generator\Naming;
use Jane\Component\JsonSchema\Guesser\Guess\MultipleType;
use Jane\Component\JsonSchema\Guesser\Guess\Property;
use Jane\Component\JsonSchema\Guesser\Guess\Type;
use PhpParser\Comment\Doc;
use PhpParser\Modifiers;
use PhpParser\Node;
use PhpParser\Node\Stmt;
use PhpParser\Parser;

trait PropertyGenerator
{
    /**
     * The naming service.
     */
    abstract protected function getNaming(): Naming;

    /**
     * The PHP Parser.
     */
    abstract protected function getParser(): Parser;

    protected function createProperty(Property $property, string $namespace, $default = null, bool $strict = true): Stmt
    {
        $propertyName = $property->getPhpName();
        $propertyStmt = new Stmt\PropertyProperty($propertyName);

        $default ??= $property->getDefault();
        $nativeType = $this->getNativeType($property, $namespace, $strict);
        // A default that does not fit the native type would make the class fatal: it is left out.
        $propertyStmt->default = DefaultValue::createExpr($property, $namespace, $strict, $default);

        return new Stmt\Property(Modifiers::PUBLIC, [
            $propertyStmt,
        ], [
            'comments' => [$this->createPropertyDoc($property, $namespace, $strict, null === $propertyStmt->default ? null : $default)],
        ], $nativeType);
    }

    private function getNativeType(Property $property, string $namespace, bool $strict): Node\ComplexType|Node\Identifier|Node\Name|null
    {
        return $property->getType()->getNativeTypeHint($namespace, $property->acceptsNull($strict));
    }

    /**
     * Tell whether the documented type already lists null at its top level.
     */
    private function documentsNull(Type $type): bool
    {
        foreach ($type instanceof MultipleType ? $type->getTypes() : [$type] as $branch) {
            if (Type::TYPE_NULL === $branch->getName()) {
                return true;
            }
        }

        return false;
    }

    protected function createPropertyDoc(Property $property, $namespace, bool $strict, mixed $default = null): Doc
    {
        $docTypeHint = $property->getType()->getDocTypeHint($namespace);
        // A string-keyed default on a list-typed property documents a map, not
        // a list: degrading the top-level `list<` hint keeps the @var truthful
        // about the emitted default without changing the array type itself.
        if (\is_array($default) && $default !== [] && !array_is_list($default) && str_starts_with((string) $docTypeHint, 'list<')) {
            $docTypeHint = 'array<array-key, ' . substr((string) $docTypeHint, 5);
        }

        if ($property->acceptsNull($strict) && !$this->documentsNull($property->getType())) {
            $docTypeHint .= '|null';
        }

        $description = ['/**'];
        if ($property->getDescription()) {
            foreach (array_map(fn (string $line): string => str_replace('*/', '*\\/', rtrim($line)), explode("\n", $property->getDescription())) as $line) {
                $description[] = ' * ' . $line;
            }
            $description[] = ' *';
        }

        if ($property->isDeprecated()) {
            $description[] = ' * @deprecated';
            $description[] = ' *';
        }
        $description[] = \sprintf(' * @var %s', $docTypeHint);
        $description[] = ' */';

        return new Doc(implode("\n", $description));
    }
}
