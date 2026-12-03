<?php

namespace Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Exception;

class TokenPostBadRequestException extends BadRequestException
{
    public function __construct(
        /**
         * @var \Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Model\TokenPostResponse400AnyOf0|\Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Model\TokenPostResponse400AnyOf1
         */
        private readonly \Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Model\TokenPostResponse400AnyOf0|\Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Model\TokenPostResponse400AnyOf1 $tokenPostResponse400AnyOf,
        /**
         * @var \Symfony\Contracts\HttpClient\ResponseInterface
         */
        private readonly \Symfony\Contracts\HttpClient\ResponseInterface $response
    )
    {
        parent::__construct('OAuth error');
    }
    public function getTokenPostResponse400AnyOf(): \Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Model\TokenPostResponse400AnyOf0|\Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Model\TokenPostResponse400AnyOf1
    {
        return $this->tokenPostResponse400AnyOf;
    }
    public function getResponse(): \Symfony\Contracts\HttpClient\ResponseInterface
    {
        return $this->response;
    }
}