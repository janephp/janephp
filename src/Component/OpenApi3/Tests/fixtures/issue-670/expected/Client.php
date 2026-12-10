<?php

namespace Jane\Component\OpenApi3\Tests\Expected\Issue670;

class Client extends \Jane\Component\OpenApi3\Tests\Expected\Issue670\Runtime\Client\Client
{
    /**
     * Simple endpoint 1
     * @throws \Jane\Component\OpenApi3\Tests\Expected\Issue670\Exception\BadResponseException
     *
     * @return \Jane\Component\OpenApi3\Tests\Expected\Issue670\Model\Endpoint1GetResponse
     */
    public function getEndpoint1()
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi3\Tests\Expected\Issue670\Endpoint\GetEndpoint1());
    }
    /**
     * Simple POST endpoint 1
     * @param null|\Jane\Component\OpenApi3\Tests\Expected\Issue670\Model\Endpoint1PostBody $requestBody
     * @throws \Jane\Component\OpenApi3\Tests\Expected\Issue670\Exception\BadResponseException
     *
     * @return null
     */
    public function postEndpoint1(?\Jane\Component\OpenApi3\Tests\Expected\Issue670\Model\Endpoint1PostBody $requestBody = null)
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi3\Tests\Expected\Issue670\Endpoint\PostEndpoint1($requestBody));
    }
    /**
     * Simple endpoint 2
     * @throws \Jane\Component\OpenApi3\Tests\Expected\Issue670\Exception\BadResponseException
     *
     * @return \Jane\Component\OpenApi3\Tests\Expected\Issue670\Model\Endpoint2GetResponse200
     */
    public function getEndpoint2()
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi3\Tests\Expected\Issue670\Endpoint\GetEndpoint2());
    }
    /**
     * Simple POST endpoint 2
     * @param null|\Jane\Component\OpenApi3\Tests\Expected\Issue670\Model\Endpoint2PostBody $requestBody
     * @throws \Jane\Component\OpenApi3\Tests\Expected\Issue670\Exception\BadResponseException
     *
     * @return null
     */
    public function postEndpoint2(?\Jane\Component\OpenApi3\Tests\Expected\Issue670\Model\Endpoint2PostBody $requestBody = null)
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi3\Tests\Expected\Issue670\Endpoint\PostEndpoint2($requestBody));
    }
    /**
     * Simple endpoint 3
     * @throws \Jane\Component\OpenApi3\Tests\Expected\Issue670\Exception\BadResponseException
     *
     * @return \Jane\Component\OpenApi3\Tests\Expected\Issue670\Model\Endpoint3GetResponse200
     */
    public function getEndpoint3()
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi3\Tests\Expected\Issue670\Endpoint\GetEndpoint3());
    }
    /**
     * Simple POST endpoint 3
     * @param null|\Jane\Component\OpenApi3\Tests\Expected\Issue670\Model\Endpoint3PostBody $requestBody
     * @throws \Jane\Component\OpenApi3\Tests\Expected\Issue670\Exception\BadResponseException
     *
     * @return null
     */
    public function postEndpoint3(?\Jane\Component\OpenApi3\Tests\Expected\Issue670\Model\Endpoint3PostBody $requestBody = null)
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi3\Tests\Expected\Issue670\Endpoint\PostEndpoint3($requestBody));
    }
    /**
     * @param list<callable(\Symfony\Contracts\HttpClient\HttpClientInterface): \Symfony\Contracts\HttpClient\HttpClientInterface> $additionalPlugins HttpClientInterface decorator factories, applied left-to-right after the server URL decorator
     * @param list<\Symfony\Component\Serializer\Normalizer\NormalizerInterface|\Symfony\Component\Serializer\Normalizer\DenormalizerInterface> $additionalNormalizers
     */
    public static function create(?\Symfony\Contracts\HttpClient\HttpClientInterface $httpClient = null, array $additionalPlugins = [], array $additionalNormalizers = [])
    {
        if (null === $httpClient) {
            $httpClient = \Symfony\Component\HttpClient\HttpClient::create();
        }
        $plugins = [];
        if (count($additionalPlugins) > 0) {
            $plugins = array_merge($plugins, $additionalPlugins);
        }
        foreach ($plugins as $plugin) {
            $httpClient = $plugin($httpClient);
        }
        $normalizers = [new \Symfony\Component\Serializer\Normalizer\ArrayDenormalizer(), new \Jane\Component\OpenApi3\Tests\Expected\Issue670\Normalizer\JaneObjectNormalizer(), new \Symfony\Component\Serializer\Normalizer\BackedEnumNormalizer(), new \Jane\Component\JsonSchemaRuntime\Normalizer\StdClassNormalizer()];
        if (count($additionalNormalizers) > 0) {
            $normalizers = array_merge($normalizers, $additionalNormalizers);
        }
        $serializer = new \Symfony\Component\Serializer\Serializer($normalizers, [new \Symfony\Component\Serializer\Encoder\JsonEncoder(new \Symfony\Component\Serializer\Encoder\JsonEncode(), new \Symfony\Component\Serializer\Encoder\JsonDecode(['json_decode_associative' => true])), new \Jane\Component\OpenApi3\Tests\Expected\Issue670\Runtime\Client\FormEncoder()]);
        return new static($httpClient, $serializer);
    }
}