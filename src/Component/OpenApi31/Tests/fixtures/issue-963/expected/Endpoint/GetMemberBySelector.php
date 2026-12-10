<?php

namespace Jane\Component\OpenApi31\Tests\Expected\Issue963\Endpoint;

class GetMemberBySelector extends \Jane\Component\OpenApi31\Tests\Expected\Issue963\Runtime\Client\BaseEndpoint implements \Jane\Component\OpenApi31\Tests\Expected\Issue963\Runtime\Client\Endpoint
{
    protected $selector;
    protected $accept;
    /**
     * Obtenir la fiche d'un adhérent
     * @param string $selector
     * @param array $accept Accept content header application/json|application/json;schema=member-details
     */
    public function __construct(string $selector, array $accept = [])
    {
        $this->selector = $selector;
        $this->accept = $accept;
    }
    use \Jane\Component\OpenApi31\Tests\Expected\Issue963\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'GET';
    }
    public function getUri(): string
    {
        return str_replace(['{selector}'], [rawurlencode($this->selector)], '/members/{selector}');
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer): array
    {
        return [[], null];
    }
    public function getExtraHeaders(): array
    {
        if (empty($this->accept)) {
            return ['Accept' => 'application/json, application/json;schema=member-details'];
        }
        return $this->accept;
    }
    /**
     * {@inheritdoc}
     *
     * @throws \Jane\Component\OpenApi31\Tests\Expected\Issue963\Exception\GetMemberBySelectorDefaultException
     * @throws \Jane\Component\OpenApi31\Tests\Expected\Issue963\Exception\BadResponseException
     *
     * @return \Jane\Component\OpenApi31\Tests\Expected\Issue963\Model\MemberDetails|\Jane\Component\OpenApi31\Tests\Expected\Issue963\Model\RequestError
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if ($contentType !== null && (200 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            return $this->deserializeResponse($serializer, $body, 'Jane\Component\OpenApi31\Tests\Expected\Issue963\Model\MemberDetails', 'json');
        }
        if ($status >= 200 && $status < 300) {
            if (stripos(strtolower((string) $contentType), 'application/json') !== false) {
                return $this->deserializeResponse($serializer, $body, 'Jane\Component\OpenApi31\Tests\Expected\Issue963\Model\RequestError', 'json');
            }
        } else {
            if (stripos(strtolower((string) $contentType), 'application/json') !== false) {
                throw new \Jane\Component\OpenApi31\Tests\Expected\Issue963\Exception\GetMemberBySelectorDefaultException($this->deserializeResponse($serializer, $body, 'Jane\Component\OpenApi31\Tests\Expected\Issue963\Model\RequestError', 'json'), $response);
            }
            throw new \Jane\Component\OpenApi31\Tests\Expected\Issue963\Exception\GetMemberBySelectorDefaultException(null, $response);
        }
        throw new \Jane\Component\OpenApi31\Tests\Expected\Issue963\Exception\BadResponseException($status, $body, $response);
    }
    public function getAuthenticationScopes(): array
    {
        return [['bearerAuth']];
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