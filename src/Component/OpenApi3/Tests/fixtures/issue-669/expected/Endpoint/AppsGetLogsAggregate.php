<?php

namespace Jane\Generated\DigitalOcean\Endpoint;

class AppsGetLogsAggregate extends \Jane\Generated\DigitalOcean\Runtime\Client\BaseEndpoint implements \Jane\Generated\DigitalOcean\Runtime\Client\Endpoint
{
    protected $app_id;
    protected $deployment_id;
    /**
     * Retrieve Aggregate Deployment Logs
     *
     * Retrieve the logs of a past, in-progress, or active deployment. If a component name is specified, the logs will be limited to only that component. The response will include links to either real-time logs of an in-progress or active deployment or archived logs of a past deployment.
     * @param string $appId The app ID
     * @param string $deploymentId The deployment ID
     * @param array{
     *    "follow"?: bool, //Whether the logs should follow live updates.
     *    "type"?: string, //The type of logs to retrieve
     *                     //- BUILD: Build-time logs
     *                     //- DEPLOY: Deploy-time logs
     *                     //- RUN: Live run-time logs
     *                     //- RUN_RESTARTED: Logs of crashed/restarted instances during runtime
     *    "pod_connection_timeout"?: string, //An optional time duration to wait if the underlying component instance is not immediately available. Default: `3m`.
     * } $queryParameters
     */
    public function __construct(string $appId, string $deploymentId, array $queryParameters = [])
    {
        $this->app_id = $appId;
        $this->deployment_id = $deploymentId;
        $this->queryParameters = $queryParameters;
    }
    use \Jane\Generated\DigitalOcean\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'GET';
    }
    public function getUri(): string
    {
        return str_replace(['{app_id}', '{deployment_id}'], [rawurlencode($this->app_id), rawurlencode($this->deployment_id)], '/v2/apps/{app_id}/deployments/{deployment_id}/logs');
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
        $optionsResolver->setDefined(['follow', 'type', 'pod_connection_timeout']);
        $optionsResolver->setRequired([]);
        $optionsResolver->setDefaults(['type' => 'UNSPECIFIED']);
        $optionsResolver->addAllowedTypes('follow', ['bool']);
        $optionsResolver->addAllowedTypes('type', ['string']);
        $optionsResolver->addAllowedTypes('pod_connection_timeout', ['string']);
        return $optionsResolver;
    }
    /**
     * {@inheritdoc}
     *
     * @throws \Jane\Generated\DigitalOcean\Exception\AppsGetLogsAggregateUnauthorizedException
     * @throws \Jane\Generated\DigitalOcean\Exception\AppsGetLogsAggregateNotFoundException
     * @throws \Jane\Generated\DigitalOcean\Exception\AppsGetLogsAggregateTooManyRequestsException
     * @throws \Jane\Generated\DigitalOcean\Exception\AppsGetLogsAggregateInternalServerErrorException
     * @throws \Jane\Generated\DigitalOcean\Exception\AppsGetLogsAggregateDefaultException
     * @throws \Jane\Generated\DigitalOcean\Exception\BadResponseException
     *
     * @return \Jane\Generated\DigitalOcean\Model\AppsGetLogsResponse|\Jane\Generated\DigitalOcean\Model\Error
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if ($contentType !== null && (200 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            return $this->deserializeResponse($serializer, $body, 'Jane\Generated\DigitalOcean\Model\AppsGetLogsResponse', 'json');
        }
        if ($contentType !== null && (401 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Jane\Generated\DigitalOcean\Exception\AppsGetLogsAggregateUnauthorizedException($this->deserializeResponse($serializer, $body, 'Jane\Generated\DigitalOcean\Model\Error', 'json'), $response);
        }
        if ($contentType !== null && (404 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Jane\Generated\DigitalOcean\Exception\AppsGetLogsAggregateNotFoundException($this->deserializeResponse($serializer, $body, 'Jane\Generated\DigitalOcean\Model\Error', 'json'), $response);
        }
        if ($contentType !== null && (429 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Jane\Generated\DigitalOcean\Exception\AppsGetLogsAggregateTooManyRequestsException($this->deserializeResponse($serializer, $body, 'Jane\Generated\DigitalOcean\Model\Error', 'json'), $response);
        }
        if ($contentType !== null && (500 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \Jane\Generated\DigitalOcean\Exception\AppsGetLogsAggregateInternalServerErrorException($this->deserializeResponse($serializer, $body, 'Jane\Generated\DigitalOcean\Model\Error', 'json'), $response);
        }
        if ($status >= 200 && $status < 300) {
            if (stripos(strtolower((string) $contentType), 'application/json') !== false) {
                return $this->deserializeResponse($serializer, $body, 'Jane\Generated\DigitalOcean\Model\Error', 'json');
            }
        } else {
            if (stripos(strtolower((string) $contentType), 'application/json') !== false) {
                throw new \Jane\Generated\DigitalOcean\Exception\AppsGetLogsAggregateDefaultException($this->deserializeResponse($serializer, $body, 'Jane\Generated\DigitalOcean\Model\Error', 'json'), $response);
            }
            throw new \Jane\Generated\DigitalOcean\Exception\AppsGetLogsAggregateDefaultException(null, $response);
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