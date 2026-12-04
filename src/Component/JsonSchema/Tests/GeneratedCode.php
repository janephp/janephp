<?php

namespace Jane\Component\JsonSchema\Tests;

use PHPUnit\Framework\Assert;
use Symfony\Component\Finder\Finder;

/**
 * Loads generated code, the step after the syntax gate (PhpSyntaxGate): a
 * file can parse and still fail to load, on a duplicated method, an
 * incompatible override of a runtime method or a reserved enum case name.
 */
final class GeneratedCode
{
    /**
     * Declares every class, interface, trait and enum generated below $directory, through the autoloader.
     *
     * @param string $namespace the namespace $directory is generated into
     *
     * @return list<string> the loaded names, sorted
     */
    public static function loadEveryClass(string $directory, string $namespace): array
    {
        Assert::assertSame([], PhpSyntaxGate::errors($directory), 'Generated code must parse.');

        $loaded = [];
        $finder = (new Finder())->in($directory)->files()->name('*.php')->sortByName();

        foreach ($finder as $file) {
            $name = $namespace . '\\' . str_replace(['/', '.php'], ['\\', ''], $file->getRelativePathname());

            Assert::assertTrue(
                class_exists($name) || interface_exists($name) || trait_exists($name) || enum_exists($name),
                \sprintf('"%s" must declare %s.', $file->getRelativePathname(), $name)
            );

            $loaded[] = $name;
        }

        sort($loaded);

        return $loaded;
    }
}
