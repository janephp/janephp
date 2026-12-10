<?php

namespace Jane\Generated\DigitalOcean\Endpoint;

class FloatingIPsActionPost extends \Jane\Generated\DigitalOcean\Runtime\Client\BaseEndpoint implements \Jane\Generated\DigitalOcean\Runtime\Client\Endpoint
{
    protected $floating_ip;
    /**
     * Initiate a Floating IP Action
     *
     * To initiate an action on a floating IP send a POST request to
     * `/v2/floating_ips/$FLOATING_IP/actions`. In the JSON body to the request,
     * set the `type` attribute to on of the supported action types:
     * | Action     | Details
     * |------------|--------
     * | `assign`   | Assigns a floating IP to a Droplet
     * | `unassign` | Unassign a floating IP from a Droplet
     * @param string $floatingIp A floating IP address.
     * @param null|\Jane\Generated\DigitalOcean\Model\FloatingIpActionUnassign|\Jane\Generated\DigitalOcean\Model\FloatingIpActionAssign|array $requestBody
     */
    public function __construct(string $floatingIp, $requestBody = null)
    {
        $this->floating_ip = $floatingIp;
        $this->body = $requestBody;
    }
    use \Jane\Generated\DigitalOcean\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'POST';
    }
    public function getUri(): string
    {
        return str_replace(['{floating_ip}'], [rawurlencode($this->floating_ip)], '/v2/floating_ips/{floating_ip}/actions');
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer): array
    {
        if ($this->body instanceof \Jane\Generated\DigitalOcean\Model\FloatingIpActionUnassign || $this->body instanceof \Jane\Generated\DigitalOcean\Model\FloatingIpActionAssign || is_array($this->body)) {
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
     * @throws \Jane\Generated\DigitalOcean\Exception\FloatingIPsActionPostUnauthorizedException
     * @throws \Jane\Generated\DigitalOcean\Exception\FloatingIPsActionPostNotFoundException
     * @throws \Jane\Generated\DigitalOcean\Exception\FloatingIPsActionPostTooManyRequestsException
     * @throws \Jane\Generated\DigitalOcean\Exception\FloatingIPsActionPostInternalServerErrorException
     * @throws \Jane\Generated\DigitalOcean\Exception\FloatingIPsActionPostDefaultException
     * @throws \Jane\Generated\DigitalOcean\Exception\BadResponseException
     *
     * @return \Jane\Generated\DigitalOcean\Model\ResponseFloatingIpAction|\Jane\Generated\DigitalOcean\Model\Error
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if ($contentType !== null && (201 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            return $this->deserializeResponse($serializer, $body, 'Jane\Generated\DigitalOcean\Model\ResponseFloatingIpAction', 'json');
        }
        if ($contentType !== null && (401 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Jane\Generated\DigitalOcean\Exception\FloatingIPsActionPostUnauthorizedException($this->deserializeResponse($serializer, $body, 'Jane\Generated\DigitalOcean\Model\Error', 'json'), $response);
        }
        if ($contentType !== null && (404 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Jane\Generated\DigitalOcean\Exception\FloatingIPsActionPostNotFoundException($this->deserializeResponse($serializer, $body, 'Jane\Generated\DigitalOcean\Model\Error', 'json'), $response);
        }
        if ($contentType !== null && (429 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Jane\Generated\DigitalOcean\Exception\FloatingIPsActionPostTooManyRequestsException($this->deserializeResponse($serializer, $body, 'Jane\Generated\DigitalOcean\Model\Error', 'json'), $response);
        }
        if ($contentType !== null && (500 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Jane\Generated\DigitalOcean\Exception\FloatingIPsActionPostInternalServerErrorException($this->deserializeResponse($serializer, $body, 'Jane\Generated\DigitalOcean\Model\Error', 'json'), $response);
        }
        if ($status >= 200 && $status < 300) {
            if (stripos(strtolower((string) $contentType), 'application/json') !== false) {
                return $this->deserializeResponse($serializer, $body, 'Jane\Generated\DigitalOcean\Model\Error', 'json');
            }
        } else {
            if (stripos(strtolower((string) $contentType), 'application/json') !== false) {
                throw new \Jane\Generated\DigitalOcean\Exception\FloatingIPsActionPostDefaultException($this->deserializeResponse($serializer, $body, 'Jane\Generated\DigitalOcean\Model\Error', 'json'), $response);
            }
            throw new \Jane\Generated\DigitalOcean\Exception\FloatingIPsActionPostDefaultException(null, $response);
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