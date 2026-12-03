<?php

namespace Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Exception;

class SessionPostBadRequestException extends BadRequestException
{
    public function __construct(
        /**
         * @var \Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Model\SessionPostResponse400OneOf0|\Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Model\SessionPostResponse400OneOf1
         */
        private readonly \Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Model\SessionPostResponse400OneOf0|\Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Model\SessionPostResponse400OneOf1 $sessionPostResponse400OneOf,
        /**
         * @var \Symfony\Contracts\HttpClient\ResponseInterface
         */
        private readonly \Symfony\Contracts\HttpClient\ResponseInterface $response
    )
    {
        parent::__construct('Session error (oneOf)');
    }
    public function getSessionPostResponse400OneOf(): \Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Model\SessionPostResponse400OneOf0|\Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Model\SessionPostResponse400OneOf1
    {
        return $this->sessionPostResponse400OneOf;
    }
    public function getResponse(): \Symfony\Contracts\HttpClient\ResponseInterface
    {
        return $this->response;
    }
}