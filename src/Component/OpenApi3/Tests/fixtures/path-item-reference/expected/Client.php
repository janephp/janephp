<?php

namespace Jane\Component\OpenApi3\Tests\Expected\PathItemReference;

class Client extends \Jane\Component\OpenApi3\Tests\Expected\PathItemReference\Runtime\Client\Client
{
    /**
     * @throws \Jane\Component\OpenApi3\Tests\Expected\PathItemReference\Exception\BadResponseException
     *
     * @return \Jane\Component\OpenApi3\Tests\Expected\PathItemReference\Model\Pet[]
     */
    public function listPets()
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi3\Tests\Expected\PathItemReference\Endpoint\ListPets());
    }
    /**
     * @param null|\Jane\Component\OpenApi3\Tests\Expected\PathItemReference\Model\Pet $requestBody
     * @throws \Jane\Component\OpenApi3\Tests\Expected\PathItemReference\Exception\BadResponseException
     *
     * @return null
     */
    public function createPet(?\Jane\Component\OpenApi3\Tests\Expected\PathItemReference\Model\Pet $requestBody = null)
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi3\Tests\Expected\PathItemReference\Endpoint\CreatePet($requestBody));
    }
    /**
     * @param int $id
     * @throws \Jane\Component\OpenApi3\Tests\Expected\PathItemReference\Exception\BadResponseException
     *
     * @return \Jane\Component\OpenApi3\Tests\Expected\PathItemReference\Model\Pet
     */
    public function getPet(int $id)
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi3\Tests\Expected\PathItemReference\Endpoint\GetPet($id));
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
        $normalizers = [new \Symfony\Component\Serializer\Normalizer\ArrayDenormalizer(), new \Jane\Component\OpenApi3\Tests\Expected\PathItemReference\Normalizer\JaneObjectNormalizer(), new \Symfony\Component\Serializer\Normalizer\BackedEnumNormalizer(), new \Jane\Component\JsonSchemaRuntime\Normalizer\StdClassNormalizer()];
        if (count($additionalNormalizers) > 0) {
            $normalizers = array_merge($normalizers, $additionalNormalizers);
        }
        $serializer = new \Symfony\Component\Serializer\Serializer($normalizers, [new \Symfony\Component\Serializer\Encoder\JsonEncoder(new \Symfony\Component\Serializer\Encoder\JsonEncode(), new \Symfony\Component\Serializer\Encoder\JsonDecode(['json_decode_associative' => true])), new \Jane\Component\OpenApi3\Tests\Expected\PathItemReference\Runtime\Client\FormEncoder()]);
        return new static($httpClient, $serializer);
    }
}