<?php

namespace Jane\Component\OpenApi31\Tests\Expected\NamingCollisions\Endpoint;

class PostReserved extends \Jane\Component\OpenApi31\Tests\Expected\NamingCollisions\Runtime\Client\BaseEndpoint implements \Jane\Component\OpenApi31\Tests\Expected\NamingCollisions\Runtime\Client\Endpoint
{
    protected $queryParameters2;
    protected $headerParameters2;
    protected $body2;
    protected $accept2;
    protected $requestBody;
    protected $accept;
    /**
     * @param string $queryParameters2
     * @param string $headerParameters2
     * @param string $body
     * @param string $accept2
     * @param string $requestBody2
     * @param null|\Jane\Component\OpenApi31\Tests\Expected\NamingCollisions\Model\FooBar $requestBody
     * @param array{
     *    "limit"?: int,
     * } $queryParameters
     * @param array{
     *    "X-Trace"?: string,
     * } $headerParameters
     * @param array $accept Accept content header application/json|application/xml
     */
    public function __construct(string $queryParameters2, string $headerParameters2, string $body, string $accept2, string $requestBody2, ?\Jane\Component\OpenApi31\Tests\Expected\NamingCollisions\Model\FooBar $requestBody = null, array $queryParameters = [], array $headerParameters = [], array $accept = [])
    {
        $this->queryParameters2 = $queryParameters2;
        $this->headerParameters2 = $headerParameters2;
        $this->body2 = $body;
        $this->accept2 = $accept2;
        $this->requestBody = $requestBody2;
        $this->body = $requestBody;
        $this->queryParameters = $queryParameters;
        $this->headerParameters = $headerParameters;
        $this->accept = $accept;
    }
    use \Jane\Component\OpenApi31\Tests\Expected\NamingCollisions\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'POST';
    }
    public function getUri(): string
    {
        return str_replace(['{queryParameters}', '{headerParameters}', '{body}', '{accept}', '{requestBody}'], [rawurlencode($this->queryParameters2), rawurlencode($this->headerParameters2), rawurlencode($this->body2), rawurlencode($this->accept2), rawurlencode($this->requestBody)], '/reserved/{queryParameters}/{headerParameters}/{body}/{accept}/{requestBody}');
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer): array
    {
        if ($this->body instanceof \Jane\Component\OpenApi31\Tests\Expected\NamingCollisions\Model\FooBar) {
            return [['Content-Type' => ['application/json']], \Jane\Component\OpenApi31\Tests\Expected\NamingCollisions\Runtime\Client\JsonPayload::encode($serializer, $this->body)];
        }
        return [[], null];
    }
    public function getExtraHeaders(): array
    {
        if (empty($this->accept)) {
            return ['Accept' => 'application/json, application/xml'];
        }
        return $this->accept;
    }
    protected function getQueryOptionsResolver(): \Symfony\Component\OptionsResolver\OptionsResolver
    {
        $optionsResolver = parent::getQueryOptionsResolver();
        $optionsResolver->setDefined(['limit']);
        $optionsResolver->setRequired([]);
        $optionsResolver->setDefaults([]);
        $optionsResolver->addAllowedTypes('limit', ['int']);
        return $optionsResolver;
    }
    protected function getHeadersOptionsResolver(): \Symfony\Component\OptionsResolver\OptionsResolver
    {
        $optionsResolver = parent::getHeadersOptionsResolver();
        $optionsResolver->setDefined(['X-Trace']);
        $optionsResolver->setRequired([]);
        $optionsResolver->setDefaults([]);
        $optionsResolver->addAllowedTypes('X-Trace', ['string']);
        return $optionsResolver;
    }
    /**
     * {@inheritdoc}
     *
     * @throws \Jane\Component\OpenApi31\Tests\Expected\NamingCollisions\Exception\BadResponseException
     *
     * @return \Jane\Component\OpenApi31\Tests\Expected\NamingCollisions\Model\FooBar|string
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if (200 === $status) {
            if (stripos(strtolower((string) $contentType), 'application/json') !== false) {
                return $this->deserializeResponse($serializer, $body, 'Jane\Component\OpenApi31\Tests\Expected\NamingCollisions\Model\FooBar', 'json');
            }
            if (stripos(strtolower((string) $contentType), 'application/xml') !== false) {
                return $body;
            }
        }
        throw new \Jane\Component\OpenApi31\Tests\Expected\NamingCollisions\Exception\BadResponseException($status, $body, $response);
    }
    public function getAuthenticationScopes(): array
    {
        return [['api-key'], ['api_key']];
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