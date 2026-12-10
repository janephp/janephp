<?php

namespace Jane\Component\OpenApi2\Tests\Expected\FromUrl\Exception;

class ShowPetByIdDefaultException extends DefaultException
{
    public function __construct(
        /**
         * @var \Jane\Component\OpenApi2\Tests\Expected\FromUrl\Model\Error|null
         */
        private readonly ?\Jane\Component\OpenApi2\Tests\Expected\FromUrl\Model\Error $error,
        /**
         * @var \Symfony\Contracts\HttpClient\ResponseInterface
         */
        private readonly \Symfony\Contracts\HttpClient\ResponseInterface $response
    )
    {
        parent::__construct('unexpected error', $response->getStatusCode());
    }
    public function getError(): ?\Jane\Component\OpenApi2\Tests\Expected\FromUrl\Model\Error
    {
        return $this->error;
    }
    public function getResponse(): \Symfony\Contracts\HttpClient\ResponseInterface
    {
        return $this->response;
    }
}