<?php

namespace Jane\Component\JsonSchema\Registry;

use Jane\Component\JsonSchema\Guesser\Guess\ClassGuess;
use League\Uri\Http;

class Registry implements RegistryInterface
{
    /** @var array<string> */
    protected array $outputDirectories = [];

    /** @var array<Schema> */
    protected array $schemas = [];

    /** @var list<array{0: object, 1: string, 2: string}>|null class guesses set aside while guessing the mapped schemas, null when not deferring */
    private ?array $deferredReferences = null;

    /** @var array<string, true> References whose target the class guessing already walked */
    private array $guessedReferences = [];

    /** @var array<string, true> Messages about what the generation ignores or cannot do, without duplicates */
    private array $warnings = [];

    public function addOutputDirectory(string $outputDirectory): void
    {
        $this->outputDirectories[] = $outputDirectory;
    }

    /**
     * @return array<string>
     */
    public function getOutputDirectories(): array
    {
        return $this->outputDirectories;
    }

    public function addSchema(Schema $schema): void
    {
        $this->schemas[] = $schema;
    }

    public function getSchema(string $reference): ?Schema
    {
        $reference = $this->fixPath($reference);
        $uri = method_exists(Http::class, 'new') ? Http::new($reference) : Http::createFromString($reference);
        $schemaUri = (string) $uri->withFragment('');

        foreach ($this->schemas as $schema) {
            if ($schema->hasReference($schemaUri)) {
                return $schema;
            }
        }

        return null;
    }

    /**
     * Starts setting aside the class guesses reached through a $ref into another mapped schema of this registry.
     *
     * Such a schema is guessed on its own, its classes then get their names
     * from their own document. Guessed through the $ref first, they would get
     * the name of the referring property, depending on the order of the
     * "mapping" entries.
     */
    public function startDeferringMappedReferences(): void
    {
        $this->deferredReferences = [];
    }

    /**
     * Sets the class guess of a $ref aside when it points into another mapped schema and deferring is on.
     *
     * @param object $object    the $ref to guess
     * @param string $reference the reference of the $ref, as given to guessClass()
     * @param string $target    the URI the $ref points to
     */
    public function deferMappedReference(object $object, string $name, string $reference, string $target): bool
    {
        if (null === $this->deferredReferences) {
            return false;
        }

        $target = $this->fixPath($target);
        $uri = method_exists(Http::class, 'new') ? Http::new($target) : Http::createFromString($target);
        $schemaUri = (string) $uri->withFragment('');

        foreach ($this->schemas as $schema) {
            if ($schema->getOrigin() === $schemaUri) {
                $this->deferredReferences[] = [$object, $name, $reference];

                return true;
            }
        }

        return false;
    }

    /**
     * Stops deferring and returns the class guesses set aside, in the order they were met.
     *
     * @return list<array{0: object, 1: string, 2: string}> the $ref, the name and the reference to guess the class with
     */
    public function stopDeferringMappedReferences(): array
    {
        $deferredReferences = $this->deferredReferences ?? [];
        $this->deferredReferences = null;

        return $deferredReferences;
    }

    /**
     * Mark the target of a reference as walked by the class guessing.
     *
     * Returns false when it was already marked: two documents referencing
     * each other would otherwise be walked forever.
     */
    public function markReferenceGuessed(string $reference): bool
    {
        $reference = urldecode($this->fixPath($reference));

        if (isset($this->guessedReferences[$reference])) {
            return false;
        }

        $this->guessedReferences[$reference] = true;

        return true;
    }

    /**
     * Whether a document is the origin of a registered schema: the class
     * guessing walks the whole of such a document from its root.
     */
    public function isRootDocument(string $document): bool
    {
        $document = $this->fixPath($document);

        foreach ($this->schemas as $schema) {
            if ($schema->getOrigin() === $document) {
                return true;
            }
        }

        return false;
    }

    /**
     * Reports something the generation ignores or cannot do: a GenerationWarningEvent
     * is dispatched for it, and the console prints it.
     *
     * @experimental Part of the experimental generation events API (see ADR 0013)
     */
    public function addWarning(string $message): void
    {
        $this->warnings[$message] = true;
    }

    /**
     * @experimental Part of the experimental generation events API (see ADR 0013)
     *
     * @return list<string> the warnings, in the order they were reported
     */
    public function getWarnings(): array
    {
        return array_keys($this->warnings);
    }

    public function getFirstSchema(): Schema
    {
        foreach ($this->schemas as $schema) {
            return $schema;
        }

        throw new \Exception('No schema found.');
    }

    /**
     * @return array<Schema>
     */
    public function getSchemas(): array
    {
        return $this->schemas;
    }

    public function hasClass(string $classReference): bool
    {
        return null !== $this->getClass($classReference);
    }

    public function getClass(string $classReference): ?ClassGuess
    {
        $schema = $this->getSchema($classReference);

        if (null === $schema) {
            return null;
        }

        return $schema->getClass($classReference);
    }

    /**
     * Baseline options hash for the plain JsonSchema registry, which does not
     * carry generation options of its own. Components that do (e.g. OpenAPI)
     * override this with a hash of their tracked options.
     */
    public function getOptionsHash(): string
    {
        return md5(json_encode([]));
    }

    private function fixPath(string $path): string
    {
        if ('\\' === \DIRECTORY_SEPARATOR) {
            $path = lcfirst(str_replace(\DIRECTORY_SEPARATOR, '/', $path));
        }

        return $path;
    }
}
