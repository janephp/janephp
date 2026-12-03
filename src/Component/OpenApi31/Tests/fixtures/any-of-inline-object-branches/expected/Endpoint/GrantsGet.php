<?php

namespace Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Endpoint;

class GrantsGet extends \Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Runtime\Client\BaseEndpoint implements \Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Runtime\Client\Endpoint
{
    use \Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'GET';
    }
    public function getUri(): string
    {
        return '/grants';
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
     * @return (\Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Model\GrantsGetResponse200ItemAnyOf0|\Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Model\GrantsGetResponse200ItemAnyOf1)[]
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if ($contentType !== null && (200 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            try {
                $decodedBody = json_decode($body, false, 512, JSON_THROW_ON_ERROR);
                if (is_array($decodedBody)) {
                    foreach ($decodedBody as $key => $item) {
                        if (is_object($item)) {
                            switch ($item->token_type ?? null) {
                                case 'bearer':
                                    $decodedBody[$key] = $serializer->deserialize(json_encode($item, JSON_THROW_ON_ERROR | JSON_PRESERVE_ZERO_FRACTION), 'Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Model\GrantsGetResponse200ItemAnyOf0', 'json');
                                    break;
                                case 'mac':
                                    $decodedBody[$key] = $serializer->deserialize(json_encode($item, JSON_THROW_ON_ERROR | JSON_PRESERVE_ZERO_FRACTION), 'Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Model\GrantsGetResponse200ItemAnyOf1', 'json');
                                    break;
                            }
                        }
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
        return \Jane\Component\OpenApiRuntime\Client\FetchMode::Lazy->value;
    }
    public function getTargetClass(): ?string
    {
        return null;
    }
}