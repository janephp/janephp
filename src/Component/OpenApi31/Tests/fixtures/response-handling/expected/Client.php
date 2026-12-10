<?php

namespace Jane\Component\OpenApi31\Tests\Expected\ResponseHandling;

class Client extends \Jane\Component\OpenApi31\Tests\Expected\ResponseHandling\Runtime\Client\Client
{
    /**
     * @throws \Jane\Component\OpenApi31\Tests\Expected\ResponseHandling\Exception\GetDefaultModelDefaultException
     * @throws \Jane\Component\OpenApi31\Tests\Expected\ResponseHandling\Exception\BadResponseException
     *
     * @return \Jane\Component\OpenApi31\Tests\Expected\ResponseHandling\Model\Pet|\Jane\Component\OpenApi31\Tests\Expected\ResponseHandling\Model\Error
     */
    public function getDefaultModel()
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi31\Tests\Expected\ResponseHandling\Endpoint\GetDefaultModel());
    }
    /**
     * @throws \Jane\Component\OpenApi31\Tests\Expected\ResponseHandling\Exception\GetDefaultOnlyDefaultException
     * @throws \Jane\Component\OpenApi31\Tests\Expected\ResponseHandling\Exception\BadResponseException
     *
     * @return \Jane\Component\OpenApi31\Tests\Expected\ResponseHandling\Model\Pet
     */
    public function getDefaultOnly()
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi31\Tests\Expected\ResponseHandling\Endpoint\GetDefaultOnly());
    }
    /**
     * @throws \Jane\Component\OpenApi31\Tests\Expected\ResponseHandling\Exception\DeleteDefaultEmptyDefaultException
     *
     * @return null
     */
    public function deleteDefaultEmpty()
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi31\Tests\Expected\ResponseHandling\Endpoint\DeleteDefaultEmpty());
    }
    /**
     * @param array $accept Accept content header application/json|text/plain|application/xml
     * @throws \Jane\Component\OpenApi31\Tests\Expected\ResponseHandling\Exception\GetTextErrorBadRequestException
     * @throws \Jane\Component\OpenApi31\Tests\Expected\ResponseHandling\Exception\GetTextErrorUnprocessableEntityException
     * @throws \Jane\Component\OpenApi31\Tests\Expected\ResponseHandling\Exception\BadResponseException
     *
     * @return \Jane\Component\OpenApi31\Tests\Expected\ResponseHandling\Model\Pet
     */
    public function getTextError(array $accept = [])
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi31\Tests\Expected\ResponseHandling\Endpoint\GetTextError($accept));
    }
    /**
     * @throws \Jane\Component\OpenApi31\Tests\Expected\ResponseHandling\Exception\BadResponseException
     *
     * @return mixed
     */
    public function getSchemaless()
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi31\Tests\Expected\ResponseHandling\Endpoint\GetSchemaless());
    }
    /**
     * @throws \Jane\Component\OpenApi31\Tests\Expected\ResponseHandling\Exception\GetScalarErrorConflictException
     * @throws \Jane\Component\OpenApi31\Tests\Expected\ResponseHandling\Exception\BadResponseException
     *
     * @return \Jane\Component\OpenApi31\Tests\Expected\ResponseHandling\Model\Pet
     */
    public function getScalarError()
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi31\Tests\Expected\ResponseHandling\Endpoint\GetScalarError());
    }
    /**
     * @throws \Jane\Component\OpenApi31\Tests\Expected\ResponseHandling\Exception\BadResponseException
     *
     * @return array<string, \Jane\Component\OpenApi31\Tests\Expected\ResponseHandling\Model\Pet>
     */
    public function getMap()
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi31\Tests\Expected\ResponseHandling\Endpoint\GetMap());
    }
    /**
     * @throws \Jane\Component\OpenApi31\Tests\Expected\ResponseHandling\Exception\BadResponseException
     *
     * @return array<string, int>
     */
    public function getScalarMap()
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi31\Tests\Expected\ResponseHandling\Endpoint\GetScalarMap());
    }
    /**
     * @throws \Jane\Component\OpenApi31\Tests\Expected\ResponseHandling\Exception\BadResponseException
     *
     * @return \Jane\Component\OpenApi31\Tests\Expected\ResponseHandling\Model\Pet[][]
     */
    public function getNestedList()
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi31\Tests\Expected\ResponseHandling\Endpoint\GetNestedList());
    }
    /**
     * @throws \Jane\Component\OpenApi31\Tests\Expected\ResponseHandling\Exception\GetListBadRequestException
     * @throws \Jane\Component\OpenApi31\Tests\Expected\ResponseHandling\Exception\BadResponseException
     *
     * @return \Jane\Component\OpenApi31\Tests\Expected\ResponseHandling\Model\Pet[]
     */
    public function getList()
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi31\Tests\Expected\ResponseHandling\Endpoint\GetList());
    }
    /**
     * @throws \Jane\Component\OpenApi31\Tests\Expected\ResponseHandling\Exception\BadResponseException
     *
     * @return float|int|null
     */
    public function getNumber()
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi31\Tests\Expected\ResponseHandling\Endpoint\GetNumber());
    }
    /**
     * @throws \Jane\Component\OpenApi31\Tests\Expected\ResponseHandling\Exception\BadResponseException
     *
     * @return string
     */
    public function getHtml()
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi31\Tests\Expected\ResponseHandling\Endpoint\GetHtml());
    }
    /**
     * @param list<callable(\Symfony\Contracts\HttpClient\HttpClientInterface): \Symfony\Contracts\HttpClient\HttpClientInterface> $additionalPlugins HttpClientInterface decorator factories, applied left-to-right after the server URL decorator
     * @param list<\Symfony\Component\Serializer\Normalizer\NormalizerInterface|\Symfony\Component\Serializer\Normalizer\DenormalizerInterface> $additionalNormalizers
     */
    public static function create(?\Symfony\Contracts\HttpClient\HttpClientInterface $httpClient = null, array $additionalPlugins = [], array $additionalNormalizers = [], bool $applyServerPlugins = true)
    {
        $plugins = [];
        if (null === $httpClient) {
            $httpClient = \Symfony\Component\HttpClient\HttpClient::create();
        }
        if ($applyServerPlugins) {
            $plugins[] = new \Jane\Component\OpenApiRuntime\Client\Plugin\ServerUrlHttpClient('https://api.example.com');
        }
        if (count($additionalPlugins) > 0) {
            $plugins = array_merge($plugins, $additionalPlugins);
        }
        foreach ($plugins as $plugin) {
            $httpClient = $plugin($httpClient);
        }
        $normalizers = [new \Symfony\Component\Serializer\Normalizer\ArrayDenormalizer(), new \Jane\Component\OpenApi31\Tests\Expected\ResponseHandling\Normalizer\JaneObjectNormalizer(), new \Symfony\Component\Serializer\Normalizer\BackedEnumNormalizer(), new \Jane\Component\JsonSchemaRuntime\Normalizer\StdClassNormalizer()];
        if (count($additionalNormalizers) > 0) {
            $normalizers = array_merge($normalizers, $additionalNormalizers);
        }
        $serializer = new \Symfony\Component\Serializer\Serializer($normalizers, [new \Symfony\Component\Serializer\Encoder\JsonEncoder(new \Symfony\Component\Serializer\Encoder\JsonEncode(), new \Symfony\Component\Serializer\Encoder\JsonDecode(['json_decode_associative' => true])), new \Jane\Component\OpenApi31\Tests\Expected\ResponseHandling\Runtime\Client\FormEncoder()]);
        return new static($httpClient, $serializer);
    }
}