<?php

namespace Jane\Component\OpenApi3\Tests\Expected\WhitelistedPaths\Model;

use Jane\Component\OpenApi3\Tests\Expected\WhitelistedPaths\Runtime\AdditionalAndPatternProperties;
use Jane\Component\OpenApi3\Tests\Expected\WhitelistedPaths\Runtime\AdditionalPropertiesInterface;
class TweetLookupResponse implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var list<CompactTweet|DefaultTweet|DetailedTweet>
     */
    public array $data;
    /**
     * @var Expansions
     */
    public Expansions $includes;
    /**
     * @var list<GenericProblem|InvalidRequestProblem|ClientForbiddenProblem|ResourceNotFoundProblem|ResourceUnauthorizedProblem|DisallowedResourceProblem|UnsupportedAuthenticationProblem|UsageCapExceededProblem|ConnectionExceptionProblem|ClientDisconnectedProblem|OperationalDisconnectProblem|RulesCapProblem|InvalidRuleProblem>
     */
    public array $errors;
    public function definedProperties(): array
    {
        return ['data' => 'data', 'includes' => 'includes', 'errors' => 'errors'];
    }
}