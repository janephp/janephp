<?php

namespace Jane\Component\OpenApi31\Tests\Expected\AnyOfScalarNullFirst\Exception;

interface WithResponseInterface
{
    public function getResponse(): ?\Symfony\Contracts\HttpClient\ResponseInterface;
}