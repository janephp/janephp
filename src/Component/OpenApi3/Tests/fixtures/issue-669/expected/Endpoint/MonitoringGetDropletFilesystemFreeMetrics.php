<?php

namespace Jane\Generated\DigitalOcean\Endpoint;

class MonitoringGetDropletFilesystemFreeMetrics extends \Jane\Generated\DigitalOcean\Runtime\Client\BaseEndpoint implements \Jane\Generated\DigitalOcean\Runtime\Client\Endpoint
{
    /**
     * Get Droplet Filesystem Free Metrics
     *
     * To retrieve filesystem free metrics for a given droplet, send a GET request to `/v2/monitoring/metrics/droplet/filesystem_free`.
     * @param array{
     *    "host_id": string, //The droplet ID.
     *    "start": string, //UNIX timestamp to start metric window.
     *    "end": string, //UNIX timestamp to end metric window.
     * } $queryParameters
     */
    public function __construct(array $queryParameters)
    {
        $this->queryParameters = $queryParameters;
    }
    use \Jane\Generated\DigitalOcean\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'GET';
    }
    public function getUri(): string
    {
        return '/v2/monitoring/metrics/droplet/filesystem_free';
    }
    public function getBody(\Symfony\Component\Serializer\SerializerInterface $serializer): array
    {
        return [[], null];
    }
    public function getExtraHeaders(): array
    {
        return ['Accept' => ['application/json']];
    }
    protected function getQueryOptionsResolver(): \Symfony\Component\OptionsResolver\OptionsResolver
    {
        $optionsResolver = parent::getQueryOptionsResolver();
        $optionsResolver->setDefined(['host_id', 'start', 'end']);
        $optionsResolver->setRequired(['host_id', 'start', 'end']);
        $optionsResolver->setDefaults([]);
        $optionsResolver->addAllowedTypes('host_id', ['string']);
        $optionsResolver->addAllowedTypes('start', ['string']);
        $optionsResolver->addAllowedTypes('end', ['string']);
        return $optionsResolver;
    }
    /**
     * {@inheritdoc}
     *
     * @throws \Jane\Generated\DigitalOcean\Exception\MonitoringGetDropletFilesystemFreeMetricsUnauthorizedException
     * @throws \Jane\Generated\DigitalOcean\Exception\MonitoringGetDropletFilesystemFreeMetricsTooManyRequestsException
     * @throws \Jane\Generated\DigitalOcean\Exception\MonitoringGetDropletFilesystemFreeMetricsInternalServerErrorException
     * @throws \Jane\Generated\DigitalOcean\Exception\MonitoringGetDropletFilesystemFreeMetricsDefaultException
     * @throws \Jane\Generated\DigitalOcean\Exception\BadResponseException
     *
     * @return \Jane\Generated\DigitalOcean\Model\Metrics|\Jane\Generated\DigitalOcean\Model\Error
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if ($contentType !== null && (200 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            return $this->deserializeResponse($serializer, $body, 'Jane\Generated\DigitalOcean\Model\Metrics', 'json');
        }
        if ($contentType !== null && (401 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Jane\Generated\DigitalOcean\Exception\MonitoringGetDropletFilesystemFreeMetricsUnauthorizedException($this->deserializeResponse($serializer, $body, 'Jane\Generated\DigitalOcean\Model\Error', 'json'), $response);
        }
        if ($contentType !== null && (429 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Jane\Generated\DigitalOcean\Exception\MonitoringGetDropletFilesystemFreeMetricsTooManyRequestsException($this->deserializeResponse($serializer, $body, 'Jane\Generated\DigitalOcean\Model\Error', 'json'), $response);
        }
        if ($contentType !== null && (500 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Jane\Generated\DigitalOcean\Exception\MonitoringGetDropletFilesystemFreeMetricsInternalServerErrorException($this->deserializeResponse($serializer, $body, 'Jane\Generated\DigitalOcean\Model\Error', 'json'), $response);
        }
        if ($status >= 200 && $status < 300) {
            if (stripos(strtolower((string) $contentType), 'application/json') !== false) {
                return $this->deserializeResponse($serializer, $body, 'Jane\Generated\DigitalOcean\Model\Error', 'json');
            }
        } else {
            if (stripos(strtolower((string) $contentType), 'application/json') !== false) {
                throw new \Jane\Generated\DigitalOcean\Exception\MonitoringGetDropletFilesystemFreeMetricsDefaultException($this->deserializeResponse($serializer, $body, 'Jane\Generated\DigitalOcean\Model\Error', 'json'), $response);
            }
            throw new \Jane\Generated\DigitalOcean\Exception\MonitoringGetDropletFilesystemFreeMetricsDefaultException(null, $response);
        }
        throw new \Jane\Generated\DigitalOcean\Exception\BadResponseException($status, $body, $response);
    }
    public function getAuthenticationScopes(): array
    {
        return [['bearer_auth']];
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