<?php

namespace Jane\Component\OpenApi3\Tests\Expected\Issue649\Exception;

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