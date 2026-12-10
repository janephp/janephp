<?php

namespace Jane\Component\OpenApi31\Tests\Expected\Issue963\Exception;

class GetMemberBySelectorDefaultException extends DefaultException
{
    public function __construct(
        /**
         * @var \Jane\Component\OpenApi31\Tests\Expected\Issue963\Model\RequestError|null
         */
        private readonly ?\Jane\Component\OpenApi31\Tests\Expected\Issue963\Model\RequestError $requestError,
        /**
         * @var \Symfony\Contracts\HttpClient\ResponseInterface
         */
        private readonly \Symfony\Contracts\HttpClient\ResponseInterface $response
    )
    {
        parent::__construct('Erreur', $response->getStatusCode());
    }
    public function getRequestError(): ?\Jane\Component\OpenApi31\Tests\Expected\Issue963\Model\RequestError
    {
        return $this->requestError;
    }
    public function getResponse(): \Symfony\Contracts\HttpClient\ResponseInterface
    {
        return $this->response;
    }
}