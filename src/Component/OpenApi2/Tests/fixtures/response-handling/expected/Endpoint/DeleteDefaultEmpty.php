<?php

namespace Jane\Component\OpenApi2\Tests\Expected\ResponseHandling\Endpoint;

class DeleteDefaultEmpty extends \Jane\Component\OpenApi2\Tests\Expected\ResponseHandling\Runtime\Client\BaseEndpoint implements \Jane\Component\OpenApi2\Tests\Expected\ResponseHandling\Runtime\Client\Endpoint
{
    use \Jane\Component\OpenApi2\Tests\Expected\ResponseHandling\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'DELETE';
    }
    public function getUri(): string
    {
        return '/default-empty';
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
     * @throws \Jane\Component\OpenApi2\Tests\Expected\ResponseHandling\Exception\DeleteDefaultEmptyDefaultException
     *
     * @return null
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if ($status >= 200 && $status < 300) {
            return null;
        } else {
            throw new \Jane\Component\OpenApi2\Tests\Expected\ResponseHandling\Exception\DeleteDefaultEmptyDefaultException($body, $response);
        }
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