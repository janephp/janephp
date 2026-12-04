<?php

namespace Jane\Component\OpenApi31\Tests\Expected\NamingCollisions;

class Client extends \Jane\Component\OpenApi31\Tests\Expected\NamingCollisions\Runtime\Client\Client
{
    /**
     * @param string $this2
     * @throws \Jane\Component\OpenApi31\Tests\Expected\NamingCollisions\Exception\BadResponseException
     *
     * @return null
     */
    public function getThis(string $this2)
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi31\Tests\Expected\NamingCollisions\Endpoint\GetThis($this2));
    }
    /**
     * @param int $_1st
     * @throws \Jane\Component\OpenApi31\Tests\Expected\NamingCollisions\Exception\BadResponseException
     *
     * @return null
     */
    public function getFirst(int $_1st)
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi31\Tests\Expected\NamingCollisions\Endpoint\GetFirst($_1st));
    }
    /**
     * @param string $queryParameters2
     * @param string $headerParameters2
     * @param string $body
     * @param string $accept2
     * @param string $requestBody2
     * @param null|\Jane\Component\OpenApi31\Tests\Expected\NamingCollisions\Model\FooBar $requestBody
     * @param array{
     *    "limit"?: int,
     * } $queryParameters
     * @param array{
     *    "X-Trace"?: string,
     * } $headerParameters
     * @param array $accept Accept content header application/json|application/xml
     * @throws \Jane\Component\OpenApi31\Tests\Expected\NamingCollisions\Exception\BadResponseException
     *
     * @return \Jane\Component\OpenApi31\Tests\Expected\NamingCollisions\Model\FooBar|string
     */
    public function postReserved(string $queryParameters2, string $headerParameters2, string $body, string $accept2, string $requestBody2, ?\Jane\Component\OpenApi31\Tests\Expected\NamingCollisions\Model\FooBar $requestBody = null, array $queryParameters = [], array $headerParameters = [], array $accept = [])
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi31\Tests\Expected\NamingCollisions\Endpoint\PostReserved($queryParameters2, $headerParameters2, $body, $accept2, $requestBody2, $requestBody, $queryParameters, $headerParameters, $accept));
    }
    /**
     * @param string $accept
     * @throws \Jane\Component\OpenApi31\Tests\Expected\NamingCollisions\Exception\BadResponseException
     *
     * @return null
     */
    public function getAccept(string $accept)
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi31\Tests\Expected\NamingCollisions\Endpoint\GetAccept($accept));
    }
    /**
     * @param int $userId
     * @param int $userId2
     * @throws \Jane\Component\OpenApi31\Tests\Expected\NamingCollisions\Exception\BadResponseException
     *
     * @return null
     */
    public function getUser(int $userId, int $userId2)
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi31\Tests\Expected\NamingCollisions\Endpoint\GetUser($userId, $userId2));
    }
    /**
     * @param string $itemId
     * @throws \Jane\Component\OpenApi31\Tests\Expected\NamingCollisions\Exception\BadResponseException
     *
     * @return null
     */
    public function getItemByItemId(string $itemId)
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi31\Tests\Expected\NamingCollisions\Endpoint\GetItemByItemId($itemId));
    }
    /**
     * @throws \Jane\Component\OpenApi31\Tests\Expected\NamingCollisions\Exception\BadResponseException
     *
     * @return null
     */
    public function _123start()
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi31\Tests\Expected\NamingCollisions\Endpoint\_123start());
    }
    /**
     * @throws \Jane\Component\OpenApi31\Tests\Expected\NamingCollisions\Exception\BadResponseException
     *
     * @return null
     */
    public function create2()
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi31\Tests\Expected\NamingCollisions\Endpoint\Create());
    }
    /**
     * @throws \Jane\Component\OpenApi31\Tests\Expected\NamingCollisions\Exception\BadResponseException
     *
     * @return null
     */
    public function executeEndpoint2()
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi31\Tests\Expected\NamingCollisions\Endpoint\ExecuteEndpoint());
    }
    /**
     * @throws \Jane\Component\OpenApi31\Tests\Expected\NamingCollisions\Exception\BadResponseException
     *
     * @return null
     */
    public function stream2()
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi31\Tests\Expected\NamingCollisions\Endpoint\Stream());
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
        $normalizers = [new \Symfony\Component\Serializer\Normalizer\ArrayDenormalizer(), new \Jane\Component\OpenApi31\Tests\Expected\NamingCollisions\Normalizer\JaneObjectNormalizer(), new \Symfony\Component\Serializer\Normalizer\BackedEnumNormalizer(), new \Jane\Component\JsonSchemaRuntime\Normalizer\StdClassNormalizer()];
        if (count($additionalNormalizers) > 0) {
            $normalizers = array_merge($normalizers, $additionalNormalizers);
        }
        $serializer = new \Symfony\Component\Serializer\Serializer($normalizers, [new \Symfony\Component\Serializer\Encoder\JsonEncoder(new \Symfony\Component\Serializer\Encoder\JsonEncode(), new \Symfony\Component\Serializer\Encoder\JsonDecode(['json_decode_associative' => true])), new \Jane\Component\OpenApi31\Tests\Expected\NamingCollisions\Runtime\Client\FormEncoder()]);
        return new static($httpClient, $serializer);
    }
}