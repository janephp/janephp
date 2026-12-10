<?php

namespace Jane\Component\JsonSchema\Event;

/**
 * Something the generation ignores or cannot do: an unsupported authentication,
 * a feature of a newer specification version, a server variable without a default...
 * The generation goes on.
 *
 * @experimental This event is part of the experimental generation events API (see ADR 0013)
 */
final class GenerationWarningEvent
{
    public function __construct(
        private readonly string $message,
    ) {
    }

    public function getMessage(): string
    {
        return $this->message;
    }
}
