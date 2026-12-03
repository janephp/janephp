<?php

namespace Jane\Component\OpenApi3\Tests\Expected\AnyOfInlineObjectBranches\Exception;

interface WithResponseInterface
{
    public function getResponse(): ?\Symfony\Contracts\HttpClient\ResponseInterface;
}