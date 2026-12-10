<?php

namespace Jane\Generated\DigitalOcean\Endpoint;

class KubernetesUpdateNodePool extends \Jane\Generated\DigitalOcean\Runtime\Client\BaseEndpoint implements \Jane\Generated\DigitalOcean\Runtime\Client\Endpoint
{
    protected $cluster_id;
    protected $node_pool_id;
    /**
     * Update a Node Pool in a Kubernetes Cluster
     *
     * To update the name of a node pool, edit the tags applied to it, or adjust its
     * number of nodes, send a PUT request to
     * `/v2/kubernetes/clusters/$K8S_CLUSTER_ID/node_pools/$NODE_POOL_ID` with the
     * following attributes.
     * @param string $clusterId A unique ID that can be used to reference a Kubernetes cluster.
     * @param string $nodePoolId A unique ID that can be used to reference a Kubernetes node pool.
     * @param \Jane\Generated\DigitalOcean\Model\KubernetesNodePoolUpdate $requestBody
     */
    public function __construct(string $clusterId, string $nodePoolId, \Jane\Generated\DigitalOcean\Model\KubernetesNodePoolUpdate $requestBody)
    {
        $this->cluster_id = $clusterId;
        $this->node_pool_id = $nodePoolId;
        $this->body = $requestBody;
    }
    use \Jane\Generated\DigitalOcean\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'PUT';
    }
    public function getUri(): string
    {
        return str_replace(['{cluster_id}', '{node_pool_id}'], [rawurlencode($this->cluster_id), rawurlencode($this->node_pool_id)], '/v2/kubernetes/clusters/{cluster_id}/node_pools/{node_pool_id}');
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer): array
    {
        if ($this->body instanceof \Jane\Generated\DigitalOcean\Model\KubernetesNodePoolUpdate) {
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
     * @throws \Jane\Generated\DigitalOcean\Exception\KubernetesUpdateNodePoolUnauthorizedException
     * @throws \Jane\Generated\DigitalOcean\Exception\KubernetesUpdateNodePoolNotFoundException
     * @throws \Jane\Generated\DigitalOcean\Exception\KubernetesUpdateNodePoolTooManyRequestsException
     * @throws \Jane\Generated\DigitalOcean\Exception\KubernetesUpdateNodePoolInternalServerErrorException
     * @throws \Jane\Generated\DigitalOcean\Exception\KubernetesUpdateNodePoolDefaultException
     * @throws \Jane\Generated\DigitalOcean\Exception\BadResponseException
     *
     * @return \Jane\Generated\DigitalOcean\Model\ResponseNodePoolUpdate|\Jane\Generated\DigitalOcean\Model\Error
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if ($contentType !== null && (202 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            return $this->deserializeResponse($serializer, $body, 'Jane\Generated\DigitalOcean\Model\ResponseNodePoolUpdate', 'json');
        }
        if ($contentType !== null && (401 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Jane\Generated\DigitalOcean\Exception\KubernetesUpdateNodePoolUnauthorizedException($this->deserializeResponse($serializer, $body, 'Jane\Generated\DigitalOcean\Model\Error', 'json'), $response);
        }
        if ($contentType !== null && (404 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Jane\Generated\DigitalOcean\Exception\KubernetesUpdateNodePoolNotFoundException($this->deserializeResponse($serializer, $body, 'Jane\Generated\DigitalOcean\Model\Error', 'json'), $response);
        }
        if ($contentType !== null && (429 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Jane\Generated\DigitalOcean\Exception\KubernetesUpdateNodePoolTooManyRequestsException($this->deserializeResponse($serializer, $body, 'Jane\Generated\DigitalOcean\Model\Error', 'json'), $response);
        }
        if ($contentType !== null && (500 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Jane\Generated\DigitalOcean\Exception\KubernetesUpdateNodePoolInternalServerErrorException($this->deserializeResponse($serializer, $body, 'Jane\Generated\DigitalOcean\Model\Error', 'json'), $response);
        }
        if ($status >= 200 && $status < 300) {
            if (stripos(strtolower((string) $contentType), 'application/json') !== false) {
                return $this->deserializeResponse($serializer, $body, 'Jane\Generated\DigitalOcean\Model\Error', 'json');
            }
        } else {
            if (stripos(strtolower((string) $contentType), 'application/json') !== false) {
                throw new \Jane\Generated\DigitalOcean\Exception\KubernetesUpdateNodePoolDefaultException($this->deserializeResponse($serializer, $body, 'Jane\Generated\DigitalOcean\Model\Error', 'json'), $response);
            }
            throw new \Jane\Generated\DigitalOcean\Exception\KubernetesUpdateNodePoolDefaultException(null, $response);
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