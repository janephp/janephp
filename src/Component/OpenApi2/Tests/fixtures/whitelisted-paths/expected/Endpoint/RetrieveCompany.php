<?php

namespace Jane\OpenApi2\Tests\Expected\WhitelistedPaths\Endpoint;

class RetrieveCompany extends \Jane\OpenApi2\Tests\Expected\WhitelistedPaths\Runtime\Client\BaseEndpoint implements \Jane\OpenApi2\Tests\Expected\WhitelistedPaths\Runtime\Client\Endpoint
{
    use \Jane\OpenApi2\Tests\Expected\WhitelistedPaths\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'GET';
    }
    public function getUri(): string
    {
        return '/company';
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer): array
    {
        return [[], null];
    }
    /**
     * {@inheritdoc}
     *
     * @throws \Jane\OpenApi2\Tests\Expected\WhitelistedPaths\Exception\RetrieveCompanyDefaultException
     *
     * @return \Jane\OpenApi2\Tests\Expected\WhitelistedPaths\Model\Company|\Jane\OpenApi2\Tests\Expected\WhitelistedPaths\Model\Error
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if (200 === $status) {
            return $this->deserializeResponse($serializer, $body, 'Jane\OpenApi2\Tests\Expected\WhitelistedPaths\Model\Company', 'json');
        }
        if ($status >= 200 && $status < 300) {
            return $this->deserializeResponse($serializer, $body, 'Jane\OpenApi2\Tests\Expected\WhitelistedPaths\Model\Error', 'json');
        } else {
            if ('' !== $body && stripos(strtolower((string) $contentType), 'json') !== false) {
                throw new \Jane\OpenApi2\Tests\Expected\WhitelistedPaths\Exception\RetrieveCompanyDefaultException($this->deserializeResponse($serializer, $body, 'Jane\OpenApi2\Tests\Expected\WhitelistedPaths\Model\Error', 'json'), $response);
            }
            throw new \Jane\OpenApi2\Tests\Expected\WhitelistedPaths\Exception\RetrieveCompanyDefaultException(null, $response);
        }
    }
    public function getAuthenticationScopes(): array
    {
        return [['BearerAuth', 'AccountAuth']];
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