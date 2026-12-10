<?php

namespace Jane\OpenApi3\Tests\Expected\WhitelistedPathsArrayNotation\Endpoint;

class FindTweetsById extends \Jane\OpenApi3\Tests\Expected\WhitelistedPathsArrayNotation\Runtime\Client\BaseEndpoint implements \Jane\OpenApi3\Tests\Expected\WhitelistedPathsArrayNotation\Runtime\Client\Endpoint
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
    use \Jane\OpenApi3\Tests\Expected\WhitelistedPathsArrayNotation\Runtime\Client\EndpointTrait;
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
     * @throws \Jane\OpenApi3\Tests\Expected\WhitelistedPathsArrayNotation\Exception\FindTweetsByIdDefaultException
     * @throws \Jane\OpenApi3\Tests\Expected\WhitelistedPathsArrayNotation\Exception\BadResponseException
     *
     * @return \Jane\OpenApi3\Tests\Expected\WhitelistedPathsArrayNotation\Model\TweetLookupResponse|\Jane\OpenApi3\Tests\Expected\WhitelistedPathsArrayNotation\Model\Error|\Jane\OpenApi3\Tests\Expected\WhitelistedPathsArrayNotation\Model\GenericProblem|\Jane\OpenApi3\Tests\Expected\WhitelistedPathsArrayNotation\Model\InvalidRequestProblem|\Jane\OpenApi3\Tests\Expected\WhitelistedPathsArrayNotation\Model\ClientForbiddenProblem|\Jane\OpenApi3\Tests\Expected\WhitelistedPathsArrayNotation\Model\ResourceNotFoundProblem|\Jane\OpenApi3\Tests\Expected\WhitelistedPathsArrayNotation\Model\ResourceUnauthorizedProblem|\Jane\OpenApi3\Tests\Expected\WhitelistedPathsArrayNotation\Model\DisallowedResourceProblem|\Jane\OpenApi3\Tests\Expected\WhitelistedPathsArrayNotation\Model\UnsupportedAuthenticationProblem|\Jane\OpenApi3\Tests\Expected\WhitelistedPathsArrayNotation\Model\UsageCapExceededProblem|\Jane\OpenApi3\Tests\Expected\WhitelistedPathsArrayNotation\Model\ConnectionExceptionProblem|\Jane\OpenApi3\Tests\Expected\WhitelistedPathsArrayNotation\Model\ClientDisconnectedProblem|\Jane\OpenApi3\Tests\Expected\WhitelistedPathsArrayNotation\Model\OperationalDisconnectProblem|\Jane\OpenApi3\Tests\Expected\WhitelistedPathsArrayNotation\Model\RulesCapProblem|\Jane\OpenApi3\Tests\Expected\WhitelistedPathsArrayNotation\Model\InvalidRuleProblem
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if ($contentType !== null && (200 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            return $this->deserializeResponse($serializer, $body, 'Jane\OpenApi3\Tests\Expected\WhitelistedPathsArrayNotation\Model\TweetLookupResponse', 'json');
        }
        if ($status >= 200 && $status < 300) {
            if (stripos(strtolower((string) $contentType), 'application/json') !== false) {
                return $this->deserializeResponse($serializer, $body, 'Jane\OpenApi3\Tests\Expected\WhitelistedPathsArrayNotation\Model\Error', 'json');
            }
            if (stripos(strtolower((string) $contentType), 'application/problem+json') !== false) {
                try {
                    $decodedBody = json_decode($body, false, 512, JSON_THROW_ON_ERROR);
                    if (is_object($decodedBody)) {
                        switch ($decodedBody->type ?? null) {
                            case 'about:blank':
                                return $this->deserializeResponse($serializer, $body, 'Jane\OpenApi3\Tests\Expected\WhitelistedPathsArrayNotation\Model\GenericProblem', 'json');
                            case 'https://api.twitter.com/labs/1/problems/invalid-request':
                                return $this->deserializeResponse($serializer, $body, 'Jane\OpenApi3\Tests\Expected\WhitelistedPathsArrayNotation\Model\InvalidRequestProblem', 'json');
                            case 'https://api.twitter.com/labs/1/problems/client-forbidden':
                                return $this->deserializeResponse($serializer, $body, 'Jane\OpenApi3\Tests\Expected\WhitelistedPathsArrayNotation\Model\ClientForbiddenProblem', 'json');
                            case 'https://api.twitter.com/labs/1/problems/resource-not-found':
                                return $this->deserializeResponse($serializer, $body, 'Jane\OpenApi3\Tests\Expected\WhitelistedPathsArrayNotation\Model\ResourceNotFoundProblem', 'json');
                            case 'https://api.twitter.com/labs/1/problems/not-authorized-for-resource':
                                return $this->deserializeResponse($serializer, $body, 'Jane\OpenApi3\Tests\Expected\WhitelistedPathsArrayNotation\Model\ResourceUnauthorizedProblem', 'json');
                            case 'https://api.twitter.com/labs/1/problems/disallowed-resource':
                                return $this->deserializeResponse($serializer, $body, 'Jane\OpenApi3\Tests\Expected\WhitelistedPathsArrayNotation\Model\DisallowedResourceProblem', 'json');
                            case 'https://api.twitter.com/labs/1/problems/unsupported-authentication':
                                return $this->deserializeResponse($serializer, $body, 'Jane\OpenApi3\Tests\Expected\WhitelistedPathsArrayNotation\Model\UnsupportedAuthenticationProblem', 'json');
                            case 'https://api.twitter.com/labs/1/problems/usage-capped':
                                return $this->deserializeResponse($serializer, $body, 'Jane\OpenApi3\Tests\Expected\WhitelistedPathsArrayNotation\Model\UsageCapExceededProblem', 'json');
                            case 'https://api.twitter.com/labs/1/problems/streaming-connection':
                                return $this->deserializeResponse($serializer, $body, 'Jane\OpenApi3\Tests\Expected\WhitelistedPathsArrayNotation\Model\ConnectionExceptionProblem', 'json');
                            case 'https://api.twitter.com/labs/1/problems/client-disconnected':
                                return $this->deserializeResponse($serializer, $body, 'Jane\OpenApi3\Tests\Expected\WhitelistedPathsArrayNotation\Model\ClientDisconnectedProblem', 'json');
                            case 'https://api.twitter.com/labs/1/problems/operational-disconnect':
                                return $this->deserializeResponse($serializer, $body, 'Jane\OpenApi3\Tests\Expected\WhitelistedPathsArrayNotation\Model\OperationalDisconnectProblem', 'json');
                            case 'https://api.twitter.com/labs/1/problems/rule-cap':
                                return $this->deserializeResponse($serializer, $body, 'Jane\OpenApi3\Tests\Expected\WhitelistedPathsArrayNotation\Model\RulesCapProblem', 'json');
                            case 'https://api.twitter.com/labs/1/problems/invalid-rules':
                                return $this->deserializeResponse($serializer, $body, 'Jane\OpenApi3\Tests\Expected\WhitelistedPathsArrayNotation\Model\InvalidRuleProblem', 'json');
                        }
                    }
                    return $decodedBody;
                } catch (\JsonException $jsonException) {
                    throw new \Jane\Component\JsonSchemaRuntime\Exception\MalformedJsonException('Malformed JSON response body.', 0, $jsonException);
                }
            }
        } else {
            if (stripos(strtolower((string) $contentType), 'application/json') !== false) {
                throw new \Jane\OpenApi3\Tests\Expected\WhitelistedPathsArrayNotation\Exception\FindTweetsByIdDefaultException($this->deserializeResponse($serializer, $body, 'Jane\OpenApi3\Tests\Expected\WhitelistedPathsArrayNotation\Model\Error', 'json'), $response);
            }
            if (stripos(strtolower((string) $contentType), 'application/problem+json') !== false) {
                try {
                    $decodedBody = json_decode($body, false, 512, JSON_THROW_ON_ERROR);
                    if (is_object($decodedBody)) {
                        switch ($decodedBody->type ?? null) {
                            case 'about:blank':
                                throw new \Jane\OpenApi3\Tests\Expected\WhitelistedPathsArrayNotation\Exception\FindTweetsByIdDefaultException($this->deserializeResponse($serializer, $body, 'Jane\OpenApi3\Tests\Expected\WhitelistedPathsArrayNotation\Model\GenericProblem', 'json'), $response);
                            case 'https://api.twitter.com/labs/1/problems/invalid-request':
                                throw new \Jane\OpenApi3\Tests\Expected\WhitelistedPathsArrayNotation\Exception\FindTweetsByIdDefaultException($this->deserializeResponse($serializer, $body, 'Jane\OpenApi3\Tests\Expected\WhitelistedPathsArrayNotation\Model\InvalidRequestProblem', 'json'), $response);
                            case 'https://api.twitter.com/labs/1/problems/client-forbidden':
                                throw new \Jane\OpenApi3\Tests\Expected\WhitelistedPathsArrayNotation\Exception\FindTweetsByIdDefaultException($this->deserializeResponse($serializer, $body, 'Jane\OpenApi3\Tests\Expected\WhitelistedPathsArrayNotation\Model\ClientForbiddenProblem', 'json'), $response);
                            case 'https://api.twitter.com/labs/1/problems/resource-not-found':
                                throw new \Jane\OpenApi3\Tests\Expected\WhitelistedPathsArrayNotation\Exception\FindTweetsByIdDefaultException($this->deserializeResponse($serializer, $body, 'Jane\OpenApi3\Tests\Expected\WhitelistedPathsArrayNotation\Model\ResourceNotFoundProblem', 'json'), $response);
                            case 'https://api.twitter.com/labs/1/problems/not-authorized-for-resource':
                                throw new \Jane\OpenApi3\Tests\Expected\WhitelistedPathsArrayNotation\Exception\FindTweetsByIdDefaultException($this->deserializeResponse($serializer, $body, 'Jane\OpenApi3\Tests\Expected\WhitelistedPathsArrayNotation\Model\ResourceUnauthorizedProblem', 'json'), $response);
                            case 'https://api.twitter.com/labs/1/problems/disallowed-resource':
                                throw new \Jane\OpenApi3\Tests\Expected\WhitelistedPathsArrayNotation\Exception\FindTweetsByIdDefaultException($this->deserializeResponse($serializer, $body, 'Jane\OpenApi3\Tests\Expected\WhitelistedPathsArrayNotation\Model\DisallowedResourceProblem', 'json'), $response);
                            case 'https://api.twitter.com/labs/1/problems/unsupported-authentication':
                                throw new \Jane\OpenApi3\Tests\Expected\WhitelistedPathsArrayNotation\Exception\FindTweetsByIdDefaultException($this->deserializeResponse($serializer, $body, 'Jane\OpenApi3\Tests\Expected\WhitelistedPathsArrayNotation\Model\UnsupportedAuthenticationProblem', 'json'), $response);
                            case 'https://api.twitter.com/labs/1/problems/usage-capped':
                                throw new \Jane\OpenApi3\Tests\Expected\WhitelistedPathsArrayNotation\Exception\FindTweetsByIdDefaultException($this->deserializeResponse($serializer, $body, 'Jane\OpenApi3\Tests\Expected\WhitelistedPathsArrayNotation\Model\UsageCapExceededProblem', 'json'), $response);
                            case 'https://api.twitter.com/labs/1/problems/streaming-connection':
                                throw new \Jane\OpenApi3\Tests\Expected\WhitelistedPathsArrayNotation\Exception\FindTweetsByIdDefaultException($this->deserializeResponse($serializer, $body, 'Jane\OpenApi3\Tests\Expected\WhitelistedPathsArrayNotation\Model\ConnectionExceptionProblem', 'json'), $response);
                            case 'https://api.twitter.com/labs/1/problems/client-disconnected':
                                throw new \Jane\OpenApi3\Tests\Expected\WhitelistedPathsArrayNotation\Exception\FindTweetsByIdDefaultException($this->deserializeResponse($serializer, $body, 'Jane\OpenApi3\Tests\Expected\WhitelistedPathsArrayNotation\Model\ClientDisconnectedProblem', 'json'), $response);
                            case 'https://api.twitter.com/labs/1/problems/operational-disconnect':
                                throw new \Jane\OpenApi3\Tests\Expected\WhitelistedPathsArrayNotation\Exception\FindTweetsByIdDefaultException($this->deserializeResponse($serializer, $body, 'Jane\OpenApi3\Tests\Expected\WhitelistedPathsArrayNotation\Model\OperationalDisconnectProblem', 'json'), $response);
                            case 'https://api.twitter.com/labs/1/problems/rule-cap':
                                throw new \Jane\OpenApi3\Tests\Expected\WhitelistedPathsArrayNotation\Exception\FindTweetsByIdDefaultException($this->deserializeResponse($serializer, $body, 'Jane\OpenApi3\Tests\Expected\WhitelistedPathsArrayNotation\Model\RulesCapProblem', 'json'), $response);
                            case 'https://api.twitter.com/labs/1/problems/invalid-rules':
                                throw new \Jane\OpenApi3\Tests\Expected\WhitelistedPathsArrayNotation\Exception\FindTweetsByIdDefaultException($this->deserializeResponse($serializer, $body, 'Jane\OpenApi3\Tests\Expected\WhitelistedPathsArrayNotation\Model\InvalidRuleProblem', 'json'), $response);
                        }
                    }
                    throw new \Jane\OpenApi3\Tests\Expected\WhitelistedPathsArrayNotation\Exception\FindTweetsByIdDefaultException($this->deserializeResponse($serializer, $body, 'Jane\OpenApi3\Tests\Expected\WhitelistedPathsArrayNotation\Model\GenericProblem', 'json'), $response);
                } catch (\JsonException $jsonException) {
                    throw new \Jane\Component\JsonSchemaRuntime\Exception\MalformedJsonException('Malformed JSON response body.', 0, $jsonException);
                }
            }
            throw new \Jane\OpenApi3\Tests\Expected\WhitelistedPathsArrayNotation\Exception\FindTweetsByIdDefaultException(null, $response);
        }
        throw new \Jane\OpenApi3\Tests\Expected\WhitelistedPathsArrayNotation\Exception\BadResponseException($status, $body, $response);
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