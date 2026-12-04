<?php

namespace Jane\Component\OpenApi31\Tests\Expected\LazyRuntime;

class Client extends \Jane\Component\OpenApi31\Tests\Expected\LazyRuntime\Runtime\Client\Client
{
    /**
     * @throws \Jane\Component\OpenApi31\Tests\Expected\LazyRuntime\Exception\BadResponseException
     *
     * @return \Jane\Component\OpenApi31\Tests\Expected\LazyRuntime\Model\Extras
     */
    public function getExtras()
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi31\Tests\Expected\LazyRuntime\Endpoint\GetExtras());
    }
    /**
     * @param string $id
     * @throws \Jane\Component\OpenApi31\Tests\Expected\LazyRuntime\Exception\BadResponseException
     *
     * @return \Jane\Component\OpenApi31\Tests\Expected\LazyRuntime\Model\Pet
     */
    public function getPet(string $id)
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi31\Tests\Expected\LazyRuntime\Endpoint\GetPet($id));
    }
    /**
     * @throws \Jane\Component\OpenApi31\Tests\Expected\LazyRuntime\Exception\BadResponseException
     *
     * @return \Jane\Component\OpenApi31\Tests\Expected\LazyRuntime\Model\Circle
     */
    public function getShape()
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi31\Tests\Expected\LazyRuntime\Endpoint\GetShape());
    }
    /**
     * @throws \Jane\Component\OpenApi31\Tests\Expected\LazyRuntime\Exception\GetCachedNotFoundException
     * @throws \Jane\Component\OpenApi31\Tests\Expected\LazyRuntime\Exception\BadResponseException
     *
     * @return \Jane\Component\OpenApi31\Tests\Expected\LazyRuntime\Model\Extras|null
     */
    public function getCached()
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi31\Tests\Expected\LazyRuntime\Endpoint\GetCached());
    }
    /**
     * @throws \Jane\Component\OpenApi31\Tests\Expected\LazyRuntime\Exception\BadResponseException
     *
     * @return \Jane\Component\OpenApi31\Tests\Expected\LazyRuntime\Model\Status
     */
    public function getStatus()
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi31\Tests\Expected\LazyRuntime\Endpoint\GetStatus());
    }
    /**
     * @param \Jane\Component\OpenApi31\Tests\Expected\LazyRuntime\Model\Status $requestBody
     * @throws \Jane\Component\OpenApi31\Tests\Expected\LazyRuntime\Exception\BadResponseException
     *
     * @return \Jane\Component\OpenApi31\Tests\Expected\LazyRuntime\Model\Status
     */
    public function putStatus(\Jane\Component\OpenApi31\Tests\Expected\LazyRuntime\Model\Status $requestBody)
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi31\Tests\Expected\LazyRuntime\Endpoint\PutStatus($requestBody));
    }
    /**
     * @param \stdClass $requestBody
     * @throws \Jane\Component\OpenApi31\Tests\Expected\LazyRuntime\Exception\BadResponseException
     *
     * @return null
     */
    public function postFreeForm(\stdClass $requestBody)
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi31\Tests\Expected\LazyRuntime\Endpoint\PostFreeForm($requestBody));
    }
    /**
     * @param \stdClass $requestBody
     * @throws \Jane\Component\OpenApi31\Tests\Expected\LazyRuntime\Exception\BadResponseException
     *
     * @return null
     */
    public function postAlias(\stdClass $requestBody)
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi31\Tests\Expected\LazyRuntime\Endpoint\PostAlias($requestBody));
    }
    /**
     * @param \stdClass $requestBody
     * @throws \Jane\Component\OpenApi31\Tests\Expected\LazyRuntime\Exception\BadResponseException
     *
     * @return null
     */
    public function postMap(\stdClass $requestBody)
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi31\Tests\Expected\LazyRuntime\Endpoint\PostMap($requestBody));
    }
    /**
     * @param \Jane\Component\OpenApi31\Tests\Expected\LazyRuntime\Model\Event $requestBody
     * @throws \Jane\Component\OpenApi31\Tests\Expected\LazyRuntime\Exception\BadResponseException
     *
     * @return \Jane\Component\OpenApi31\Tests\Expected\LazyRuntime\Model\Event
     */
    public function postEvent(\Jane\Component\OpenApi31\Tests\Expected\LazyRuntime\Model\Event $requestBody)
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi31\Tests\Expected\LazyRuntime\Endpoint\PostEvent($requestBody));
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
        $normalizers = [new \Symfony\Component\Serializer\Normalizer\ArrayDenormalizer(), new \Jane\Component\OpenApi31\Tests\Expected\LazyRuntime\Normalizer\JaneObjectNormalizer(), new \Symfony\Component\Serializer\Normalizer\BackedEnumNormalizer(), new \Jane\Component\JsonSchemaRuntime\Normalizer\StdClassNormalizer()];
        if (count($additionalNormalizers) > 0) {
            $normalizers = array_merge($normalizers, $additionalNormalizers);
        }
        $serializer = new \Symfony\Component\Serializer\Serializer($normalizers, [new \Symfony\Component\Serializer\Encoder\JsonEncoder(new \Symfony\Component\Serializer\Encoder\JsonEncode(), new \Symfony\Component\Serializer\Encoder\JsonDecode(['json_decode_associative' => true])), new \Jane\Component\OpenApi31\Tests\Expected\LazyRuntime\Runtime\Client\FormEncoder()]);
        return new static($httpClient, $serializer);
    }
}