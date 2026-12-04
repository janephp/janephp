<?php

namespace Jane\Component\JsonSchema\Generator;

/**
 * Hands out names that are unique within one scope (a namespace, a class, a
 * parameter list...).
 *
 * The first owner of a name keeps it; any other owner asking for the same name
 * gets it with the smallest free numeric suffix (Foo, Foo2, Foo3...). Names are
 * compared case-insensitively by default, as PHP class, method and function
 * names are, and so are the file names of some filesystems. Variable and
 * property names are case-sensitive: use $caseSensitive for those.
 */
final class UniqueNameRegistry
{
    /** @var array<string, string> owner of each used name, indexed by the (lowercased unless case-sensitive) name */
    private array $owners = [];

    /**
     * @param list<string> $reservedNames names nobody can own, such as the methods of a parent class
     */
    public function __construct(
        array $reservedNames = [],
        private readonly bool $caseSensitive = false,
    ) {
        foreach ($reservedNames as $reservedName) {
            $this->owners[$this->key($reservedName)] = '';
        }
    }

    /**
     * Returns $candidate when it is free or already owned by $owner, else $candidate followed by the smallest free
     * number from 2. The returned name is then owned by $owner.
     */
    public function reserve(string $candidate, string $owner): string
    {
        $name = $candidate;
        $suffix = 2;

        while (!$this->isAvailable($name, $owner)) {
            $name = $candidate . $suffix++;
        }

        $this->owners[$this->key($name)] = $owner;

        return $name;
    }

    public function isAvailable(string $name, string $owner): bool
    {
        $key = $this->key($name);

        return !\array_key_exists($key, $this->owners) || ('' !== $owner && $this->owners[$key] === $owner);
    }

    private function key(string $name): string
    {
        return $this->caseSensitive ? $name : mb_strtolower($name);
    }
}
