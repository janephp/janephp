<?php

declare(strict_types=1);

namespace Jane\Component\OpenApiRuntime\Client\Exception;

use Jane\Component\JsonSchemaRuntime\Exception\JaneExceptionInterface;

/**
 * Thrown on first access of a lazy ghost proxy when the parsed response is
 * not an instance of exactly the proxied model class: a subclass picked by a
 * discriminator, another branch of a union, null (a 304, a response without
 * a schema, an undeclared status...) or a scalar.
 *
 * A proxy has its class fixed before the request is sent, so it cannot become
 * another class nor null: the parsed value is available through getValue().
 * Use FetchMode::Eager on this endpoint, or regenerate the client so that
 * such endpoints run eagerly.
 */
final class LazyResponseMismatchException extends \UnexpectedValueException implements JaneExceptionInterface
{
    public function __construct(
        private readonly string $proxiedClass,
        private readonly mixed $value,
    ) {
        parent::__construct(\sprintf(
            'The lazy response proxy of %s parsed to %s, which a proxy of that class cannot hold. Use the eager fetch mode (x-fetch-mode: eager or default-fetch-mode: eager) for this endpoint, or regenerate the client so that it runs eagerly.',
            $proxiedClass,
            get_debug_type($value),
        ));
    }

    public function getProxiedClass(): string
    {
        return $this->proxiedClass;
    }

    /**
     * The value the response parsed to.
     */
    public function getValue(): mixed
    {
        return $this->value;
    }
}
