<?php

namespace Jane\Component\OpenApi31\Tests\Expected\ParameterDefaults;

class Client extends \Jane\Component\OpenApi31\Tests\Expected\ParameterDefaults\Runtime\Client\Client
{
    /**
     * @param string $id
     * @param string|null $version
     * @param null|\Jane\Component\OpenApi31\Tests\Expected\ParameterDefaults\Model\Item $requestBody
     * @param array{
     *    "limit"?: int,
     *    "sort"?: string,
     * } $queryParameters
     * @param array{
     *    "X-Api-Version"?: string,
     * } $headerParameters
     * @throws \Jane\Component\OpenApi31\Tests\Expected\ParameterDefaults\Exception\BadResponseException
     *
     * @return null
     */
    public function putItem(string $id, ?string $version = null, ?\Jane\Component\OpenApi31\Tests\Expected\ParameterDefaults\Model\Item $requestBody = null, array $queryParameters = [], array $headerParameters = [])
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi31\Tests\Expected\ParameterDefaults\Endpoint\PutItem($id, $version, $requestBody, $queryParameters, $headerParameters));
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
        $normalizers = [new \Symfony\Component\Serializer\Normalizer\ArrayDenormalizer(), new \Jane\Component\OpenApi31\Tests\Expected\ParameterDefaults\Normalizer\JaneObjectNormalizer(), new \Symfony\Component\Serializer\Normalizer\BackedEnumNormalizer(), new \Jane\Component\JsonSchemaRuntime\Normalizer\StdClassNormalizer()];
        if (count($additionalNormalizers) > 0) {
            $normalizers = array_merge($normalizers, $additionalNormalizers);
        }
        $serializer = new \Symfony\Component\Serializer\Serializer($normalizers, [new \Symfony\Component\Serializer\Encoder\JsonEncoder(new \Symfony\Component\Serializer\Encoder\JsonEncode(), new \Symfony\Component\Serializer\Encoder\JsonDecode(['json_decode_associative' => true])), new \Jane\Component\OpenApi31\Tests\Expected\ParameterDefaults\Runtime\Client\FormEncoder()]);
        return new static($httpClient, $serializer);
    }
}