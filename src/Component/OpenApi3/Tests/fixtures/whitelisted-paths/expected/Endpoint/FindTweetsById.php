<?php

namespace Jane\Component\OpenApi3\Tests\Expected\WhitelistedPaths\Endpoint;

class FindTweetsById extends \Jane\Component\OpenApi3\Tests\Expected\WhitelistedPaths\Runtime\Client\BaseEndpoint implements \Jane\Component\OpenApi3\Tests\Expected\WhitelistedPaths\Runtime\Client\Endpoint
{
    protected $accept;
    /**
     * Returns hydrated Tweet objects
     *
     * Returns a variety of information about the Tweet specified by the requested ID
     * @param array{
     *    "ids": array, //A comma separated list of Tweet IDs. Up to 100 are allowed in a single request.
     *    "format"?: string, //Format for all the objects returned as part of the response, including expansions.
     *    "tweet.format"?: string, //Format for all [Tweet](#Tweet) objects returned in response. Can be used together with other format parameters to expand or reduce Tweet objects only.
     *    "user.format"?: string, //Format for all [User](#User) objects returned in response. Can be used together with other format parameters to expand or reduce User objects only.
     *    "place.format"?: string, //Format for all place objects returned in response.
     *    "expansions"?: array, //A comma separated list of fields to expand.
     * } $queryParameters
     * @param array $accept Accept content header application/json|application/problem+json
     */
    public function __construct(array $queryParameters, array $accept = [])
    {
        $this->queryParameters = $queryParameters;
        $this->accept = $accept;
    }
    use \Jane\Component\OpenApi3\Tests\Expected\WhitelistedPaths\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'GET';
    }
    public function getUri(): string
    {
        return '/labs/1/tweets';
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer): array
    {
        return [[], null];
    }
    public function getExtraHeaders(): array
    {
        if (empty($this->accept)) {
            return ['Accept' => 'application/json, application/problem+json'];
        }
        return $this->accept;
    }
    protected function getQueryOptionsResolver(): \Symfony\Component\OptionsResolver\OptionsResolver
    {
        $optionsResolver = parent::getQueryOptionsResolver();
        $optionsResolver->setDefined(['ids', 'format', 'tweet.format', 'user.format', 'place.format', 'expansions']);
        $optionsResolver->setRequired(['ids']);
        $optionsResolver->setDefaults([]);
        $optionsResolver->addAllowedTypes('ids', ['array']);
        $optionsResolver->addAllowedTypes('format', ['string']);
        $optionsResolver->addAllowedTypes('tweet.format', ['string']);
        $optionsResolver->addAllowedTypes('user.format', ['string']);
        $optionsResolver->addAllowedTypes('place.format', ['string']);
        $optionsResolver->addAllowedTypes('expansions', ['array']);
        return $optionsResolver;
    }
    protected function getQueryStyles(): array
    {
        return ['ids' => ['style' => 'form', 'explode' => false], 'expansions' => ['style' => 'form', 'explode' => false]];
    }
    /**
     * {@inheritdoc}
     *
     * @throws \Jane\Component\OpenApi3\Tests\Expected\WhitelistedPaths\Exception\FindTweetsByIdDefaultException
     * @throws \Jane\Component\OpenApi3\Tests\Expected\WhitelistedPaths\Exception\BadResponseException
     *
     * @return \Jane\Component\OpenApi3\Tests\Expected\WhitelistedPaths\Model\TweetLookupResponse|\Jane\Component\OpenApi3\Tests\Expected\WhitelistedPaths\Model\Error|\Jane\Component\OpenApi3\Tests\Expected\WhitelistedPaths\Model\GenericProblem|\Jane\Component\OpenApi3\Tests\Expected\WhitelistedPaths\Model\InvalidRequestProblem|\Jane\Component\OpenApi3\Tests\Expected\WhitelistedPaths\Model\ClientForbiddenProblem|\Jane\Component\OpenApi3\Tests\Expected\WhitelistedPaths\Model\ResourceNotFoundProblem|\Jane\Component\OpenApi3\Tests\Expected\WhitelistedPaths\Model\ResourceUnauthorizedProblem|\Jane\Component\OpenApi3\Tests\Expected\WhitelistedPaths\Model\DisallowedResourceProblem|\Jane\Component\OpenApi3\Tests\Expected\WhitelistedPaths\Model\UnsupportedAuthenticationProblem|\Jane\Component\OpenApi3\Tests\Expected\WhitelistedPaths\Model\UsageCapExceededProblem|\Jane\Component\OpenApi3\Tests\Expected\WhitelistedPaths\Model\ConnectionExceptionProblem|\Jane\Component\OpenApi3\Tests\Expected\WhitelistedPaths\Model\ClientDisconnectedProblem|\Jane\Component\OpenApi3\Tests\Expected\WhitelistedPaths\Model\OperationalDisconnectProblem|\Jane\Component\OpenApi3\Tests\Expected\WhitelistedPaths\Model\RulesCapProblem|\Jane\Component\OpenApi3\Tests\Expected\WhitelistedPaths\Model\InvalidRuleProblem
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if ($contentType !== null && (200 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            return $this->deserializeResponse($serializer, $body, 'Jane\Component\OpenApi3\Tests\Expected\WhitelistedPaths\Model\TweetLookupResponse', 'json');
        }
        if ($status >= 200 && $status < 300) {
            if (stripos(strtolower((string) $contentType), 'application/json') !== false) {
                return $this->deserializeResponse($serializer, $body, 'Jane\Component\OpenApi3\Tests\Expected\WhitelistedPaths\Model\Error', 'json');
            }
            if (stripos(strtolower((string) $contentType), 'application/problem+json') !== false) {
                try {
                    $decodedBody = json_decode($body, false, 512, JSON_THROW_ON_ERROR);
                    if (is_object($decodedBody)) {
                        switch ($decodedBody->type ?? null) {
                            case 'about:blank':
                                return $this->deserializeResponse($serializer, $body, 'Jane\Component\OpenApi3\Tests\Expected\WhitelistedPaths\Model\GenericProblem', 'json');
                            case 'https://api.twitter.com/labs/1/problems/invalid-request':
                                return $this->deserializeResponse($serializer, $body, 'Jane\Component\OpenApi3\Tests\Expected\WhitelistedPaths\Model\InvalidRequestProblem', 'json');
                            case 'https://api.twitter.com/labs/1/problems/client-forbidden':
                                return $this->deserializeResponse($serializer, $body, 'Jane\Component\OpenApi3\Tests\Expected\WhitelistedPaths\Model\ClientForbiddenProblem', 'json');
                            case 'https://api.twitter.com/labs/1/problems/resource-not-found':
                                return $this->deserializeResponse($serializer, $body, 'Jane\Component\OpenApi3\Tests\Expected\WhitelistedPaths\Model\ResourceNotFoundProblem', 'json');
                            case 'https://api.twitter.com/labs/1/problems/not-authorized-for-resource':
                                return $this->deserializeResponse($serializer, $body, 'Jane\Component\OpenApi3\Tests\Expected\WhitelistedPaths\Model\ResourceUnauthorizedProblem', 'json');
                            case 'https://api.twitter.com/labs/1/problems/disallowed-resource':
                                return $this->deserializeResponse($serializer, $body, 'Jane\Component\OpenApi3\Tests\Expected\WhitelistedPaths\Model\DisallowedResourceProblem', 'json');
                            case 'https://api.twitter.com/labs/1/problems/unsupported-authentication':
                                return $this->deserializeResponse($serializer, $body, 'Jane\Component\OpenApi3\Tests\Expected\WhitelistedPaths\Model\UnsupportedAuthenticationProblem', 'json');
                            case 'https://api.twitter.com/labs/1/problems/usage-capped':
                                return $this->deserializeResponse($serializer, $body, 'Jane\Component\OpenApi3\Tests\Expected\WhitelistedPaths\Model\UsageCapExceededProblem', 'json');
                            case 'https://api.twitter.com/labs/1/problems/streaming-connection':
                                return $this->deserializeResponse($serializer, $body, 'Jane\Component\OpenApi3\Tests\Expected\WhitelistedPaths\Model\ConnectionExceptionProblem', 'json');
                            case 'https://api.twitter.com/labs/1/problems/client-disconnected':
                                return $this->deserializeResponse($serializer, $body, 'Jane\Component\OpenApi3\Tests\Expected\WhitelistedPaths\Model\ClientDisconnectedProblem', 'json');
                            case 'https://api.twitter.com/labs/1/problems/operational-disconnect':
                                return $this->deserializeResponse($serializer, $body, 'Jane\Component\OpenApi3\Tests\Expected\WhitelistedPaths\Model\OperationalDisconnectProblem', 'json');
                            case 'https://api.twitter.com/labs/1/problems/rule-cap':
                                return $this->deserializeResponse($serializer, $body, 'Jane\Component\OpenApi3\Tests\Expected\WhitelistedPaths\Model\RulesCapProblem', 'json');
                            case 'https://api.twitter.com/labs/1/problems/invalid-rules':
                                return $this->deserializeResponse($serializer, $body, 'Jane\Component\OpenApi3\Tests\Expected\WhitelistedPaths\Model\InvalidRuleProblem', 'json');
                        }
                    }
                    return $decodedBody;
                } catch (\JsonException $jsonException) {
                    throw new \Jane\Component\JsonSchemaRuntime\Exception\MalformedJsonException('Malformed JSON response body.', 0, $jsonException);
                }
            }
        } else {
            if (stripos(strtolower((string) $contentType), 'application/json') !== false) {
                throw new \Jane\Component\OpenApi3\Tests\Expected\WhitelistedPaths\Exception\FindTweetsByIdDefaultException($this->deserializeResponse($serializer, $body, 'Jane\Component\OpenApi3\Tests\Expected\WhitelistedPaths\Model\Error', 'json'), $response);
            }
            if (stripos(strtolower((string) $contentType), 'application/problem+json') !== false) {
                try {
                    $decodedBody = json_decode($body, false, 512, JSON_THROW_ON_ERROR);
                    if (is_object($decodedBody)) {
                        switch ($decodedBody->type ?? null) {
                            case 'about:blank':
                                throw new \Jane\Component\OpenApi3\Tests\Expected\WhitelistedPaths\Exception\FindTweetsByIdDefaultException($this->deserializeResponse($serializer, $body, 'Jane\Component\OpenApi3\Tests\Expected\WhitelistedPaths\Model\GenericProblem', 'json'), $response);
                            case 'https://api.twitter.com/labs/1/problems/invalid-request':
                                throw new \Jane\Component\OpenApi3\Tests\Expected\WhitelistedPaths\Exception\FindTweetsByIdDefaultException($this->deserializeResponse($serializer, $body, 'Jane\Component\OpenApi3\Tests\Expected\WhitelistedPaths\Model\InvalidRequestProblem', 'json'), $response);
                            case 'https://api.twitter.com/labs/1/problems/client-forbidden':
                                throw new \Jane\Component\OpenApi3\Tests\Expected\WhitelistedPaths\Exception\FindTweetsByIdDefaultException($this->deserializeResponse($serializer, $body, 'Jane\Component\OpenApi3\Tests\Expected\WhitelistedPaths\Model\ClientForbiddenProblem', 'json'), $response);
                            case 'https://api.twitter.com/labs/1/problems/resource-not-found':
                                throw new \Jane\Component\OpenApi3\Tests\Expected\WhitelistedPaths\Exception\FindTweetsByIdDefaultException($this->deserializeResponse($serializer, $body, 'Jane\Component\OpenApi3\Tests\Expected\WhitelistedPaths\Model\ResourceNotFoundProblem', 'json'), $response);
                            case 'https://api.twitter.com/labs/1/problems/not-authorized-for-resource':
                                throw new \Jane\Component\OpenApi3\Tests\Expected\WhitelistedPaths\Exception\FindTweetsByIdDefaultException($this->deserializeResponse($serializer, $body, 'Jane\Component\OpenApi3\Tests\Expected\WhitelistedPaths\Model\ResourceUnauthorizedProblem', 'json'), $response);
                            case 'https://api.twitter.com/labs/1/problems/disallowed-resource':
                                throw new \Jane\Component\OpenApi3\Tests\Expected\WhitelistedPaths\Exception\FindTweetsByIdDefaultException($this->deserializeResponse($serializer, $body, 'Jane\Component\OpenApi3\Tests\Expected\WhitelistedPaths\Model\DisallowedResourceProblem', 'json'), $response);
                            case 'https://api.twitter.com/labs/1/problems/unsupported-authentication':
                                throw new \Jane\Component\OpenApi3\Tests\Expected\WhitelistedPaths\Exception\FindTweetsByIdDefaultException($this->deserializeResponse($serializer, $body, 'Jane\Component\OpenApi3\Tests\Expected\WhitelistedPaths\Model\UnsupportedAuthenticationProblem', 'json'), $response);
                            case 'https://api.twitter.com/labs/1/problems/usage-capped':
                                throw new \Jane\Component\OpenApi3\Tests\Expected\WhitelistedPaths\Exception\FindTweetsByIdDefaultException($this->deserializeResponse($serializer, $body, 'Jane\Component\OpenApi3\Tests\Expected\WhitelistedPaths\Model\UsageCapExceededProblem', 'json'), $response);
                            case 'https://api.twitter.com/labs/1/problems/streaming-connection':
                                throw new \Jane\Component\OpenApi3\Tests\Expected\WhitelistedPaths\Exception\FindTweetsByIdDefaultException($this->deserializeResponse($serializer, $body, 'Jane\Component\OpenApi3\Tests\Expected\WhitelistedPaths\Model\ConnectionExceptionProblem', 'json'), $response);
                            case 'https://api.twitter.com/labs/1/problems/client-disconnected':
                                throw new \Jane\Component\OpenApi3\Tests\Expected\WhitelistedPaths\Exception\FindTweetsByIdDefaultException($this->deserializeResponse($serializer, $body, 'Jane\Component\OpenApi3\Tests\Expected\WhitelistedPaths\Model\ClientDisconnectedProblem', 'json'), $response);
                            case 'https://api.twitter.com/labs/1/problems/operational-disconnect':
                                throw new \Jane\Component\OpenApi3\Tests\Expected\WhitelistedPaths\Exception\FindTweetsByIdDefaultException($this->deserializeResponse($serializer, $body, 'Jane\Component\OpenApi3\Tests\Expected\WhitelistedPaths\Model\OperationalDisconnectProblem', 'json'), $response);
                            case 'https://api.twitter.com/labs/1/problems/rule-cap':
                                throw new \Jane\Component\OpenApi3\Tests\Expected\WhitelistedPaths\Exception\FindTweetsByIdDefaultException($this->deserializeResponse($serializer, $body, 'Jane\Component\OpenApi3\Tests\Expected\WhitelistedPaths\Model\RulesCapProblem', 'json'), $response);
                            case 'https://api.twitter.com/labs/1/problems/invalid-rules':
                                throw new \Jane\Component\OpenApi3\Tests\Expected\WhitelistedPaths\Exception\FindTweetsByIdDefaultException($this->deserializeResponse($serializer, $body, 'Jane\Component\OpenApi3\Tests\Expected\WhitelistedPaths\Model\InvalidRuleProblem', 'json'), $response);
                        }
                    }
                    throw new \Jane\Component\OpenApi3\Tests\Expected\WhitelistedPaths\Exception\FindTweetsByIdDefaultException($this->deserializeResponse($serializer, $body, 'Jane\Component\OpenApi3\Tests\Expected\WhitelistedPaths\Model\GenericProblem', 'json'), $response);
                } catch (\JsonException $jsonException) {
                    throw new \Jane\Component\JsonSchemaRuntime\Exception\MalformedJsonException('Malformed JSON response body.', 0, $jsonException);
                }
            }
            throw new \Jane\Component\OpenApi3\Tests\Expected\WhitelistedPaths\Exception\FindTweetsByIdDefaultException(null, $response);
        }
        throw new \Jane\Component\OpenApi3\Tests\Expected\WhitelistedPaths\Exception\BadResponseException($status, $body, $response);
    }
    public function getAuthenticationScopes(): array
    {
        return [];
    }
    public function getFetchMode(): string
    {
        return \Jane\Component\OpenApiRuntime\Client\FetchMode::Lazy->value;
    }
    public function getTargetClass(): ?string
    {
        return null;
    }
}