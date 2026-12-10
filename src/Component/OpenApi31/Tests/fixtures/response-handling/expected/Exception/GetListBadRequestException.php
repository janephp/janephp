<?php

namespace Jane\Component\OpenApi31\Tests\Expected\ResponseHandling\Exception;

class GetListBadRequestException extends BadRequestException
{
    public function __construct(
        /**
         * @var \Jane\Component\OpenApi31\Tests\Expected\ResponseHandling\Model\Error[]
         */
        private readonly array $errorList,
        /**
         * @var \Symfony\Contracts\HttpClient\ResponseInterface
         */
        private readonly \Symfony\Contracts\HttpClient\ResponseInterface $response
    )
    {
        parent::__construct('The errors');
    }
    public function getErrorList()
    {
        return $this->errorList;
    }
    public function getResponse(): \Symfony\Contracts\HttpClient\ResponseInterface
    {
        return $this->response;
    }
}