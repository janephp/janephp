<?php

namespace Jane\Component\OpenApi31\Tests\Expected\CorpusMagoFindings;

class Client extends \Jane\Component\OpenApi31\Tests\Expected\CorpusMagoFindings\Runtime\Client\Client
{
    /**
     * @param \Jane\Component\OpenApi31\Tests\Expected\CorpusMagoFindings\Model\GroupInvite|\Jane\Component\OpenApi31\Tests\Expected\CorpusMagoFindings\Model\GuildInvite|array|\Jane\Component\OpenApi31\Tests\Expected\CorpusMagoFindings\Model\InviteUpload $requestBody
     * @param string|null $contentType Content-Type of the request body application/json|application/x-www-form-urlencoded|multipart/form-data, null for the first one the body matches
     * @throws \Jane\Component\OpenApi31\Tests\Expected\CorpusMagoFindings\Exception\BadResponseException
     *
     * @return \Jane\Component\OpenApi31\Tests\Expected\CorpusMagoFindings\Model\Reactions
     */
    public function createInvite($requestBody, ?string $contentType = null)
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi31\Tests\Expected\CorpusMagoFindings\Endpoint\CreateInvite($requestBody, $contentType));
    }
    /**
     * @throws \Jane\Component\OpenApi31\Tests\Expected\CorpusMagoFindings\Exception\BadResponseException
     *
     * @return string
     */
    public function authorize()
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi31\Tests\Expected\CorpusMagoFindings\Endpoint\Authorize());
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
        $normalizers = [new \Symfony\Component\Serializer\Normalizer\ArrayDenormalizer(), new \Jane\Component\OpenApi31\Tests\Expected\CorpusMagoFindings\Normalizer\JaneObjectNormalizer(), new \Symfony\Component\Serializer\Normalizer\BackedEnumNormalizer(), new \Jane\Component\JsonSchemaRuntime\Normalizer\StdClassNormalizer()];
        if (count($additionalNormalizers) > 0) {
            $normalizers = array_merge($normalizers, $additionalNormalizers);
        }
        $serializer = new \Symfony\Component\Serializer\Serializer($normalizers, [new \Symfony\Component\Serializer\Encoder\JsonEncoder(new \Symfony\Component\Serializer\Encoder\JsonEncode(), new \Symfony\Component\Serializer\Encoder\JsonDecode(['json_decode_associative' => true])), new \Jane\Component\OpenApi31\Tests\Expected\CorpusMagoFindings\Runtime\Client\FormEncoder()]);
        return new static($httpClient, $serializer);
    }
}