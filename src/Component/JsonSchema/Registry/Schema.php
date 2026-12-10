<?php

namespace Jane\Component\JsonSchema\Registry;

use Jane\Component\JsonSchema\Generator\File;
use Jane\Component\JsonSchema\Generator\UniqueNameRegistry;
use Jane\Component\JsonSchema\Guesser\Guess\ArrayType;
use Jane\Component\JsonSchema\Guesser\Guess\ClassGuess;
use Jane\Component\JsonSchema\Guesser\Guess\EnumType;
use Jane\Component\JsonSchema\Guesser\Guess\MultipleType;
use Jane\Component\JsonSchema\Guesser\Guess\ObjectType;
use Jane\Component\JsonSchema\Guesser\Guess\PatternMultipleType;
use Jane\Component\JsonSchema\Guesser\Guess\Type;

class Schema implements SchemaInterface
{
    /** @var string Origin of the schema (file or url path) */
    private string $origin;

    /** @var array<ClassGuess> List of classes associated to this schema */
    private array $classes = [];

    /** @var array<string> A list of references this schema is registered to */
    private array $references;

    /** @var array<File> A list of references this schema is registered to */
    private array $files = [];

    /** @var mixed Parsed schema */
    private mixed $parsed;

    /** @var array<string, bool> Map of required runtime class FQCNs */
    private array $requiredRuntimeFiles = [];

    /** @var array Relation between models */
    protected array $relations = [];

    /**
     * @param string $namespace Namespace wanted for this schema
     * @param string $directory Directory where to put files
     * @param string $rootName  Name of the root object in the schema (if needed)
     */
    public function __construct(
        string $origin,
        private readonly string $namespace,
        private readonly string $directory,
        private readonly string $rootName,
    ) {
        $this->origin = $this->fixPath($origin);
        $this->references = [$this->origin];
    }

    public function getOrigin(): string
    {
        return $this->origin;
    }

    public function getNamespace(): string
    {
        return $this->namespace;
    }

    public function getDirectory(): string
    {
        return $this->directory;
    }

    public function getRootName(): string
    {
        return $this->rootName;
    }

    public function addClass(string $reference, ClassGuess $class): void
    {
        $this->classes[urldecode($reference)] = $class;
    }

    public function removeClass(string $reference): void
    {
        unset($this->classes[urldecode($reference)]);
    }

    public function getClass($reference): ?ClassGuess
    {
        $reference = urldecode($reference);

        if (\array_key_exists($reference, $this->classes)) {
            return $this->classes[$reference];
        }

        if (\array_key_exists($reference . '#', $this->classes)) {
            return $this->classes[$reference . '#'];
        }

        return null;
    }

    /**
     * @return array{0: ClassGuess, 1: string}|null
     */
    public function findPropertyClass(string $sourceObject, string $propertyObject): ?array
    {
        $referencePart = \sprintf('%s/properties/%s', $sourceObject, $propertyObject);
        $referencePartPattern = '#(^|/)' . preg_quote($referencePart, '#') . '($|/)#';

        foreach ($this->classes as $class) {
            if (preg_match($referencePartPattern, $class->getReference()) === 1) {
                return [$class, $class->getReference()];
            }
        }

        return null;
    }

    /**
     * Gives every class of this schema a name of its own within its namespace.
     *
     * Distinct schemas can clean to the same class name (Foo-Bar, Foo_Bar and
     * foo.bar all give FooBar; a "nest.inner" property and a "nestInner" one
     * give the same nested class name), and the file of one would silently
     * overwrite the other. The root class keeps its name, then the classes in
     * the order they were guessed (document order): a later class taking a
     * name already used gets a numeric suffix (FooBar2). Names are compared
     * case-insensitively, as PHP class names and some filesystems do.
     *
     * Classes describing the same model (the same schema reached through two
     * paths) keep sharing one name, as $fingerprint tells: they generate the
     * same class.
     *
     * Must run once every class is guessed (and stamped with its
     * sub-namespace), before any type refers to a class name.
     *
     * @param (\Closure(ClassGuess): string)|null $fingerprint equal for two classes describing the same model; without it, no two classes share a name
     */
    public function deduplicateClassNames(?\Closure $fingerprint = null): void
    {
        $classes = $this->classes;
        $rootReference = $this->origin . '#';
        if (\array_key_exists($rootReference, $classes)) {
            $classes = [$rootReference => $classes[$rootReference]] + $classes;
        }

        /** @var array<string, UniqueNameRegistry> $namesPerNamespace */
        $namesPerNamespace = [];
        /** @var array<string, list<ClassGuess>> $classesPerGuessedName classes already named, indexed by namespace and lowercased guessed name */
        $classesPerGuessedName = [];
        /** @var array<int, string> $fingerprints */
        $fingerprints = [];
        $fingerprintOf = static function (ClassGuess $class) use ($fingerprint, &$fingerprints): string {
            return $fingerprints[spl_object_id($class)] ??= $fingerprint($class);
        };

        foreach ($classes as $class) {
            $namespace = implode('\\', $class->getSubNamespace());
            $names = $namesPerNamespace[$namespace] ??= new UniqueNameRegistry();
            $guessedName = $class->getName();
            $key = $namespace . '\\' . mb_strtolower($guessedName);
            $owner = (string) spl_object_id($class);

            if (null !== $fingerprint && !$names->isAvailable($guessedName, $owner)) {
                foreach ($classesPerGuessedName[$key] ?? [] as $namedClass) {
                    if ($fingerprintOf($namedClass) === $fingerprintOf($class)) {
                        $class->setName($namedClass->getName());

                        continue 2;
                    }
                }
            }

            $name = $names->reserve($guessedName, $owner);
            $classesPerGuessedName[$key][] = $class;

            if ($name !== $guessedName) {
                $class->setName($name);
            }
        }
    }

