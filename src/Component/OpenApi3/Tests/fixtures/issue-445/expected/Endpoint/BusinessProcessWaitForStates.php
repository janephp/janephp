<?php

namespace PicturePark\API\Endpoint;

class BusinessProcessWaitForStates extends \PicturePark\API\Runtime\Client\BaseEndpoint implements \PicturePark\API\Runtime\Client\Endpoint
{
    protected $id;
    /**
     * Wait for states
     *
     * Wait for the business process to hit one of the given states.
     * @param string $id The business process id.
     * @param array{
     *    "states"?: array, //Business process states to wait for.
     *    "timeout"?: string, //The timeout to wait for completion.
     * } $queryParameters
     */
    public function __construct(string $id, array $queryParameters = [])
    {
        $this->id = $id;
        $this->queryParameters = $queryParameters;
    }
    use \PicturePark\API\Runtime\Client\EndpointTrait;
    public function getMethod(): string
    {
        return 'GET';
    }
    public function getUri(): string
    {
        return str_replace(['{id}'], [rawurlencode($this->id)], '/v1/BusinessProcesses/{id}/waitStates');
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
        $optionsResolver->setDefined(['states', 'timeout']);
        $optionsResolver->setRequired([]);
        $optionsResolver->setDefaults([]);
        $optionsResolver->addAllowedTypes('states', ['array', 'null']);
        $optionsResolver->addAllowedTypes('timeout', ['string', 'null']);
        return $optionsResolver;
    }
    protected function getQueryStyles(): array
    {
        return ['states' => ['style' => 'form', 'explode' => true]];
    }
    /**
     * {@inheritdoc}
     *
     * @throws \PicturePark\API\Exception\BusinessProcessWaitForStatesBadRequestException
     * @throws \PicturePark\API\Exception\BusinessProcessWaitForStatesUnauthorizedException
     * @throws \PicturePark\API\Exception\BusinessProcessWaitForStatesNotFoundException
     * @throws \PicturePark\API\Exception\BusinessProcessWaitForStatesMethodNotAllowedException
     * @throws \PicturePark\API\Exception\BusinessProcessWaitForStatesConflictException
     * @throws \PicturePark\API\Exception\BusinessProcessWaitForStatesTooManyRequestsException
     * @throws \PicturePark\API\Exception\BusinessProcessWaitForStatesInternalServerErrorException
     * @throws \PicturePark\API\Exception\BadResponseException
     *
     * @return \PicturePark\API\Model\BusinessProcessWaitForStateResult
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if ($contentType !== null && (200 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            return $this->deserializeResponse($serializer, $body, 'PicturePark\API\Model\BusinessProcessWaitForStateResult', 'json');
        }
        if ($contentType !== null && (400 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \PicturePark\API\Exception\BusinessProcessWaitForStatesBadRequestException($this->deserializeResponse($serializer, $body, 'PicturePark\API\Model\PictureparkValidationException', 'json'), $response);
        }
        if (401 === $status) {
            throw new \PicturePark\API\Exception\BusinessProcessWaitForStatesUnauthorizedException($response);
        }
        if ($contentType !== null && (404 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \PicturePark\API\Exception\BusinessProcessWaitForStatesNotFoundException($this->deserializeResponse($serializer, $body, 'PicturePark\API\Model\PictureparkNotFoundException', 'json'), $response);
        }
        if (405 === $status) {
            throw new \PicturePark\API\Exception\BusinessProcessWaitForStatesMethodNotAllowedException($response);
        }
        if ($contentType !== null && (409 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \PicturePark\API\Exception\BusinessProcessWaitForStatesConflictException($this->deserializeResponse($serializer, $body, 'PicturePark\API\Model\PictureparkConflictException', 'json'), $response);
        }
        if (429 === $status) {
            throw new \PicturePark\API\Exception\BusinessProcessWaitForStatesTooManyRequestsException($response);
        }
        if ($contentType !== null && (500 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \PicturePark\API\Exception\BusinessProcessWaitForStatesInternalServerErrorException($this->deserializeResponse($serializer, $body, 'PicturePark\API\Model\PictureparkException', 'json'), $response);
        }
        throw new \PicturePark\API\Exception\BadResponseException($status, $body, $response);
    }
    public function getAuthenticationScopes(): array
    {
        return [['Bearer']];
    }
    public function getFetchMode(): string
    {
        return \Jane\Component\OpenApiRuntime\Client\FetchMode::Lazy->value;
    }
    public function getTargetClass(): ?string
    {
        return \PicturePark\API\Model\BusinessProcessWaitForStateResult::class;
    }
}