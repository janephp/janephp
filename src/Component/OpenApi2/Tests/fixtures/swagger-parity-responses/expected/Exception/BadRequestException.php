<?php

namespace Jane\Component\OpenApi2\Tests\Expected\SwaggerParityResponses\Exception;

abstract class BadRequestException extends \RuntimeException implements ClientException, WithResponseInterface
{
    public function __construct(string $message)
    {
        parent::__construct($message, 400);
    }
}