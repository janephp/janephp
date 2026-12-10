<?php

namespace Jane\Component\OpenApi31\Tests\Expected\CorpusMagoFindings\Endpoint;

class CreateInvite extends \Jane\Component\OpenApi31\Tests\Expected\CorpusMagoFindings\Runtime\Client\BaseEndpoint implements \Jane\Component\OpenApi31\Tests\Expected\CorpusMagoFindings\Runtime\Client\Endpoint
{
    /**
     * @param \Jane\Component\OpenApi31\Tests\Expected\CorpusMagoFindings\Model\GroupInvite|\Jane\Component\OpenApi31\Tests\Expected\CorpusMagoFindings\Model\GuildInvite|array|\Jane\Component\OpenApi31\Tests\Expected\CorpusMagoFindings\Model\InviteUpload $requestBody
     * @param string|null $contentType Content-Type of the request body application/json|application/x-www-form-urlencoded|multipart/form-data, null for the first one the body matches
     */
    public function __construct($requestBody, ?string $contentType = null)
    {
        $this->body = $requestBody;
        $this->requestContentType = $this->chooseRequestContentType($contentType, ['application/json', 'application/x-www-form-urlencoded', 'multipart/form-data']);
    }
    use \Jane\Component\OpenApi31\Tests\Expected\CorpusMagoFindings\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'POST';
    }
    public function getUri(): string
    {
        return '/invites';
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer): array
    {
        if ((null === $this->requestContentType || 'application/json' === $this->requestContentType) && ($this->body instanceof \Jane\Component\OpenApi31\Tests\Expected\CorpusMagoFindings\Model\GroupInvite || $this->body instanceof \Jane\Component\OpenApi31\Tests\Expected\CorpusMagoFindings\Model\GuildInvite || is_array($this->body))) {
            return [['Content-Type' => ['application/json']], \Jane\Component\OpenApi31\Tests\Expected\CorpusMagoFindings\Runtime\Client\JsonPayload::encode($serializer, $this->body)];
        }
        if ((null === $this->requestContentType || 'application/x-www-form-urlencoded' === $this->requestContentType) && ($this->body instanceof \Jane\Component\OpenApi31\Tests\Expected\CorpusMagoFindings\Model\GroupInvite || $this->body instanceof \Jane\Component\OpenApi31\Tests\Expected\CorpusMagoFindings\Model\GuildInvite || is_array($this->body))) {
            return $this->getFormEncodedBody($serializer, 'application/x-www-form-urlencoded');
        }
        if ((null === $this->requestContentType || 'multipart/form-data' === $this->requestContentType) && $this->body instanceof \Jane\Component\OpenApi31\Tests\Expected\CorpusMagoFindings\Model\InviteUpload) {
            return $this->getMultipartEncodedBody($serializer, ['session' => ['headers' => ['Content-Type' => 'application/json']]]);
        }
        if (null !== $this->requestContentType && null !== $this->body) {
            throw new \InvalidArgumentException(\sprintf('The request body does not match the schema of its "%s" content type.', $this->requestContentType));
        }
        return [[], null];
    }
    public function getExtraHeaders(): array
    {
        return ['Accept' => ['application/json']];
    }
    /**
     * {@inheritdoc}
     *
     * @throws \Jane\Component\OpenApi31\Tests\Expected\CorpusMagoFindings\Exception\BadResponseException
     *
     * @return \Jane\Component\OpenApi31\Tests\Expected\CorpusMagoFindings\Model\Reactions
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if ($contentType !== null && (200 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            return $this->deserializeResponse($serializer, $body, 'Jane\Component\OpenApi31\Tests\Expected\CorpusMagoFindings\Model\Reactions', 'json');
        }
        throw new \Jane\Component\OpenApi31\Tests\Expected\CorpusMagoFindings\Exception\BadResponseException($status, $body, $response);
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