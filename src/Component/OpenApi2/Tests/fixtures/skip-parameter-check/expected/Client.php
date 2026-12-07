<?php

namespace Jane\OpenApi2\Tests\Expected\SkipParameterCheck;

class Client extends \Jane\OpenApi2\Tests\Expected\SkipParameterCheck\Runtime\Client\Client
{
    /**
     * @param string $testPath
     * @param array|null $testBody
     * @param array{
     *    "testQuery": string,
     *    "testQuerySkipped": string,
     * } $queryParameters
     * @param array{
     *    "testHeader"?: string,
     *    "testHeaderSkipped"?: string,
     * } $headerParameters
     * @throws \Jane\OpenApi2\Tests\Expected\SkipParameterCheck\Exception\BadResponseException
     *
     * @return null
     */
    public function testGetWithPathParameters(string $testPath, ?array $testBody, array $queryParameters, array $headerParameters = [])
    {
        return $this->executeEndpoint(new \Jane\OpenApi2\Tests\Expected\SkipParameterCheck\Endpoint\TestGetWithPathParameters($testPath, $testBody, $queryParameters, $headerParameters));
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
        $normalizers = [new \Symfony\Component\Serializer\Normalizer\ArrayDenormalizer(), new \Jane\OpenApi2\Tests\Expected\SkipParameterCheck\Normalizer\JaneObjectNormalizer(), new \Symfony\Component\Serializer\Normalizer\BackedEnumNormalizer(), new \Jane\Component\JsonSchemaRuntime\Normalizer\StdClassNormalizer()];
        if (count($additionalNormalizers) > 0) {
            $normalizers = array_merge($normalizers, $additionalNormalizers);
        }
        $serializer = new \Symfony\Component\Serializer\Serializer($normalizers, [new \Symfony\Component\Serializer\Encoder\JsonEncoder(new \Symfony\Component\Serializer\Encoder\JsonEncode(), new \Symfony\Component\Serializer\Encoder\JsonDecode(['json_decode_associative' => true])), new \Jane\OpenApi2\Tests\Expected\SkipParameterCheck\Runtime\Client\FormEncoder()]);
        return new static($httpClient, $serializer);
    }
}