<?php

namespace Jane\Component\OpenApi31\Tests\DiscriminatorRequestBodyExpected\Exception;

interface WithResponseInterface
{
    public function getResponse(): ?\Symfony\Contracts\HttpClient\ResponseInterface;
}