    /**
     * @return ClassGuess[]
     */
    public function getClasses(): array
    {
        return $this->classes;
    }

    public function addFile(File $file): void
    {
        $this->files[] = $file;
    }

    public function getFiles(): array
    {
        return $this->files;
    }

    public function addRequiredRuntimeFile(string $fqcn): void
    {
        $this->requiredRuntimeFiles[$fqcn] = true;
    }

    public function isRuntimeFileRequired(string $fqcn): bool
    {
        return isset($this->requiredRuntimeFiles[$fqcn]);
    }

    public function addReference(string $reference): void
    {
        $this->references[] = $reference;
    }

    public function hasReference(string $reference): bool
    {
        return \in_array($reference, $this->references, true);
    }

    public function getParsed()
    {
        return $this->parsed;
    }

    public function setParsed($parsed): void
    {
        $this->parsed = $parsed;
    }

    public function addRelation(string $model, string $needs): void
    {
        if ($needs === $model) {
            return;
        }

        if (!\array_key_exists($model, $this->relations)) {
            $this->relations[$model] = [];
        }

        $this->relations[$model][] = $needs;
    }

    public function relationExists($model): bool
    {
        return \array_key_exists($model, $this->relations);
    }

    /**
     * Record every generated model this class references — through its
     * properties and its additional / pattern property types, however deeply
     * nested in arrays, maps and unions. The whitelist pruning keeps exactly
     * the transitive closure of these relations: a class referenced but not
     * recorded here is pruned, and the generated normalizer fatals on it.
     */
    public function addClassRelations(ClassGuess $classGuess): void
    {
        $baseModel = $classGuess->getName();
        if ($this->relationExists($baseModel)) {
            return;
        }

        foreach ($classGuess->getProperties() as $property) {
            $this->addTypeRelations($baseModel, $property->getType());
        }

        foreach ($classGuess->getExtensionsType() as $extensionType) {
            $this->addTypeRelations($baseModel, $extensionType);
        }
    }

    private function addTypeRelations(string $baseModel, ?Type $type): void
    {
        // an enum generated as an object (`enums-as-objects`) is a class the model needs too
        if ($type instanceof EnumType) {
            $this->addRelation($baseModel, $type->getClassName());

            return;
        }

        if ($type instanceof ObjectType) {
            // PHP classes such as \DateTime are not generated models
            if (!str_starts_with($type->getClassName(), '\\')) {
                $this->addRelation($baseModel, $type->getClassName());
            }

            return;
        }

        if ($type instanceof ArrayType) {
            $this->addTypeRelations($baseModel, $type->getItemType());

            return;
        }

        if ($type instanceof MultipleType || $type instanceof PatternMultipleType) {
            foreach ($type->getTypes() as $memberType) {
                $this->addTypeRelations($baseModel, $memberType);
            }
        }
    }

    private function fixPath(string $path): string
    {
        if ('\\' === \DIRECTORY_SEPARATOR) {
            $path = lcfirst(str_replace(\DIRECTORY_SEPARATOR, '/', $path));
        }
        $path = preg_replace('#([^:]){1}/{2,}#', '$1/', $path);

        if ('/' === $path) {
            return '/';
        }

        $pathParts = [];
        foreach (explode('/', rtrim($path, '/')) as $part) {
            if ('.' === $part) {
                continue;
            }

            if ('..' === $part && \count($pathParts) > 0) {
                array_pop($pathParts);
                continue;
            }

            $pathParts[] = $part;
        }

        return implode('/', $pathParts);
    }
}
