<?php

namespace Jane\Component\OpenApi2\Tests\Expected\ModelInResponse;

class Client extends \Jane\Component\OpenApi2\Tests\Expected\ModelInResponse\Runtime\Client\Client
{
    /**
     * @throws \Jane\Component\OpenApi2\Tests\Expected\ModelInResponse\Exception\BadResponseException
     *
     * @return \Jane\Component\OpenApi2\Tests\Expected\ModelInResponse\Model\EmptySpace
     */
    public function getEmptyTest()
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi2\Tests\Expected\ModelInResponse\Endpoint\GetEmptyTest());
    }
    /**
     * @throws \Jane\Component\OpenApi2\Tests\Expected\ModelInResponse\Exception\GetTestBadRequestException
     * @throws \Jane\Component\OpenApi2\Tests\Expected\ModelInResponse\Exception\GetTestNotFoundException
     * @throws \Jane\Component\OpenApi2\Tests\Expected\ModelInResponse\Exception\BadResponseException
     *
     * @return \Jane\Component\OpenApi2\Tests\Expected\ModelInResponse\Model\Schema
     */
    public function getTest()
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi2\Tests\Expected\ModelInResponse\Endpoint\GetTest());
    }
    /**
     * @param int $id id
     * @throws \Jane\Component\OpenApi2\Tests\Expected\ModelInResponse\Exception\GetTestByIdBadRequestException
     * @throws \Jane\Component\OpenApi2\Tests\Expected\ModelInResponse\Exception\GetTestByIdNotFoundException
     * @throws \Jane\Component\OpenApi2\Tests\Expected\ModelInResponse\Exception\BadResponseException
     *
     * @return \Jane\Component\OpenApi2\Tests\Expected\ModelInResponse\Model\TestIdGetResponse200
     */
    public function getTestById(int $id)
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi2\Tests\Expected\ModelInResponse\Endpoint\GetTestById($id));
    }
    /**
     * @throws \Jane\Component\OpenApi2\Tests\Expected\ModelInResponse\Exception\BadResponseException
     *
     * @return \Jane\Component\OpenApi2\Tests\Expected\ModelInResponse\Model\Schema[]
     */
    public function getTestList()
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi2\Tests\Expected\ModelInResponse\Endpoint\GetTestList());
    }
    /**
     * @throws \Jane\Component\OpenApi2\Tests\Expected\ModelInResponse\Exception\GetTestComplexListDefaultException
     *
     * @return array|\Jane\Component\OpenApi2\Tests\Expected\ModelInResponse\Model\TestComplexListGetResponsedefault
     */
    public function getTestComplexList()
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi2\Tests\Expected\ModelInResponse\Endpoint\GetTestComplexList());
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
        $normalizers = [new \Symfony\Component\Serializer\Normalizer\ArrayDenormalizer(), new \Jane\Component\OpenApi2\Tests\Expected\ModelInResponse\Normalizer\JaneObjectNormalizer(), new \Symfony\Component\Serializer\Normalizer\BackedEnumNormalizer(), new \Jane\Component\JsonSchemaRuntime\Normalizer\StdClassNormalizer()];
        if (count($additionalNormalizers) > 0) {
            $normalizers = array_merge($normalizers, $additionalNormalizers);
        }
        $serializer = new \Symfony\Component\Serializer\Serializer($normalizers, [new \Symfony\Component\Serializer\Encoder\JsonEncoder(new \Symfony\Component\Serializer\Encoder\JsonEncode(), new \Symfony\Component\Serializer\Encoder\JsonDecode(['json_decode_associative' => true])), new \Jane\Component\OpenApi2\Tests\Expected\ModelInResponse\Runtime\Client\FormEncoder()]);
        return new static($httpClient, $serializer);
    }
}