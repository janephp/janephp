<?php

namespace Jane\Generated\DigitalOcean\Endpoint;

class DomainsCreateRecord extends \Jane\Generated\DigitalOcean\Runtime\Client\BaseEndpoint implements \Jane\Generated\DigitalOcean\Runtime\Client\Endpoint
{
    protected $domain_name;
    /**
     * Create a New Domain Record
     *
     * To create a new record to a domain, send a POST request to
     * `/v2/domains/$DOMAIN_NAME/records`.
     * The request must include all of the required fields for the domain record type
     * being added.
     * See the [attribute table](#tag/Domain-Records) for details regarding record
     * types and their respective required attributes.
     * @param string $domainName The name of the domain itself.
     * @param null|\Jane\Generated\DigitalOcean\Model\DomainRecordA|\Jane\Generated\DigitalOcean\Model\DomainRecordAaaa|\Jane\Generated\DigitalOcean\Model\DomainRecordCaa|\Jane\Generated\DigitalOcean\Model\DomainRecordCname|\Jane\Generated\DigitalOcean\Model\DomainRecordMx|\Jane\Generated\DigitalOcean\Model\DomainRecordNs|\Jane\Generated\DigitalOcean\Model\DomainRecordSoa|\Jane\Generated\DigitalOcean\Model\DomainRecordSrv|\Jane\Generated\DigitalOcean\Model\DomainRecordTxt|array $requestBody
     */
    public function __construct(string $domainName, $requestBody = null)
    {
        $this->domain_name = $domainName;
        $this->body = $requestBody;
    }
    use \Jane\Generated\DigitalOcean\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'POST';
    }
    public function getUri(): string
    {
        return str_replace(['{domain_name}'], [rawurlencode($this->domain_name)], '/v2/domains/{domain_name}/records');
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer): array
    {
        if ($this->body instanceof \Jane\Generated\DigitalOcean\Model\DomainRecordA || $this->body instanceof \Jane\Generated\DigitalOcean\Model\DomainRecordAaaa || $this->body instanceof \Jane\Generated\DigitalOcean\Model\DomainRecordCaa || $this->body instanceof \Jane\Generated\DigitalOcean\Model\DomainRecordCname || $this->body instanceof \Jane\Generated\DigitalOcean\Model\DomainRecordMx || $this->body instanceof \Jane\Generated\DigitalOcean\Model\DomainRecordNs || $this->body instanceof \Jane\Generated\DigitalOcean\Model\DomainRecordSoa || $this->body instanceof \Jane\Generated\DigitalOcean\Model\DomainRecordSrv || $this->body instanceof \Jane\Generated\DigitalOcean\Model\DomainRecordTxt || is_array($this->body)) {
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
     * @throws \Jane\Generated\DigitalOcean\Exception\DomainsCreateRecordUnauthorizedException
     * @throws \Jane\Generated\DigitalOcean\Exception\DomainsCreateRecordNotFoundException
     * @throws \Jane\Generated\DigitalOcean\Exception\DomainsCreateRecordTooManyRequestsException
     * @throws \Jane\Generated\DigitalOcean\Exception\DomainsCreateRecordInternalServerErrorException
     * @throws \Jane\Generated\DigitalOcean\Exception\DomainsCreateRecordDefaultException
     * @throws \Jane\Generated\DigitalOcean\Exception\BadResponseException
     *
     * @return \Jane\Generated\DigitalOcean\Model\ResponseCreatedDomainRecord|\Jane\Generated\DigitalOcean\Model\Error
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if ($contentType !== null && (201 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            return $this->deserializeResponse($serializer, $body, 'Jane\Generated\DigitalOcean\Model\ResponseCreatedDomainRecord', 'json');
        }
        if ($contentType !== null && (401 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Jane\Generated\DigitalOcean\Exception\DomainsCreateRecordUnauthorizedException($this->deserializeResponse($serializer, $body, 'Jane\Generated\DigitalOcean\Model\Error', 'json'), $response);
        }
        if ($contentType !== null && (404 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Jane\Generated\DigitalOcean\Exception\DomainsCreateRecordNotFoundException($this->deserializeResponse($serializer, $body, 'Jane\Generated\DigitalOcean\Model\Error', 'json'), $response);
        }
        if ($contentType !== null && (429 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Jane\Generated\DigitalOcean\Exception\DomainsCreateRecordTooManyRequestsException($this->deserializeResponse($serializer, $body, 'Jane\Generated\DigitalOcean\Model\Error', 'json'), $response);
        }
        if ($contentType !== null && (500 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Jane\Generated\DigitalOcean\Exception\DomainsCreateRecordInternalServerErrorException($this->deserializeResponse($serializer, $body, 'Jane\Generated\DigitalOcean\Model\Error', 'json'), $response);
        }
        if ($status >= 200 && $status < 300) {
            if (stripos(strtolower((string) $contentType), 'application/json') !== false) {
                return $this->deserializeResponse($serializer, $body, 'Jane\Generated\DigitalOcean\Model\Error', 'json');
            }
        } else {
            if (stripos(strtolower((string) $contentType), 'application/json') !== false) {
                throw new \Jane\Generated\DigitalOcean\Exception\DomainsCreateRecordDefaultException($this->deserializeResponse($serializer, $body, 'Jane\Generated\DigitalOcean\Model\Error', 'json'), $response);
            }
            throw new \Jane\Generated\DigitalOcean\Exception\DomainsCreateRecordDefaultException(null, $response);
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