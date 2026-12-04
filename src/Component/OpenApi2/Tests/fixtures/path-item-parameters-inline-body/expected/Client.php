<?php

namespace Jane\Component\OpenApi2\Tests\Expected\PathItemParametersInlineBody;

class Client extends \Jane\Component\OpenApi2\Tests\Expected\PathItemParametersInlineBody\Runtime\Client\Client
{
    /**
     * @param int $ownerId
     * @param \Jane\Component\OpenApi2\Tests\Expected\PathItemParametersInlineBody\Model\OwnersOwnerIdPetsPostBody $pet
     * @throws \Jane\Component\OpenApi2\Tests\Expected\PathItemParametersInlineBody\Exception\BadResponseException
     *
     * @return null
     */
    public function createPet(int $ownerId, \Jane\Component\OpenApi2\Tests\Expected\PathItemParametersInlineBody\Model\OwnersOwnerIdPetsPostBody $pet)
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi2\Tests\Expected\PathItemParametersInlineBody\Endpoint\CreatePet($ownerId, $pet));
    }
    /**
     * @throws \Jane\Component\OpenApi2\Tests\Expected\PathItemParametersInlineBody\Exception\BadResponseException
     *
     * @return \Jane\Component\OpenApi2\Tests\Expected\PathItemParametersInlineBody\Model\Owner[]
     */
    public function listOwners()
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi2\Tests\Expected\PathItemParametersInlineBody\Endpoint\ListOwners());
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
        $normalizers = [new \Symfony\Component\Serializer\Normalizer\ArrayDenormalizer(), new \Jane\Component\OpenApi2\Tests\Expected\PathItemParametersInlineBody\Normalizer\JaneObjectNormalizer(), new \Symfony\Component\Serializer\Normalizer\BackedEnumNormalizer(), new \Jane\Component\JsonSchemaRuntime\Normalizer\StdClassNormalizer()];
        if (count($additionalNormalizers) > 0) {
            $normalizers = array_merge($normalizers, $additionalNormalizers);
        }
        $serializer = new \Symfony\Component\Serializer\Serializer($normalizers, [new \Symfony\Component\Serializer\Encoder\JsonEncoder(new \Symfony\Component\Serializer\Encoder\JsonEncode(), new \Symfony\Component\Serializer\Encoder\JsonDecode(['json_decode_associative' => true])), new \Jane\Component\OpenApi2\Tests\Expected\PathItemParametersInlineBody\Runtime\Client\FormEncoder()]);
        return new static($httpClient, $serializer);
    }
}