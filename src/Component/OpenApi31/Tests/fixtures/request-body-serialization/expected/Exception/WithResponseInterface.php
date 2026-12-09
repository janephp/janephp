<?php

namespace Jane\Component\OpenApi31\Tests\Expected\RequestBodySerialization\Exception;

interface WithResponseInterface
{
    public function getResponse(): ?\Symfony\Contracts\HttpClient\ResponseInterface;
}