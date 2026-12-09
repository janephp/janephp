<?php

namespace Jane\Component\OpenApi3\Tests\Expected\WhitelistedPaths\Model;

use Jane\Component\OpenApi3\Tests\Expected\WhitelistedPaths\Runtime\AdditionalAndPatternProperties;
use Jane\Component\OpenApi3\Tests\Expected\WhitelistedPaths\Runtime\AdditionalPropertiesInterface;
class Expansions implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var list<CompactUser|DefaultUser|DetailedUser>
     */
    public array $users;
    /**
     * @var list<CompactTweet|DefaultTweet|DetailedTweet>
     */
    public array $tweets;
    /**
     * @var list<CompactPlace|DefaultPlace|DetailedPlace>
     */
    public array $places;
    /**
     * @var list<Photo|Video|AnimatedGif>
     */
    public array $media;
    /**
     * @var list<Poll>
     */
    public array $polls;
    public function definedProperties(): array
    {
        return ['users' => 'users', 'tweets' => 'tweets', 'places' => 'places', 'media' => 'media', 'polls' => 'polls'];
    }
}