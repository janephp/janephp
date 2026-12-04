<?php

declare(strict_types=1);

namespace Jane\Component\OpenApiRuntime\Client;

use Jane\Component\OpenApiRuntime\Client\Exception\LazyResponseMismatchException;

/**
 * Creates lazy ghost proxies of generated model classes.
 *
 * A ghost proxy is an object of the target class whose properties are
 * uninitialized until first access: reading any property (or calling any
 * reflection-driven consumer) runs the initializer, which performs the HTTP
 * request and parses the response through the endpoint's own per-status
 * model / exception mapping, then copies the parsed model's properties onto
 * the proxy. Outside of the initialization moment, the proxy is an actual
 * instance of the target class: instanceof, property reads, cloning and
 * serialization all behave like a regular model.
 *
 * Ghosting relies on PHP native lazy objects (PHP >= 8.4). On older PHP
 * versions, canCreate() returns false and deferred endpoints fall back to
 * the eager behavior (blocking request + parse at call time).
 */
final class GhostFactory
{
    public static function canCreate(): bool
    {
        return \PHP_VERSION_ID >= 80400;
    }

    /**
     * Whether a lazy ghost proxy of $class can be created: native lazy
     * objects are available and $class is a concrete class (an enum, an
     * interface or an abstract class cannot be instantiated as a ghost).
     */
    public static function supports(string $class): bool
    {
        if (!self::canCreate() || !class_exists($class)) {
            return false;
        }

        $reflector = new \ReflectionClass($class);

        return $reflector->isInstantiable() && !$reflector->isInternal();
    }

    /**
     * Create a lazy ghost proxy of $class.
     *
     * @param string   $class FQCN of the generated model to fake
     * @param \Closure $parse fn(): mixed — performs the request + parse and
     *                        returns an instance of $class when invoked
     *
     * The initializer copies every initialized property of the parsed model
     * onto the proxy, private ones included (the additional properties of a
     * model live in a private property). When the parsed value is not an
     * instance of exactly $class (a subclass, another branch of a union,
     * null, a scalar), the initializer throws a LazyResponseMismatchException
     * holding that value: a proxy cannot change its class nor become null.
     *
     * @throws \LogicException when native lazy objects are not available
     */
    public static function create(string $class, \Closure $parse): object
    {
        if (!self::canCreate()) {
            throw new \LogicException(\sprintf('Lazy ghost proxies require PHP >= 8.4, running on %s: %s cannot be proxied.', \PHP_VERSION, $class));
        }

        $reflector = new \ReflectionClass($class);

        return $reflector->newLazyGhost(static function (object $ghost) use ($parse): void {
            $value = $parse();

            if (!\is_object($value) || $value::class !== $ghost::class) {
                throw new LazyResponseMismatchException($ghost::class, $value);
            }

            self::copyProperties($value, $ghost);
        });
    }

    /**
     * Copy the initialized properties of $source onto $target, an object of
     * the same class: the declared ones of the class and its parents, whatever
     * their visibility, then the dynamic ones.
     */
    private static function copyProperties(object $source, object $target): void
    {
        $declared = [];

        for ($class = new \ReflectionClass($source); false !== $class; $class = $class->getParentClass()) {
            foreach ($class->getProperties() as $property) {
                if ($property->isStatic() || $property->isVirtual() || $property->getDeclaringClass()->getName() !== $class->getName()) {
                    continue;
                }

                $declared[$property->getName()] = true;

                if (!$property->isInitialized($source)) {
                    continue;
                }

                $property->setRawValueWithoutLazyInitialization($target, $property->getValue($source));
            }
        }

        foreach (get_object_vars($source) as $name => $value) {
            if (!isset($declared[$name])) {
                $target->{$name} = $value;
            }
        }
    }

    /**
     * Force the initialization of a proxy now (used by the preload fetch mode
     * to register the HTTP request without parsing the response body yet).
     */
    public static function initialize(object $proxy): void
    {
        if (!self::canCreate()) {
            return;
        }

        (new \ReflectionClass($proxy::class))->initializeLazyObject($proxy);
    }
}
