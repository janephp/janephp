<?php

namespace Jane\Component\OpenApi31\Tests\Expected\ResponseHandling\Exception;

class GetDefaultOnlyDefaultException extends DefaultException
{
    public function __construct(
        /**
         * @var \Jane\Component\OpenApi31\Tests\Expected\ResponseHandling\Model\Pet|null
         */
        private readonly ?\Jane\Component\OpenApi31\Tests\Expected\ResponseHandling\Model\Pet $pet,
        /**
         * @var \Symfony\Contracts\HttpClient\ResponseInterface
         */
        private readonly \Symfony\Contracts\HttpClient\ResponseInterface $response
    )
    {
        parent::__construct('The pet, or an error', $response->getStatusCode());
    }
    public function getPet(): ?\Jane\Component\OpenApi31\Tests\Expected\ResponseHandling\Model\Pet
    {
        return $this->pet;
    }
    public function getResponse(): \Symfony\Contracts\HttpClient\ResponseInterface
    {
        return $this->response;
    }
}