<?php

namespace Gounlaf\JanephpBug\Endpoint;

class PatchEntity extends \Gounlaf\JanephpBug\Runtime\Client\BaseEndpoint implements \Gounlaf\JanephpBug\Runtime\Client\Endpoint
{
    protected $id;
    /**
     * Update (partially) an entity
     * @param int $id ID of the entity
     * @param \Gounlaf\JanephpBug\Model\PatchableEntity $requestBody
     */
    public function __construct(int $id, \Gounlaf\JanephpBug\Model\PatchableEntity $requestBody)
    {
        $this->id = $id;
        $this->body = $requestBody;
    }
    use \Gounlaf\JanephpBug\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'PATCH';
    }
    public function getUri(): string
    {
        return str_replace(['{id}'], [rawurlencode((string) $this->id)], '/patchable/entity/{id}');
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer): array
    {
        if ($this->body instanceof \Gounlaf\JanephpBug\Model\PatchableEntity) {
            return [['Content-Type' => ['application/json']], \Gounlaf\JanephpBug\Runtime\Client\JsonPayload::encode($serializer, $this->body)];
        }
        return [[], null];
    }
    /**
     * {@inheritdoc}
     *
     * @throws \Gounlaf\JanephpBug\Exception\PatchEntityBadRequestException
     * @throws \Gounlaf\JanephpBug\Exception\PatchEntityNotFoundException
     * @throws \Gounlaf\JanephpBug\Exception\BadResponseException
     *
     * @return null
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if (202 === $status) {
            return null;
        }
        if (400 === $status) {
            throw new \Gounlaf\JanephpBug\Exception\PatchEntityBadRequestException($response);
        }
        if (404 === $status) {
            throw new \Gounlaf\JanephpBug\Exception\PatchEntityNotFoundException($response);
        }
        throw new \Gounlaf\JanephpBug\Exception\BadResponseException($status, $body, $response);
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