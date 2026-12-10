<?php

namespace Jane\Component\OpenApi3\Tests\Expected\WhitelistedPaths\Exception;

class AddOrDeleteRulesDefaultException extends DefaultException
{
    public function __construct(
        /**
         * @var \Jane\Component\OpenApi3\Tests\Expected\WhitelistedPaths\Model\Error|\Jane\Component\OpenApi3\Tests\Expected\WhitelistedPaths\Model\GenericProblem|\Jane\Component\OpenApi3\Tests\Expected\WhitelistedPaths\Model\InvalidRequestProblem|\Jane\Component\OpenApi3\Tests\Expected\WhitelistedPaths\Model\ClientForbiddenProblem|\Jane\Component\OpenApi3\Tests\Expected\WhitelistedPaths\Model\ResourceNotFoundProblem|\Jane\Component\OpenApi3\Tests\Expected\WhitelistedPaths\Model\ResourceUnauthorizedProblem|\Jane\Component\OpenApi3\Tests\Expected\WhitelistedPaths\Model\DisallowedResourceProblem|\Jane\Component\OpenApi3\Tests\Expected\WhitelistedPaths\Model\UnsupportedAuthenticationProblem|\Jane\Component\OpenApi3\Tests\Expected\WhitelistedPaths\Model\UsageCapExceededProblem|\Jane\Component\OpenApi3\Tests\Expected\WhitelistedPaths\Model\ConnectionExceptionProblem|\Jane\Component\OpenApi3\Tests\Expected\WhitelistedPaths\Model\ClientDisconnectedProblem|\Jane\Component\OpenApi3\Tests\Expected\WhitelistedPaths\Model\OperationalDisconnectProblem|\Jane\Component\OpenApi3\Tests\Expected\WhitelistedPaths\Model\RulesCapProblem|\Jane\Component\OpenApi3\Tests\Expected\WhitelistedPaths\Model\InvalidRuleProblem|null
         */
        private readonly \Jane\Component\OpenApi3\Tests\Expected\WhitelistedPaths\Model\Error|\Jane\Component\OpenApi3\Tests\Expected\WhitelistedPaths\Model\GenericProblem|\Jane\Component\OpenApi3\Tests\Expected\WhitelistedPaths\Model\InvalidRequestProblem|\Jane\Component\OpenApi3\Tests\Expected\WhitelistedPaths\Model\ClientForbiddenProblem|\Jane\Component\OpenApi3\Tests\Expected\WhitelistedPaths\Model\ResourceNotFoundProblem|\Jane\Component\OpenApi3\Tests\Expected\WhitelistedPaths\Model\ResourceUnauthorizedProblem|\Jane\Component\OpenApi3\Tests\Expected\WhitelistedPaths\Model\DisallowedResourceProblem|\Jane\Component\OpenApi3\Tests\Expected\WhitelistedPaths\Model\UnsupportedAuthenticationProblem|\Jane\Component\OpenApi3\Tests\Expected\WhitelistedPaths\Model\UsageCapExceededProblem|\Jane\Component\OpenApi3\Tests\Expected\WhitelistedPaths\Model\ConnectionExceptionProblem|\Jane\Component\OpenApi3\Tests\Expected\WhitelistedPaths\Model\ClientDisconnectedProblem|\Jane\Component\OpenApi3\Tests\Expected\WhitelistedPaths\Model\OperationalDisconnectProblem|\Jane\Component\OpenApi3\Tests\Expected\WhitelistedPaths\Model\RulesCapProblem|\Jane\Component\OpenApi3\Tests\Expected\WhitelistedPaths\Model\InvalidRuleProblem|null $model,
        /**
         * @var \Symfony\Contracts\HttpClient\ResponseInterface
         */
        private readonly \Symfony\Contracts\HttpClient\ResponseInterface $response
    )
    {
        parent::__construct('The request has failed.', $response->getStatusCode());
    }
    public function getModel(): \Jane\Component\OpenApi3\Tests\Expected\WhitelistedPaths\Model\Error|\Jane\Component\OpenApi3\Tests\Expected\WhitelistedPaths\Model\GenericProblem|\Jane\Component\OpenApi3\Tests\Expected\WhitelistedPaths\Model\InvalidRequestProblem|\Jane\Component\OpenApi3\Tests\Expected\WhitelistedPaths\Model\ClientForbiddenProblem|\Jane\Component\OpenApi3\Tests\Expected\WhitelistedPaths\Model\ResourceNotFoundProblem|\Jane\Component\OpenApi3\Tests\Expected\WhitelistedPaths\Model\ResourceUnauthorizedProblem|\Jane\Component\OpenApi3\Tests\Expected\WhitelistedPaths\Model\DisallowedResourceProblem|\Jane\Component\OpenApi3\Tests\Expected\WhitelistedPaths\Model\UnsupportedAuthenticationProblem|\Jane\Component\OpenApi3\Tests\Expected\WhitelistedPaths\Model\UsageCapExceededProblem|\Jane\Component\OpenApi3\Tests\Expected\WhitelistedPaths\Model\ConnectionExceptionProblem|\Jane\Component\OpenApi3\Tests\Expected\WhitelistedPaths\Model\ClientDisconnectedProblem|\Jane\Component\OpenApi3\Tests\Expected\WhitelistedPaths\Model\OperationalDisconnectProblem|\Jane\Component\OpenApi3\Tests\Expected\WhitelistedPaths\Model\RulesCapProblem|\Jane\Component\OpenApi3\Tests\Expected\WhitelistedPaths\Model\InvalidRuleProblem|null
    {
        return $this->model;
    }
    public function getResponse(): \Symfony\Contracts\HttpClient\ResponseInterface
    {
        return $this->response;
    }
}