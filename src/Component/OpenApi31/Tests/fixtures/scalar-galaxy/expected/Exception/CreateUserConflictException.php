<?php

namespace Jane\Component\OpenApi31\Tests\Expected\ScalarGalaxy\Exception;

class CreateUserConflictException extends ConflictException
{
    public function __construct(
        /**
         * @var \Jane\Component\OpenApi31\Tests\Expected\ScalarGalaxy\Model\Conflict|null
         */
        private readonly ?\Jane\Component\OpenApi31\Tests\Expected\ScalarGalaxy\Model\Conflict $conflict,
        /**
         * @var \Symfony\Contracts\HttpClient\ResponseInterface
         */
        private readonly \Symfony\Contracts\HttpClient\ResponseInterface $response
    )
    {
        parent::__construct('Conflict');
    }
    public function getConflict(): ?\Jane\Component\OpenApi31\Tests\Expected\ScalarGalaxy\Model\Conflict
    {
        return $this->conflict;
    }
    public function getResponse(): \Symfony\Contracts\HttpClient\ResponseInterface
    {
        return $this->response;
    }
}