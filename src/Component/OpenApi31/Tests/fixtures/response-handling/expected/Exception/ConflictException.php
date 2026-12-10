<?php

namespace Jane\Component\OpenApi31\Tests\Expected\ResponseHandling\Exception;

abstract class ConflictException extends \RuntimeException implements ClientException, WithResponseInterface
{
    public function __construct(string $message)
    {
        parent::__construct($message, 409);
    }
}