<?php

namespace Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Endpoint;

class GrantPost extends \Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Runtime\Client\BaseEndpoint implements \Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Runtime\Client\Endpoint
{
    use \Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'POST';
    }
    public function getUri(): string
    {
        return '/grant';
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer): array
    {
        return [[], null];
    }
    public function getExtraHeaders(): array
    {
        return ['Accept' => ['application/json']];
    }
    /**
     * {@inheritdoc}
     *
     * @throws \Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Exception\BadResponseException
     *
     * @return \Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Model\GrantPostResponse200AnyOf0|\Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Model\GrantPostResponse200AnyOf1
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if ($contentType !== null && (200 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            try {
                $decodedBody = json_decode($body, false, 512, JSON_THROW_ON_ERROR);
                if (is_object($decodedBody)) {
                    switch ($decodedBody->token_type ?? null) {
                        case 'bearer':
                            return $this->deserializeResponse($serializer, $body, 'Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Model\GrantPostResponse200AnyOf0', 'json');
                        case 'mac':
                            return $this->deserializeResponse($serializer, $body, 'Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Model\GrantPostResponse200AnyOf1', 'json');
                    }
                }
                return $decodedBody;
            } catch (\JsonException $jsonException) {
                throw new \Jane\Component\JsonSchemaRuntime\Exception\MalformedJsonException('Malformed JSON response body.', 0, $jsonException);
            }
        }
        throw new \Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Exception\BadResponseException($status, $body, $response);
    }
    public function getAuthenticationScopes(): array
    {
        return [];
    }
    public function getFetchMode(): string
    {
        return \Jane\Component\OpenApiRuntime\Client\FetchMode::Eager->value;
    }
    public function getTargetClass(): ?string
    {
        return null;
    }
}