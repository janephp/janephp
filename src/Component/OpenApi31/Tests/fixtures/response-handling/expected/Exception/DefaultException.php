<?php

namespace Jane\Component\OpenApi31\Tests\Expected\ResponseHandling\Exception;

abstract class DefaultException extends \RuntimeException implements ApiException, WithResponseInterface
{
    public function __construct(string $message, private readonly int $statusCode)
    {
        parent::__construct($message, $statusCode);
    }
    public function getStatusCode(): int
    {
        return $this->statusCode;
    }
}