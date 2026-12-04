<?php

namespace Jane\Component\JsonSchema\Generator\Model;

use Jane\Component\JsonSchema\Guesser\Guess\EnumType;
use Jane\Component\JsonSchema\Guesser\Guess\Property;
use Jane\Component\JsonSchema\Guesser\Guess\Type;
use PhpParser\Node;
use PhpParser\Node\Expr;
use PhpParser\Node\Stmt;
use PhpParser\Parser;
use PhpParser\ParserFactory;

/**
 * Build the default value a model property is declared with.
 *
 * PHP checks a property default against the property type when it compiles the class: a default that does not fit
 * (a string on an int, a date on a \DateTime, a raw value on an enum) is a fatal error, PHP never coerces it, except
 * an int on a float. A decoded schema default is a raw JSON value, so it is converted to the declared type when that
 * is lossless, and dropped otherwise.
 *
 * The model declaration and the normalizer, which skips a property still holding its default, both build the
 * default here, so they cannot disagree.
 *
 * @internal
 */
final class DefaultValue
{
    private const BOOLEAN_VALUES = ['true' => true, '1' => true, 'false' => false, '0' => false];

    private static ?Parser $parser = null;

    /**
     * Build the default the property is declared with in the model of $namespace, or null when it has none.
     *
     * @param mixed $default the default to use instead of the schema one, when not null
     */
    public static function createExpr(Property $property, string $namespace, bool $strict, mixed $default = null): ?Expr
    {
        $default ??= $property->getDefault();

        if (null === $default) {
            return null;
        }

        $type = $property->getType();
        $nativeType = $type->getNativeTypeHint($namespace, $property->acceptsNull($strict));

        if (null === $nativeType) {
            return self::createUntypedExpr($default, $type, $namespace);
        }

        return self::fitNativeType($default, $nativeType, $type, $namespace);
    }

    /**
     * A property without a native type accepts any default: keep any scalar, and an array on an array property.
     */
    private static function createUntypedExpr(mixed $default, Type $type, string $namespace): ?Expr
    {
        if (\is_scalar($default) || (Type::TYPE_ARRAY === $type->getTypeHint($namespace)?->toString() && \is_array($default))) {
            return self::createValueExpr($default);
        }

        return null;
    }

    private static function fitNativeType(mixed $default, Node\ComplexType|Node\Identifier|Node\Name $nativeType, Type $type, string $namespace): ?Expr
    {
        if ($nativeType instanceof Node\NullableType) {
            return self::fitNativeType($default, $nativeType->type, $type, $namespace);
        }

        if ($nativeType instanceof Node\UnionType) {
            foreach ($nativeType->types as $member) {
                $expr = self::fitNativeType($default, $member, $type, $namespace);

                if (null !== $expr) {
                    return $expr;
                }
            }

            return null;
        }

        if ($nativeType instanceof Node\Identifier) {
            $value = self::fitBuiltinType($default, $nativeType->toLowerString());

            return null === $value ? null : self::createValueExpr($value);
        }

        // A class: only an enum case is a constant expression of a class type.
        if ($nativeType instanceof Node\Name && $type instanceof EnumType) {
            return $type->createCaseFetch($default);
        }

        return null;
    }

    /**
     * Convert the default to a builtin type when it is lossless, or return null when it does not fit.
     */
    private static function fitBuiltinType(mixed $default, string $typeName): mixed
    {
        return match ($typeName) {
            'mixed' => \is_scalar($default) || \is_array($default) ? $default : null,
            'array' => \is_array($default) ? $default : null,
            'string' => \is_string($default) || \is_int($default) || \is_float($default) ? (string) $default : null,
            'int' => match (true) {
                \is_int($default) => $default,
                // an integral float or numeric string, such as 3.0 or "3"
                is_numeric($default) && (float) $default === (float) (int) $default => (int) $default,
                default => null,
            },
            'float' => is_numeric($default) ? (float) $default : null,
            'bool' => match (true) {
                \is_bool($default) => $default,
                (\is_string($default) || \is_int($default)) && \array_key_exists((string) $default, self::BOOLEAN_VALUES) => self::BOOLEAN_VALUES[(string) $default],
                default => null,
            },
            default => null,
        };
    }

    private static function createValueExpr(mixed $value): Expr
    {
        self::$parser ??= (new ParserFactory())->createForHostVersion();

        /** @var Stmt\Expression $expression */
        $expression = self::$parser->parse('<?php ' . var_export($value, true) . ';')[0];

        return $expression->expr;
    }
}
