<?php

namespace Jane\Component\OpenApi2\Tests\Expected\NamingCollisions;

class Client extends \Jane\Component\OpenApi2\Tests\Expected\NamingCollisions\Runtime\Client\Client
{
    /**
     * @param string $this2
     * @throws \Jane\Component\OpenApi2\Tests\Expected\NamingCollisions\Exception\BadResponseException
     *
     * @return null
     */
    public function getThis(string $this2)
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi2\Tests\Expected\NamingCollisions\Endpoint\GetThis($this2));
    }
    /**
     * @param int $_1st
     * @throws \Jane\Component\OpenApi2\Tests\Expected\NamingCollisions\Exception\BadResponseException
     *
     * @return null
     */
    public function getFirst(int $_1st)
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi2\Tests\Expected\NamingCollisions\Endpoint\GetFirst($_1st));
    }
    /**
     * @param string $queryParameters2
     * @param string $formParameters
     * @param string $headerParameters2
     * @param string $body
     * @param array{
     *    "limit"?: int,
     * } $queryParameters
     * @param array{
     *    "X-Trace"?: string,
     * } $headerParameters
     * @throws \Jane\Component\OpenApi2\Tests\Expected\NamingCollisions\Exception\BadResponseException
     *
     * @return null
     */
    public function getReserved(string $queryParameters2, string $formParameters, string $headerParameters2, string $body, array $queryParameters = [], array $headerParameters = [])
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi2\Tests\Expected\NamingCollisions\Endpoint\GetReserved($queryParameters2, $formParameters, $headerParameters2, $body, $queryParameters, $headerParameters));
    }
    /**
     * @param int $userId
     * @param int $userId2
     * @throws \Jane\Component\OpenApi2\Tests\Expected\NamingCollisions\Exception\BadResponseException
     *
     * @return null
     */
    public function getUser(int $userId, int $userId2)
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi2\Tests\Expected\NamingCollisions\Endpoint\GetUser($userId, $userId2));
    }
    /**
     * @param string $itemId
     * @throws \Jane\Component\OpenApi2\Tests\Expected\NamingCollisions\Exception\BadResponseException
     *
     * @return null
     */
    public function getItemByItemId(string $itemId)
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi2\Tests\Expected\NamingCollisions\Endpoint\GetItemByItemId($itemId));
    }
    /**
     * @param \Jane\Component\OpenApi2\Tests\Expected\NamingCollisions\Model\FooBar $queryParameters2
     * @param array{
     *    "limit"?: int,
     * } $queryParameters
     * @throws \Jane\Component\OpenApi2\Tests\Expected\NamingCollisions\Exception\BadResponseException
     *
     * @return null
     */
    public function postBodyNamedQueryParameters(\Jane\Component\OpenApi2\Tests\Expected\NamingCollisions\Model\FooBar $queryParameters2, array $queryParameters = [])
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi2\Tests\Expected\NamingCollisions\Endpoint\PostBodyNamedQueryParameters($queryParameters2, $queryParameters));
    }
    /**
     * @param string $id
     * @param \Jane\Component\OpenApi2\Tests\Expected\NamingCollisions\Model\FooBar $id2
     * @throws \Jane\Component\OpenApi2\Tests\Expected\NamingCollisions\Exception\BadResponseException
     *
     * @return null
     */
    public function postBodyNamedLikePath(string $id, \Jane\Component\OpenApi2\Tests\Expected\NamingCollisions\Model\FooBar $id2)
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi2\Tests\Expected\NamingCollisions\Endpoint\PostBodyNamedLikePath($id, $id2));
    }
    /**
     * @throws \Jane\Component\OpenApi2\Tests\Expected\NamingCollisions\Exception\BadResponseException
     *
     * @return null
     */
    public function _123start()
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi2\Tests\Expected\NamingCollisions\Endpoint\_123start());
    }
    /**
     * @throws \Jane\Component\OpenApi2\Tests\Expected\NamingCollisions\Exception\BadResponseException
     *
     * @return null
     */
    public function create2()
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi2\Tests\Expected\NamingCollisions\Endpoint\Create());
    }
    /**
     * @throws \Jane\Component\OpenApi2\Tests\Expected\NamingCollisions\Exception\BadResponseException
     *
     * @return null
     */
    public function executeEndpoint2()
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi2\Tests\Expected\NamingCollisions\Endpoint\ExecuteEndpoint());
    }
    /**
     * @throws \Jane\Component\OpenApi2\Tests\Expected\NamingCollisions\Exception\BadResponseException
     *
     * @return null
     */
    public function stream2()
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi2\Tests\Expected\NamingCollisions\Endpoint\Stream());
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
        $normalizers = [new \Symfony\Component\Serializer\Normalizer\ArrayDenormalizer(), new \Jane\Component\OpenApi2\Tests\Expected\NamingCollisions\Normalizer\JaneObjectNormalizer(), new \Symfony\Component\Serializer\Normalizer\BackedEnumNormalizer(), new \Jane\Component\JsonSchemaRuntime\Normalizer\StdClassNormalizer()];
        if (count($additionalNormalizers) > 0) {
            $normalizers = array_merge($normalizers, $additionalNormalizers);
        }
        $serializer = new \Symfony\Component\Serializer\Serializer($normalizers, [new \Symfony\Component\Serializer\Encoder\JsonEncoder(new \Symfony\Component\Serializer\Encoder\JsonEncode(), new \Symfony\Component\Serializer\Encoder\JsonDecode(['json_decode_associative' => true])), new \Jane\Component\OpenApi2\Tests\Expected\NamingCollisions\Runtime\Client\FormEncoder()]);
        return new static($httpClient, $serializer);
    }
}