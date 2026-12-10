<?php

namespace PicturePark\API\Endpoint;

class BusinessProcessWaitForCompletion extends \PicturePark\API\Runtime\Client\BaseEndpoint implements \PicturePark\API\Runtime\Client\Endpoint
{
    protected $id;
    /**
     * Wait for completion
     *
     * Shortcut to wait for the business process to hit one of the finished life cycles.
     * Finished life cycles are:
     * - Succeeded
     * - SucceededWithErrors
     * - Cancelled
     * - Failed
     * @param string $id The business process id.
     * @param array{
     *    "timeout"?: string, //The timeout to wait for completion.
     *    "waitForContinuationCompletion"?: bool, //Waits for the completion of the continuation business process (if existing, recursively). Default to true.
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
        return str_replace(['{id}'], [rawurlencode($this->id)], '/v1/BusinessProcesses/{id}/waitCompletion');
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
        $optionsResolver->setDefined(['timeout', 'waitForContinuationCompletion']);
        $optionsResolver->setRequired([]);
        $optionsResolver->setDefaults(['waitForContinuationCompletion' => true]);
        $optionsResolver->addAllowedTypes('timeout', ['string', 'null']);
        $optionsResolver->addAllowedTypes('waitForContinuationCompletion', ['bool']);
        return $optionsResolver;
    }
    /**
     * {@inheritdoc}
     *
     * @throws \PicturePark\API\Exception\BusinessProcessWaitForCompletionBadRequestException
     * @throws \PicturePark\API\Exception\BusinessProcessWaitForCompletionUnauthorizedException
     * @throws \PicturePark\API\Exception\BusinessProcessWaitForCompletionNotFoundException
     * @throws \PicturePark\API\Exception\BusinessProcessWaitForCompletionMethodNotAllowedException
     * @throws \PicturePark\API\Exception\BusinessProcessWaitForCompletionConflictException
     * @throws \PicturePark\API\Exception\BusinessProcessWaitForCompletionTooManyRequestsException
     * @throws \PicturePark\API\Exception\BusinessProcessWaitForCompletionInternalServerErrorException
     * @throws \PicturePark\API\Exception\BadResponseException
     *
     * @return \PicturePark\API\Model\BusinessProcessWaitForLifeCycleResult
     */
    protected function transformResponseBody(\Symfony\Contracts\HttpClient\ResponseInterface $response, \Symfony\Component\Serializer\SerializerInterface $serializer, ?string $contentType = null)
    {
        $status = $response->getStatusCode();
        $body = $response->getContent(false);
        if ($contentType !== null && (200 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            return $this->deserializeResponse($serializer, $body, 'PicturePark\API\Model\BusinessProcessWaitForLifeCycleResult', 'json');
        }
        if ($contentType !== null && (400 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \PicturePark\API\Exception\BusinessProcessWaitForCompletionBadRequestException($this->deserializeResponse($serializer, $body, 'PicturePark\API\Model\PictureparkValidationException', 'json'), $response);
        }
        if (401 === $status) {
            throw new \PicturePark\API\Exception\BusinessProcessWaitForCompletionUnauthorizedException($response);
        }
        if ($contentType !== null && (404 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \PicturePark\API\Exception\BusinessProcessWaitForCompletionNotFoundException($this->deserializeResponse($serializer, $body, 'PicturePark\API\Model\PictureparkNotFoundException', 'json'), $response);
        }
        if (405 === $status) {
            throw new \PicturePark\API\Exception\BusinessProcessWaitForCompletionMethodNotAllowedException($response);
        }
        if ($contentType !== null && (409 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \PicturePark\API\Exception\BusinessProcessWaitForCompletionConflictException($this->deserializeResponse($serializer, $body, 'PicturePark\API\Model\PictureparkConflictException', 'json'), $response);
        }
        if (429 === $status) {
            throw new \PicturePark\API\Exception\BusinessProcessWaitForCompletionTooManyRequestsException($response);
        }
        if ($contentType !== null && (500 === $status && stripos(strtolower($contentType), 'application/json') !== false)) {
            throw new \PicturePark\API\Exception\BusinessProcessWaitForCompletionInternalServerErrorException($this->deserializeResponse($serializer, $body, 'PicturePark\API\Model\PictureparkException', 'json'), $response);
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
        return \PicturePark\API\Model\BusinessProcessWaitForLifeCycleResult::class;
    }
}