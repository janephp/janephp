<?php

namespace Jane\Component\OpenApi2\Tests\Expected\LazyRuntime;

class Client extends \Jane\Component\OpenApi2\Tests\Expected\LazyRuntime\Runtime\Client\Client
{
    /**
     * @throws \Jane\Component\OpenApi2\Tests\Expected\LazyRuntime\Exception\BadResponseException
     *
     * @return \Jane\Component\OpenApi2\Tests\Expected\LazyRuntime\Model\Extras
     */
    public function getExtras()
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi2\Tests\Expected\LazyRuntime\Endpoint\GetExtras());
    }
    /**
     * @param string $id
     * @throws \Jane\Component\OpenApi2\Tests\Expected\LazyRuntime\Exception\BadResponseException
     *
     * @return \Jane\Component\OpenApi2\Tests\Expected\LazyRuntime\Model\Pet
     */
    public function getPet(string $id)
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi2\Tests\Expected\LazyRuntime\Endpoint\GetPet($id));
    }
    /**
     * @throws \Jane\Component\OpenApi2\Tests\Expected\LazyRuntime\Exception\BadResponseException
     *
     * @return \Jane\Component\OpenApi2\Tests\Expected\LazyRuntime\Model\Extras|null
     */
    public function getCached()
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi2\Tests\Expected\LazyRuntime\Endpoint\GetCached());
    }
    /**
     * @throws \Jane\Component\OpenApi2\Tests\Expected\LazyRuntime\Exception\BadResponseException
     *
     * @return \Jane\Component\OpenApi2\Tests\Expected\LazyRuntime\Model\Status
     */
    public function getStatus()
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi2\Tests\Expected\LazyRuntime\Endpoint\GetStatus());
    }
    /**
     * @param \Jane\Component\OpenApi2\Tests\Expected\LazyRuntime\Model\Status $body
     * @throws \Jane\Component\OpenApi2\Tests\Expected\LazyRuntime\Exception\BadResponseException
     *
     * @return \Jane\Component\OpenApi2\Tests\Expected\LazyRuntime\Model\Status
     */
    public function putStatus(\Jane\Component\OpenApi2\Tests\Expected\LazyRuntime\Model\Status $body)
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi2\Tests\Expected\LazyRuntime\Endpoint\PutStatus($body));
    }
    /**
     * @param \stdClass $body
     * @throws \Jane\Component\OpenApi2\Tests\Expected\LazyRuntime\Exception\BadResponseException
     *
     * @return null
     */
    public function postFreeForm(\stdClass $body)
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi2\Tests\Expected\LazyRuntime\Endpoint\PostFreeForm($body));
    }
    /**
     * @param \stdClass $body
     * @throws \Jane\Component\OpenApi2\Tests\Expected\LazyRuntime\Exception\BadResponseException
     *
     * @return null
     */
    public function postAlias(\stdClass $body)
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi2\Tests\Expected\LazyRuntime\Endpoint\PostAlias($body));
    }
    /**
     * @param \stdClass $body
     * @throws \Jane\Component\OpenApi2\Tests\Expected\LazyRuntime\Exception\BadResponseException
     *
     * @return null
     */
    public function postMap(\stdClass $body)
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi2\Tests\Expected\LazyRuntime\Endpoint\PostMap($body));
    }
    /**
     * @param \Jane\Component\OpenApi2\Tests\Expected\LazyRuntime\Model\Event $body
     * @throws \Jane\Component\OpenApi2\Tests\Expected\LazyRuntime\Exception\BadResponseException
     *
     * @return \Jane\Component\OpenApi2\Tests\Expected\LazyRuntime\Model\Event
     */
    public function postEvent(\Jane\Component\OpenApi2\Tests\Expected\LazyRuntime\Model\Event $body)
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi2\Tests\Expected\LazyRuntime\Endpoint\PostEvent($body));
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
            $plugins[] = new \Jane\Component\OpenApiRuntime\Client\Plugin\ServerUrlHttpClient('https://example.com');
        }
        if (count($additionalPlugins) > 0) {
            $plugins = array_merge($plugins, $additionalPlugins);
        }
        foreach ($plugins as $plugin) {
            $httpClient = $plugin($httpClient);
        }
        $normalizers = [new \Symfony\Component\Serializer\Normalizer\ArrayDenormalizer(), new \Jane\Component\OpenApi2\Tests\Expected\LazyRuntime\Normalizer\JaneObjectNormalizer(), new \Symfony\Component\Serializer\Normalizer\BackedEnumNormalizer(), new \Jane\Component\JsonSchemaRuntime\Normalizer\StdClassNormalizer()];
        if (count($additionalNormalizers) > 0) {
            $normalizers = array_merge($normalizers, $additionalNormalizers);
        }
        $serializer = new \Symfony\Component\Serializer\Serializer($normalizers, [new \Symfony\Component\Serializer\Encoder\JsonEncoder(new \Symfony\Component\Serializer\Encoder\JsonEncode(), new \Symfony\Component\Serializer\Encoder\JsonDecode(['json_decode_associative' => true])), new \Jane\Component\OpenApi2\Tests\Expected\LazyRuntime\Runtime\Client\FormEncoder()]);
        return new static($httpClient, $serializer);
    }
}