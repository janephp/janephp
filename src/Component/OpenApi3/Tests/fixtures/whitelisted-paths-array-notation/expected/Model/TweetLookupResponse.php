<?php

namespace Jane\OpenApi3\Tests\Expected\WhitelistedPathsArrayNotation\Model;

use Jane\OpenApi3\Tests\Expected\WhitelistedPathsArrayNotation\Runtime\AdditionalAndPatternProperties;
use Jane\OpenApi3\Tests\Expected\WhitelistedPathsArrayNotation\Runtime\AdditionalPropertiesInterface;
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