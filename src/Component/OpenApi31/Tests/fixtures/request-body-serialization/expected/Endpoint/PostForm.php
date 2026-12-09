<?php

namespace Jane\Component\OpenApi31\Tests\Expected\RequestBodySerialization\Endpoint;

class PostForm extends \Jane\Component\OpenApi31\Tests\Expected\RequestBodySerialization\Runtime\Client\BaseEndpoint implements \Jane\Component\OpenApi31\Tests\Expected\RequestBodySerialization\Runtime\Client\Endpoint
{
    /**
     * @param \Jane\Component\OpenApi31\Tests\Expected\RequestBodySerialization\Model\FormPostBody $requestBody
     */
    public function __construct(\Jane\Component\OpenApi31\Tests\Expected\RequestBodySerialization\Model\FormPostBody $requestBody)
    {
        $this->body = $requestBody;
    }
    use \Jane\Component\OpenApi31\Tests\Expected\RequestBodySerialization\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'POST';
    }
    public function getUri(): string
    {
        return '/form';
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer): array
    {
        if ($this->body instanceof \Jane\Component\OpenApi31\Tests\Expected\RequestBodySerialization\Model\FormPostBody) {
            return $this->getFormEncodedBody($serializer, 'application/x-www-form-urlencoded', ['exploded' => ['style' => 'form', 'explode' => true, 'allowReserved' => false], 'piped' => ['style' => 'pipeDelimited', 'explode' => false, 'allowReserved' => false], 'filter' => ['style' => 'deepObject', 'explode' => true, 'allowReserved' => false], 'meta' => ['contentType' => 'application/json']]);
        }
        return [[], null];
    }
    /**
     * {@inheritdoc}
     *
     * @throws \Jane\Component\OpenApi31\Tests\Expected\RequestBodySerialization\Exception\BadResponseException
     *
     * @return null
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if (204 === $status) {
            return null;
        }
        throw new \Jane\Component\OpenApi31\Tests\Expected\RequestBodySerialization\Exception\BadResponseException($status, $body, $response);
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