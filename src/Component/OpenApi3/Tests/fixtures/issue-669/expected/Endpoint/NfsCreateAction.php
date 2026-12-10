<?php

namespace Jane\Generated\DigitalOcean\Endpoint;

class NfsCreateAction extends \Jane\Generated\DigitalOcean\Runtime\Client\BaseEndpoint implements \Jane\Generated\DigitalOcean\Runtime\Client\Endpoint
{
    protected $nfs_id;
    /**
     * Initiate an NFS action
     *
     * To execute an action (such as resize) on a specified NFS share,
     * send a POST request to `/v2/nfs/{nfs_id}/actions`. In the JSON body
     * to the request, set the `type` attribute to on of the supported action types:
     * | Action                           | Details |
     * | -------------------------------- | ----------- |
     * | <nobr>`resize`</nobr>            | Resizes an NFS share. Set the size_gib attribute to a desired value in GiB |
     * | <nobr>`snapshot`</nobr>          | Takes a snapshot of an NFS share |
     * | <nobr>`attach`</nobr>            | Attaches an NFS share to a VPC. Set the vpc_id attribute to the desired VPC ID |
     * | <nobr>`detach`</nobr>            | Detaches an NFS share from a VPC. Set the vpc_id attribute to the desired VPC ID |
     * @param string $nfsId The unique ID of the NFS share
     * @param \Jane\Generated\DigitalOcean\Model\NfsActionResize|\Jane\Generated\DigitalOcean\Model\NfsActionSnapshot|\Jane\Generated\DigitalOcean\Model\NfsActionAttach|\Jane\Generated\DigitalOcean\Model\NfsActionDetach|array $requestBody
     */
    public function __construct(string $nfsId, $requestBody)
    {
        $this->nfs_id = $nfsId;
        $this->body = $requestBody;
    }
    use \Jane\Generated\DigitalOcean\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'POST';
    }
    public function getUri(): string
    {
        return str_replace(['{nfs_id}'], [rawurlencode($this->nfs_id)], '/v2/nfs/{nfs_id}/actions');
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer): array
    {
        if ($this->body instanceof \Jane\Generated\DigitalOcean\Model\NfsActionResize || $this->body instanceof \Jane\Generated\DigitalOcean\Model\NfsActionSnapshot || $this->body instanceof \Jane\Generated\DigitalOcean\Model\NfsActionAttach || $this->body instanceof \Jane\Generated\DigitalOcean\Model\NfsActionDetach || is_array($this->body)) {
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
     * @throws \Jane\Generated\DigitalOcean\Exception\NfsCreateActionUnauthorizedException
     * @throws \Jane\Generated\DigitalOcean\Exception\NfsCreateActionNotFoundException
     * @throws \Jane\Generated\DigitalOcean\Exception\NfsCreateActionTooManyRequestsException
     * @throws \Jane\Generated\DigitalOcean\Exception\NfsCreateActionInternalServerErrorException
     * @throws \Jane\Generated\DigitalOcean\Exception\NfsCreateActionDefaultException
     * @throws \Jane\Generated\DigitalOcean\Exception\BadResponseException
     *
     * @return \Jane\Generated\DigitalOcean\Model\NfsActionsResponse|\Jane\Generated\DigitalOcean\Model\Error
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if ($contentType !== null && (201 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            return $this->deserializeResponse($serializer, $body, 'Jane\Generated\DigitalOcean\Model\NfsActionsResponse', 'json');
        }
        if ($contentType !== null && (401 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Jane\Generated\DigitalOcean\Exception\NfsCreateActionUnauthorizedException($this->deserializeResponse($serializer, $body, 'Jane\Generated\DigitalOcean\Model\Error', 'json'), $response);
        }
        if ($contentType !== null && (404 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Jane\Generated\DigitalOcean\Exception\NfsCreateActionNotFoundException($this->deserializeResponse($serializer, $body, 'Jane\Generated\DigitalOcean\Model\Error', 'json'), $response);
        }
        if ($contentType !== null && (429 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Jane\Generated\DigitalOcean\Exception\NfsCreateActionTooManyRequestsException($this->deserializeResponse($serializer, $body, 'Jane\Generated\DigitalOcean\Model\Error', 'json'), $response);
        }
        if ($contentType !== null && (500 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Jane\Generated\DigitalOcean\Exception\NfsCreateActionInternalServerErrorException($this->deserializeResponse($serializer, $body, 'Jane\Generated\DigitalOcean\Model\Error', 'json'), $response);
        }
        if ($status >= 200 && $status < 300) {
            if (stripos(strtolower((string) $contentType), 'application/json') !== false) {
                return $this->deserializeResponse($serializer, $body, 'Jane\Generated\DigitalOcean\Model\Error', 'json');
            }
        } else {
            if (stripos(strtolower((string) $contentType), 'application/json') !== false) {
                throw new \Jane\Generated\DigitalOcean\Exception\NfsCreateActionDefaultException($this->deserializeResponse($serializer, $body, 'Jane\Generated\DigitalOcean\Model\Error', 'json'), $response);
            }
            throw new \Jane\Generated\DigitalOcean\Exception\NfsCreateActionDefaultException(null, $response);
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