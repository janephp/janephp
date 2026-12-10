<?php

namespace Jane\Component\OpenApi31\Tests\Expected\Issue963;

class Client extends \Jane\Component\OpenApi31\Tests\Expected\Issue963\Runtime\Client\Client
{
    /**
     * Obtenir la fiche d'un adhérent
     * @param string $selector
     * @param array $accept Accept content header application/json|application/json;schema=member-details
     * @throws \Jane\Component\OpenApi31\Tests\Expected\Issue963\Exception\GetMemberBySelectorDefaultException
     * @throws \Jane\Component\OpenApi31\Tests\Expected\Issue963\Exception\BadResponseException
     *
     * @return \Jane\Component\OpenApi31\Tests\Expected\Issue963\Model\MemberDetails|\Jane\Component\OpenApi31\Tests\Expected\Issue963\Model\RequestError
     */
    public function getMemberBySelector(string $selector, array $accept = [])
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi31\Tests\Expected\Issue963\Endpoint\GetMemberBySelector($selector, $accept));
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
            $plugins[] = new \Jane\Component\OpenApiRuntime\Client\Plugin\ServerUrlHttpClient('https://server/ipnoos/v1');
        }
        if (count($additionalPlugins) > 0) {
            $plugins = array_merge($plugins, $additionalPlugins);
        }
        foreach ($plugins as $plugin) {
            $httpClient = $plugin($httpClient);
        }
        $normalizers = [new \Symfony\Component\Serializer\Normalizer\ArrayDenormalizer(), new \Jane\Component\OpenApi31\Tests\Expected\Issue963\Normalizer\JaneObjectNormalizer(), new \Symfony\Component\Serializer\Normalizer\BackedEnumNormalizer(), new \Jane\Component\JsonSchemaRuntime\Normalizer\StdClassNormalizer()];
        if (count($additionalNormalizers) > 0) {
            $normalizers = array_merge($normalizers, $additionalNormalizers);
        }
        $serializer = new \Symfony\Component\Serializer\Serializer($normalizers, [new \Symfony\Component\Serializer\Encoder\JsonEncoder(new \Symfony\Component\Serializer\Encoder\JsonEncode(), new \Symfony\Component\Serializer\Encoder\JsonDecode(['json_decode_associative' => true])), new \Jane\Component\OpenApi31\Tests\Expected\Issue963\Runtime\Client\FormEncoder()]);
        return new static($httpClient, $serializer);
    }
}