<?php

namespace Jane\Component\OpenApi31\Tests\Expected\XNamespace;

class Client extends \Jane\Component\OpenApi31\Tests\Expected\XNamespace\Runtime\Client\Client
{
    /**
     * @throws \Jane\Component\OpenApi31\Tests\Expected\XNamespace\Exception\BadResponseException
     *
     * @return \Jane\Component\OpenApi31\Tests\Expected\XNamespace\Model\FlatItem
     */
    public function getFlatItems()
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi31\Tests\Expected\XNamespace\Endpoint\GetFlatItems());
    }
    /**
     * @throws \Jane\Component\OpenApi31\Tests\Expected\XNamespace\Exception\BadResponseException
     *
     * @return \Jane\Component\OpenApi31\Tests\Expected\XNamespace\Model\Admin\Reports\NamespacedReportGetResponse200
     */
    public function getNamespacedReport()
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi31\Tests\Expected\XNamespace\Endpoint\Admin\Reports\GetNamespacedReport());
    }
    /**
     * @throws \Jane\Component\OpenApi31\Tests\Expected\XNamespace\Exception\BadResponseException
     *
     * @return \Jane\Component\OpenApi31\Tests\Expected\XNamespace\Model\Catalog\TaggedItem
     */
    public function getTaggedItems()
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi31\Tests\Expected\XNamespace\Endpoint\Ops\Monitoring\GetTaggedItems());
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
            $plugins[] = new \Jane\Component\OpenApiRuntime\Client\Plugin\ServerUrlHttpClient('https://api.example.com/v1');
        }
        if (count($additionalPlugins) > 0) {
            $plugins = array_merge($plugins, $additionalPlugins);
        }
        foreach ($plugins as $plugin) {
            $httpClient = $plugin($httpClient);
        }
        $normalizers = [new \Symfony\Component\Serializer\Normalizer\ArrayDenormalizer(), new \Jane\Component\OpenApi31\Tests\Expected\XNamespace\Normalizer\JaneObjectNormalizer(), new \Symfony\Component\Serializer\Normalizer\BackedEnumNormalizer(), new \Jane\Component\JsonSchemaRuntime\Normalizer\StdClassNormalizer()];
        if (count($additionalNormalizers) > 0) {
            $normalizers = array_merge($normalizers, $additionalNormalizers);
        }
        $serializer = new \Symfony\Component\Serializer\Serializer($normalizers, [new \Symfony\Component\Serializer\Encoder\JsonEncoder(new \Symfony\Component\Serializer\Encoder\JsonEncode(), new \Symfony\Component\Serializer\Encoder\JsonDecode(['json_decode_associative' => true])), new \Jane\Component\OpenApi31\Tests\Expected\XNamespace\Runtime\Client\FormEncoder()]);
        return new static($httpClient, $serializer);
    }
}