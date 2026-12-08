<?php

namespace Jane\Component\OpenApi2\Tests\Expected\Parameters;

class Client extends \Jane\Component\OpenApi2\Tests\Expected\Parameters\Runtime\Client\Client
{
    /**
     * @param array|null $testBody
     * @param array{
     *    "testQuery"?: string,
     * } $queryParameters
     * @param array{
     *    "testHeader"?: string,
     * } $headerParameters
     * @throws \Jane\Component\OpenApi2\Tests\Expected\Parameters\Exception\BadResponseException
     *
     * @return mixed
     */
    public function testGetWithPathParameters(?array $testBody = null, array $queryParameters = [], array $headerParameters = [])
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi2\Tests\Expected\Parameters\Endpoint\TestGetWithPathParameters($testBody, $queryParameters, $headerParameters));
    }
    /**
     * @param array|null $testBody
     * @param array{
     *    "testQuery"?: string,
     * } $queryParameters
     * @param array{
     *    "testHeader"?: string,
     * } $headerParameters
     * @throws \Jane\Component\OpenApi2\Tests\Expected\Parameters\Exception\BadResponseException
     *
     * @return mixed
     */
    public function testPostWithPathParameters(?array $testBody = null, array $queryParameters = [], array $headerParameters = [])
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi2\Tests\Expected\Parameters\Endpoint\TestPostWithPathParameters($testBody, $queryParameters, $headerParameters));
    }
    /**
     * @param array{
     *    "testString"?: string,
     *    "testInteger"?: int,
     *    "testFloat"?: int|float,
     *    "testArray"?: array,
     *    "testRequired": string,
     *    "testDefault"?: string,
     * } $queryParameters
     * @throws \Jane\Component\OpenApi2\Tests\Expected\Parameters\Exception\BadResponseException
     *
     * @return null
     */
    public function testQueryParameters(array $queryParameters)
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi2\Tests\Expected\Parameters\Endpoint\TestQueryParameters($queryParameters));
    }
    /**
     * @param array{
     *    "testString"?: string,
     *    "testInteger"?: int,
     *    "testFloat"?: int|float,
     *    "testArray"?: array,
     *    "testRequired": string,
     *    "testDefault"?: string,
     * } $headerParameters
     * @throws \Jane\Component\OpenApi2\Tests\Expected\Parameters\Exception\BadResponseException
     *
     * @return null
     */
    public function testHeaderParameters(array $headerParameters)
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi2\Tests\Expected\Parameters\Endpoint\TestHeaderParameters($headerParameters));
    }
    /**
     * @param array{
     *    "testString"?: string,
     *    "testInteger"?: int,
     *    "testFloat"?: int|float,
     *    "testArray"?: array,
     *    "testRequired": string,
     *    "testDefault"?: string,
     * } $formParameters
     * @throws \Jane\Component\OpenApi2\Tests\Expected\Parameters\Exception\BadResponseException
     *
     * @return null
     */
    public function testFormParameters(array $formParameters)
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi2\Tests\Expected\Parameters\Endpoint\TestFormParameters($formParameters));
    }
    /**
     * @param array{
     *    "testFile"?: string|resource,
     * } $formParameters
     * @throws \Jane\Component\OpenApi2\Tests\Expected\Parameters\Exception\BadResponseException
     *
     * @return null
     */
    public function testFormFileParameters(array $formParameters = [])
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi2\Tests\Expected\Parameters\Endpoint\TestFormFileParameters($formParameters));
    }
    /**
     * @param string|resource $testBinary
     * @throws \Jane\Component\OpenApi2\Tests\Expected\Parameters\Exception\BadResponseException
     *
     * @return null
     */
    public function testBinaryBody($testBinary)
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi2\Tests\Expected\Parameters\Endpoint\TestBinaryBody($testBinary));
    }
    /**
     * @param string $testString
     * @param int $testInteger
     * @param float $testFloat
     * @throws \Jane\Component\OpenApi2\Tests\Expected\Parameters\Exception\BadResponseException
     *
     * @return null
     */
    public function testPathParameters(string $testString, int $testInteger, float $testFloat)
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi2\Tests\Expected\Parameters\Endpoint\TestPathParameters($testString, $testInteger, $testFloat));
    }
    /**
     * @param int $testInteger
     * @throws \Jane\Component\OpenApi2\Tests\Expected\Parameters\Exception\BadResponseException
     *
     * @return null
     */
    public function getByTestInteger(int $testInteger)
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi2\Tests\Expected\Parameters\Endpoint\GetByTestInteger($testInteger));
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
        $normalizers = [new \Symfony\Component\Serializer\Normalizer\ArrayDenormalizer(), new \Jane\Component\OpenApi2\Tests\Expected\Parameters\Normalizer\JaneObjectNormalizer(), new \Symfony\Component\Serializer\Normalizer\BackedEnumNormalizer(), new \Jane\Component\JsonSchemaRuntime\Normalizer\StdClassNormalizer()];
        if (count($additionalNormalizers) > 0) {
            $normalizers = array_merge($normalizers, $additionalNormalizers);
        }
        $serializer = new \Symfony\Component\Serializer\Serializer($normalizers, [new \Symfony\Component\Serializer\Encoder\JsonEncoder(new \Symfony\Component\Serializer\Encoder\JsonEncode(), new \Symfony\Component\Serializer\Encoder\JsonDecode(['json_decode_associative' => true])), new \Jane\Component\OpenApi2\Tests\Expected\Parameters\Runtime\Client\FormEncoder()]);
        return new static($httpClient, $serializer);
    }
}