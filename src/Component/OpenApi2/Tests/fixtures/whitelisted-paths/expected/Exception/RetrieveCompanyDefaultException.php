<?php

namespace Jane\OpenApi2\Tests\Expected\WhitelistedPaths\Exception;

class RetrieveCompanyDefaultException extends DefaultException
{
    public function __construct(
        /**
         * @var \Jane\OpenApi2\Tests\Expected\WhitelistedPaths\Model\Error|null
         */
        private readonly ?\Jane\OpenApi2\Tests\Expected\WhitelistedPaths\Model\Error $error,
        /**
         * @var \Symfony\Contracts\HttpClient\ResponseInterface
         */
        private readonly \Symfony\Contracts\HttpClient\ResponseInterface $response
    )
    {
        parent::__construct('error payload', $response->getStatusCode());
    }
    public function getError(): ?\Jane\OpenApi2\Tests\Expected\WhitelistedPaths\Model\Error
    {
        return $this->error;
    }
    public function getResponse(): \Symfony\Contracts\HttpClient\ResponseInterface
    {
        return $this->response;
    }
}