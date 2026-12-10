<?php

namespace Jane\Component\OpenApi2\Tests\Expected\ModelInResponse\Exception;

class GetTestComplexListDefaultException extends DefaultException
{
    public function __construct(
        /**
         * @var \Jane\Component\OpenApi2\Tests\Expected\ModelInResponse\Model\TestComplexListGetResponsedefault|null
         */
        private readonly ?\Jane\Component\OpenApi2\Tests\Expected\ModelInResponse\Model\TestComplexListGetResponsedefault $testComplexListGetResponsedefault,
        /**
         * @var \Symfony\Contracts\HttpClient\ResponseInterface
         */
        private readonly \Symfony\Contracts\HttpClient\ResponseInterface $response
    )
    {
        parent::__construct('Typical error response', $response->getStatusCode());
    }
    public function getTestComplexListGetResponsedefault(): ?\Jane\Component\OpenApi2\Tests\Expected\ModelInResponse\Model\TestComplexListGetResponsedefault
    {
        return $this->testComplexListGetResponsedefault;
    }
    public function getResponse(): \Symfony\Contracts\HttpClient\ResponseInterface
    {
        return $this->response;
    }
}