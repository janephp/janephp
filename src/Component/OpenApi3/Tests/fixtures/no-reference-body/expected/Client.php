<?php

namespace Jane\Component\OpenApi3\Tests\Expected\NoReferenceBody;

class Client extends \Jane\Component\OpenApi3\Tests\Expected\NoReferenceBody\Runtime\Client\Client
{
    /**
     * @param \Jane\Component\OpenApi3\Tests\Expected\NoReferenceBody\Model\TestGetBody $requestBody
     * @throws \Jane\Component\OpenApi3\Tests\Expected\NoReferenceBody\Exception\GetTestDefaultException
     *
     * @return null
     */
    public function getTest(\Jane\Component\OpenApi3\Tests\Expected\NoReferenceBody\Model\TestGetBody $requestBody)
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi3\Tests\Expected\NoReferenceBody\Endpoint\GetTest($requestBody));
    }
    /**
     * @param \Jane\Component\OpenApi3\Tests\Expected\NoReferenceBody\Model\TestPostBody $requestBody
     * @throws \Jane\Component\OpenApi3\Tests\Expected\NoReferenceBody\Exception\TestDefaultException
     *
     * @return null
     */
    public function test(\Jane\Component\OpenApi3\Tests\Expected\NoReferenceBody\Model\TestPostBody $requestBody)
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi3\Tests\Expected\NoReferenceBody\Endpoint\Test($requestBody));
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
        $normalizers = [new \Symfony\Component\Serializer\Normalizer\ArrayDenormalizer(), new \Jane\Component\OpenApi3\Tests\Expected\NoReferenceBody\Normalizer\JaneObjectNormalizer(), new \Symfony\Component\Serializer\Normalizer\BackedEnumNormalizer(), new \Jane\Component\JsonSchemaRuntime\Normalizer\StdClassNormalizer()];
        if (count($additionalNormalizers) > 0) {
            $normalizers = array_merge($normalizers, $additionalNormalizers);
        }
        $serializer = new \Symfony\Component\Serializer\Serializer($normalizers, [new \Symfony\Component\Serializer\Encoder\JsonEncoder(new \Symfony\Component\Serializer\Encoder\JsonEncode(), new \Symfony\Component\Serializer\Encoder\JsonDecode(['json_decode_associative' => true])), new \Jane\Component\OpenApi3\Tests\Expected\NoReferenceBody\Runtime\Client\FormEncoder()]);
        return new static($httpClient, $serializer);
    }
}