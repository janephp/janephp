<?php

namespace Jane\Component\OpenApi2\Tests\Expected\ResponseHandling\Exception;

interface WithResponseInterface
{
    public function getResponse(): ?\Symfony\Contracts\HttpClient\ResponseInterface;
}