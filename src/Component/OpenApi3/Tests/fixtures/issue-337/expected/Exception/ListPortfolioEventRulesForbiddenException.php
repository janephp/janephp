<?php

namespace CreditSafe\API\Exception;

class ListPortfolioEventRulesForbiddenException extends ForbiddenException
{
    public function __construct(
        /**
         * @var mixed The decoded JSON body, or the raw body of another content type
         */
        private readonly mixed $body,
        /**
         * @var \Symfony\Contracts\HttpClient\ResponseInterface
         */
        private readonly \Symfony\Contracts\HttpClient\ResponseInterface $response
    )
    {
        parent::__construct('This error is returned when your user account does have access to the requested service, or because the service has expired, or has reached its full usage limit. Check `/Access/Countries for a full list of your services.');
    }
    public function getBody(): mixed
    {
        return $this->body;
    }
    public function getResponse(): \Symfony\Contracts\HttpClient\ResponseInterface
    {
        return $this->response;
    }
}