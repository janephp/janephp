<?php

namespace Jane\Generated\DigitalOcean\Endpoint;

class VolumeActionsPostById extends \Jane\Generated\DigitalOcean\Runtime\Client\BaseEndpoint implements \Jane\Generated\DigitalOcean\Runtime\Client\Endpoint
{
    protected $volume_id;
    /**
     * Initiate A Block Storage Action By Volume Id
     *
     * To initiate an action on a block storage volume by Id, send a POST request to
     * `~/v2/volumes/$VOLUME_ID/actions`. The body should contain the appropriate
     * attributes for the respective action.
     * ## Attach a Block Storage Volume to a Droplet
     * | Attribute  | Details                                                             |
     * | ---------- | ------------------------------------------------------------------- |
     * | type       | This must be `attach`                                               |
     * | droplet_id | Set to the Droplet's ID                                             |
     * | region     | Set to the slug representing the region where the volume is located |
     * Each volume may only be attached to a single Droplet. However, up to fifteen
     * volumes may be attached to a Droplet at a time. Pre-formatted volumes will be
     * automatically mounted to Ubuntu, Debian, Fedora, Fedora Atomic, and CentOS
     * Droplets created on or after April 26, 2018 when attached. On older Droplets,
     * [additional configuration](https://docs.digitalocean.com/products/volumes/how-to/mount/)
     * is required.
     * ## Remove a Block Storage Volume from a Droplet
     * | Attribute  | Details                                                             |
     * | ---------- | ------------------------------------------------------------------- |
     * | type       | This must be `detach`                                               |
     * | droplet_id | Set to the Droplet's ID                                             |
     * | region     | Set to the slug representing the region where the volume is located |
     * ## Resize a Volume
     * | Attribute      | Details                                                             |
     * | -------------- | ------------------------------------------------------------------- |
     * | type           | This must be `resize`                                               |
     * | size_gigabytes | The new size of the block storage volume in GiB (1024^3)            |
     * | region         | Set to the slug representing the region where the volume is located |
     * Volumes may only be resized upwards. The maximum size for a volume is 16TiB.
     * @param string $volumeId The ID of the block storage volume.
     * @param \Jane\Generated\DigitalOcean\Model\VolumeActionPostAttach|\Jane\Generated\DigitalOcean\Model\VolumeActionPostDetach|\Jane\Generated\DigitalOcean\Model\VolumeActionPostResize|array $requestBody
     * @param array{
     *    "per_page"?: int, //Number of items returned per page
     *    "page"?: int, //Which 'page' of paginated results to return.
     * } $queryParameters
     */
    public function __construct(string $volumeId, $requestBody, array $queryParameters = [])
    {
        $this->volume_id = $volumeId;
        $this->body = $requestBody;
        $this->queryParameters = $queryParameters;
    }
    use \Jane\Generated\DigitalOcean\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'POST';
    }
    public function getUri(): string
    {
        return str_replace(['{volume_id}'], [rawurlencode($this->volume_id)], '/v2/volumes/{volume_id}/actions');
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer): array
    {
        if ($this->body instanceof \Jane\Generated\DigitalOcean\Model\VolumeActionPostAttach || $this->body instanceof \Jane\Generated\DigitalOcean\Model\VolumeActionPostDetach || $this->body instanceof \Jane\Generated\DigitalOcean\Model\VolumeActionPostResize || is_array($this->body)) {
            return [['Content-Type' => ['application/json']], \Jane\Generated\DigitalOcean\Runtime\Client\JsonPayload::encode($serializer, $this->body)];
        }
        return [[], null];
    }
    public function getExtraHeaders(): array
    {
        return ['Accept' => ['application/json']];
    }
    protected function getQueryOptionsResolver(): \Symfony\Component\OptionsResolver\OptionsResolver
    {
        $optionsResolver = parent::getQueryOptionsResolver();
        $optionsResolver->setDefined(['per_page', 'page']);
        $optionsResolver->setRequired([]);
        $optionsResolver->setDefaults(['per_page' => 20, 'page' => 1]);
        $optionsResolver->addAllowedTypes('per_page', ['int']);
        $optionsResolver->addAllowedTypes('page', ['int']);
        return $optionsResolver;
    }
    /**
     * {@inheritdoc}
     *
     * @throws \Jane\Generated\DigitalOcean\Exception\VolumeActionsPostByIdUnauthorizedException
     * @throws \Jane\Generated\DigitalOcean\Exception\VolumeActionsPostByIdNotFoundException
     * @throws \Jane\Generated\DigitalOcean\Exception\VolumeActionsPostByIdTooManyRequestsException
     * @throws \Jane\Generated\DigitalOcean\Exception\VolumeActionsPostByIdInternalServerErrorException
     * @throws \Jane\Generated\DigitalOcean\Exception\VolumeActionsPostByIdDefaultException
     * @throws \Jane\Generated\DigitalOcean\Exception\BadResponseException
     *
     * @return \Jane\Generated\DigitalOcean\Model\ResponseVolumeAction|\Jane\Generated\DigitalOcean\Model\Error
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if ($contentType !== null && (202 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            return $this->deserializeResponse($serializer, $body, 'Jane\Generated\DigitalOcean\Model\ResponseVolumeAction', 'json');
        }
        if ($contentType !== null && (401 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Jane\Generated\DigitalOcean\Exception\VolumeActionsPostByIdUnauthorizedException($this->deserializeResponse($serializer, $body, 'Jane\Generated\DigitalOcean\Model\Error', 'json'), $response);
        }
        if ($contentType !== null && (404 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Jane\Generated\DigitalOcean\Exception\VolumeActionsPostByIdNotFoundException($this->deserializeResponse($serializer, $body, 'Jane\Generated\DigitalOcean\Model\Error', 'json'), $response);
        }
        if ($contentType !== null && (429 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Jane\Generated\DigitalOcean\Exception\VolumeActionsPostByIdTooManyRequestsException($this->deserializeResponse($serializer, $body, 'Jane\Generated\DigitalOcean\Model\Error', 'json'), $response);
        }
        if ($contentType !== null && (500 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Jane\Generated\DigitalOcean\Exception\VolumeActionsPostByIdInternalServerErrorException($this->deserializeResponse($serializer, $body, 'Jane\Generated\DigitalOcean\Model\Error', 'json'), $response);
        }
        if ($status >= 200 && $status < 300) {
            if (stripos(strtolower((string) $contentType), 'application/json') !== false) {
                return $this->deserializeResponse($serializer, $body, 'Jane\Generated\DigitalOcean\Model\Error', 'json');
            }
        } else {
            if (stripos(strtolower((string) $contentType), 'application/json') !== false) {
                throw new \Jane\Generated\DigitalOcean\Exception\VolumeActionsPostByIdDefaultException($this->deserializeResponse($serializer, $body, 'Jane\Generated\DigitalOcean\Model\Error', 'json'), $response);
            }
            throw new \Jane\Generated\DigitalOcean\Exception\VolumeActionsPostByIdDefaultException(null, $response);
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