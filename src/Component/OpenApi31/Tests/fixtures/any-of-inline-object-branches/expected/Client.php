<?php

namespace Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches;

class Client extends \Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Runtime\Client\Client
{
    /**
     * @throws \Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Exception\TokenPostBadRequestException
     * @throws \Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Exception\BadResponseException
     *
     * @return \Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Model\TokenPostResponse200
     */
    public function tokenPost()
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Endpoint\TokenPost());
    }
    /**
     * @throws \Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Exception\BadResponseException
     *
     * @return \Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Model\GrantPostResponse200AnyOf0|\Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Model\GrantPostResponse200AnyOf1
     */
    public function grantPost()
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Endpoint\GrantPost());
    }
    /**
     * @throws \Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Exception\BadResponseException
     *
     * @return (\Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Model\GrantsGetResponse200ItemAnyOf0|\Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Model\GrantsGetResponse200ItemAnyOf1)[]
     */
    public function grantsGet()
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Endpoint\GrantsGet());
    }
    /**
     * @throws \Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Exception\SessionPostBadRequestException
     * @throws \Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Exception\BadResponseException
     *
     * @return \Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Model\SessionPostResponse200OneOf0|\Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Model\SessionPostResponse200OneOf1
     */
    public function sessionPost()
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Endpoint\SessionPost());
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
        $normalizers = [new \Symfony\Component\Serializer\Normalizer\ArrayDenormalizer(), new \Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Normalizer\JaneObjectNormalizer(), new \Symfony\Component\Serializer\Normalizer\BackedEnumNormalizer(), new \Jane\Component\JsonSchemaRuntime\Normalizer\StdClassNormalizer()];
        if (count($additionalNormalizers) > 0) {
            $normalizers = array_merge($normalizers, $additionalNormalizers);
        }
        $serializer = new \Symfony\Component\Serializer\Serializer($normalizers, [new \Symfony\Component\Serializer\Encoder\JsonEncoder(new \Symfony\Component\Serializer\Encoder\JsonEncode(), new \Symfony\Component\Serializer\Encoder\JsonDecode(['json_decode_associative' => true])), new \Jane\Component\OpenApi31\Tests\Expected\AnyOfInlineObjectBranches\Runtime\Client\FormEncoder()]);
        return new static($httpClient, $serializer);
    }
}