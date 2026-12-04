<?php

namespace Jane\Component\OpenApi2\Tests\Expected\SwaggerParityServerHostScheme\Exception;

interface WithResponseInterface
{
    public function getResponse(): ?\Symfony\Contracts\HttpClient\ResponseInterface;
}