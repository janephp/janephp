<?php

namespace Jane\Component\OpenApi2\Tests\Expected\SwaggerParityResponses\Exception;

class GetDefaultFirstDefaultException extends DefaultException
{
    public function __construct(
        /**
         * @var \Jane\Component\OpenApi2\Tests\Expected\SwaggerParityResponses\Model\Error|null
         */
        private readonly ?\Jane\Component\OpenApi2\Tests\Expected\SwaggerParityResponses\Model\Error $error,
        /**
         * @var \Symfony\Contracts\HttpClient\ResponseInterface
         */
        private readonly \Symfony\Contracts\HttpClient\ResponseInterface $response
    )
    {
        parent::__construct('Error', $response->getStatusCode());
    }
    public function getError(): ?\Jane\Component\OpenApi2\Tests\Expected\SwaggerParityResponses\Model\Error
    {
        return $this->error;
    }
    public function getResponse(): \Symfony\Contracts\HttpClient\ResponseInterface
    {
        return $this->response;
    }
}