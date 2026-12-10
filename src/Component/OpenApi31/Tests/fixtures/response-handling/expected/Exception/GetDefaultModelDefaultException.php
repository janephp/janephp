<?php

namespace Jane\Component\OpenApi31\Tests\Expected\ResponseHandling\Exception;

class GetDefaultModelDefaultException extends DefaultException
{
    public function __construct(
        /**
         * @var \Jane\Component\OpenApi31\Tests\Expected\ResponseHandling\Model\Error|null
         */
        private readonly ?\Jane\Component\OpenApi31\Tests\Expected\ResponseHandling\Model\Error $error,
        /**
         * @var \Symfony\Contracts\HttpClient\ResponseInterface
         */
        private readonly \Symfony\Contracts\HttpClient\ResponseInterface $response
    )
    {
        parent::__construct('Unexpected error', $response->getStatusCode());
    }
    public function getError(): ?\Jane\Component\OpenApi31\Tests\Expected\ResponseHandling\Model\Error
    {
        return $this->error;
    }
    public function getResponse(): \Symfony\Contracts\HttpClient\ResponseInterface
    {
        return $this->response;
    }
}