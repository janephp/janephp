<?php

namespace Jane\Generated\DigitalOcean\Endpoint;

class DropletsDestroyWithAssociatedResourcesSelective extends \Jane\Generated\DigitalOcean\Runtime\Client\BaseEndpoint implements \Jane\Generated\DigitalOcean\Runtime\Client\Endpoint
{
    protected $droplet_id;
    /**
     * Selectively Destroy a Droplet and its Associated Resources
     *
     * To destroy a Droplet along with a sub-set of its associated resources, send a
     * DELETE request to the `/v2/droplets/$DROPLET_ID/destroy_with_associated_resources/selective`
     * endpoint. The JSON body of the request should include `reserved_ips`, `snapshots`, `volumes`,
     * or `volume_snapshots` keys each set to an array of IDs for the associated
     * resources to be destroyed. The IDs can be found by querying the Droplet's
     * associated resources. Any associated resource not included in the request
     * will remain and continue to accrue changes on your account.
     * A successful response will include a 202 response code and no content. Use
     * the status endpoint to check on the success or failure of the destruction of
     * the individual resources.
     * @param int $dropletId A unique identifier for a Droplet instance.
     * @param null|\Jane\Generated\DigitalOcean\Model\SelectiveDestroyAssociatedResource $requestBody
     */
    public function __construct(int $dropletId, ?\Jane\Generated\DigitalOcean\Model\SelectiveDestroyAssociatedResource $requestBody = null)
    {
        $this->droplet_id = $dropletId;
        $this->body = $requestBody;
    }
    use \Jane\Generated\DigitalOcean\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'DELETE';
    }
    public function getUri(): string
    {
        return str_replace(['{droplet_id}'], [rawurlencode((string) $this->droplet_id)], '/v2/droplets/{droplet_id}/destroy_with_associated_resources/selective');
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer): array
    {
        if ($this->body instanceof \Jane\Generated\DigitalOcean\Model\SelectiveDestroyAssociatedResource) {
            return [['Content-Type' => ['application/json']], \Jane\Generated\DigitalOcean\Runtime\Client\JsonPayload::encode($serializer, $this->body)];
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
     * @throws \Jane\Generated\DigitalOcean\Exception\DropletsDestroyWithAssociatedResourcesSelectiveUnauthorizedException
     * @throws \Jane\Generated\DigitalOcean\Exception\DropletsDestroyWithAssociatedResourcesSelectiveNotFoundException
     * @throws \Jane\Generated\DigitalOcean\Exception\DropletsDestroyWithAssociatedResourcesSelectiveTooManyRequestsException
     * @throws \Jane\Generated\DigitalOcean\Exception\DropletsDestroyWithAssociatedResourcesSelectiveInternalServerErrorException
     * @throws \Jane\Generated\DigitalOcean\Exception\DropletsDestroyWithAssociatedResourcesSelectiveDefaultException
     * @throws \Jane\Generated\DigitalOcean\Exception\BadResponseException
     *
     * @return null|\Jane\Generated\DigitalOcean\Model\Error
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if (202 === $status) {
            return null;
        }
        if ($contentType !== null && (401 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Jane\Generated\DigitalOcean\Exception\DropletsDestroyWithAssociatedResourcesSelectiveUnauthorizedException($this->deserializeResponse($serializer, $body, 'Jane\Generated\DigitalOcean\Model\Error', 'json'), $response);
        }
        if ($contentType !== null && (404 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Jane\Generated\DigitalOcean\Exception\DropletsDestroyWithAssociatedResourcesSelectiveNotFoundException($this->deserializeResponse($serializer, $body, 'Jane\Generated\DigitalOcean\Model\Error', 'json'), $response);
        }
        if ($contentType !== null && (429 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Jane\Generated\DigitalOcean\Exception\DropletsDestroyWithAssociatedResourcesSelectiveTooManyRequestsException($this->deserializeResponse($serializer, $body, 'Jane\Generated\DigitalOcean\Model\Error', 'json'), $response);
        }
        if ($contentType !== null && (500 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Jane\Generated\DigitalOcean\Exception\DropletsDestroyWithAssociatedResourcesSelectiveInternalServerErrorException($this->deserializeResponse($serializer, $body, 'Jane\Generated\DigitalOcean\Model\Error', 'json'), $response);
        }
        if ($status >= 200 && $status < 300) {
            if (stripos(strtolower((string) $contentType), 'application/json') !== false) {
                return $this->deserializeResponse($serializer, $body, 'Jane\Generated\DigitalOcean\Model\Error', 'json');
            }
        } else {
            if (stripos(strtolower((string) $contentType), 'application/json') !== false) {
                throw new \Jane\Generated\DigitalOcean\Exception\DropletsDestroyWithAssociatedResourcesSelectiveDefaultException($this->deserializeResponse($serializer, $body, 'Jane\Generated\DigitalOcean\Model\Error', 'json'), $response);
            }
            throw new \Jane\Generated\DigitalOcean\Exception\DropletsDestroyWithAssociatedResourcesSelectiveDefaultException(null, $response);
        }
        throw new \Jane\Generated\DigitalOcean\Exception\BadResponseException($status, $body, $response);
    }
    public function getAuthenticationScopes(): array
    {
        return [['bearer_auth']];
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