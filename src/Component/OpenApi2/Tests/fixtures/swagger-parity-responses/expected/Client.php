<?php

namespace Jane\Component\OpenApi2\Tests\Expected\SwaggerParityResponses;

class Client extends \Jane\Component\OpenApi2\Tests\Expected\SwaggerParityResponses\Runtime\Client\Client
{
    /**
     * @throws \Jane\Component\OpenApi2\Tests\Expected\SwaggerParityResponses\Exception\BadResponseException
     *
     * @return string
     */
    public function getText()
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi2\Tests\Expected\SwaggerParityResponses\Endpoint\GetText());
    }
    /**
     * @throws \Jane\Component\OpenApi2\Tests\Expected\SwaggerParityResponses\Exception\BadResponseException
     *
     * @return string
     */
    public function getFile()
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi2\Tests\Expected\SwaggerParityResponses\Endpoint\GetFile());
    }
    /**
     * @throws \Jane\Component\OpenApi2\Tests\Expected\SwaggerParityResponses\Exception\BadResponseException
     *
     * @return string
     */
    public function getMixedString()
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi2\Tests\Expected\SwaggerParityResponses\Endpoint\GetMixedString());
    }
    /**
     * @throws \Jane\Component\OpenApi2\Tests\Expected\SwaggerParityResponses\Exception\GetErrorBadRequestException
     * @throws \Jane\Component\OpenApi2\Tests\Expected\SwaggerParityResponses\Exception\BadResponseException
     *
     * @return \Jane\Component\OpenApi2\Tests\Expected\SwaggerParityResponses\Model\Pet
     */
    public function getError()
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi2\Tests\Expected\SwaggerParityResponses\Endpoint\GetError());
    }
    /**
     * @throws \Jane\Component\OpenApi2\Tests\Expected\SwaggerParityResponses\Exception\GetDefaultFirstDefaultException
     *
     * @return \Jane\Component\OpenApi2\Tests\Expected\SwaggerParityResponses\Model\Pet|\Jane\Component\OpenApi2\Tests\Expected\SwaggerParityResponses\Model\Error
     */
    public function getDefaultFirst()
    {
        return $this->executeEndpoint(new \Jane\Component\OpenApi2\Tests\Expected\SwaggerParityResponses\Endpoint\GetDefaultFirst());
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
            $plugins[] = new \Jane\Component\OpenApiRuntime\Client\Plugin\ServerUrlHttpClient('https://api.example.com');
        }
        if (count($additionalPlugins) > 0) {
            $plugins = array_merge($plugins, $additionalPlugins);
        }
        foreach ($plugins as $plugin) {
            $httpClient = $plugin($httpClient);
        }
        $normalizers = [new \Symfony\Component\Serializer\Normalizer\ArrayDenormalizer(), new \Jane\Component\OpenApi2\Tests\Expected\SwaggerParityResponses\Normalizer\JaneObjectNormalizer(), new \Symfony\Component\Serializer\Normalizer\BackedEnumNormalizer(), new \Jane\Component\JsonSchemaRuntime\Normalizer\StdClassNormalizer()];
        if (count($additionalNormalizers) > 0) {
            $normalizers = array_merge($normalizers, $additionalNormalizers);
        }
        $serializer = new \Symfony\Component\Serializer\Serializer($normalizers, [new \Symfony\Component\Serializer\Encoder\JsonEncoder(new \Symfony\Component\Serializer\Encoder\JsonEncode(), new \Symfony\Component\Serializer\Encoder\JsonDecode(['json_decode_associative' => true])), new \Jane\Component\OpenApi2\Tests\Expected\SwaggerParityResponses\Runtime\Client\FormEncoder()]);
        return new static($httpClient, $serializer);
    }
}